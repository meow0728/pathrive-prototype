<?php

/**
 * DRAFT — Person 2 preparation. Not wired to routes.
 * Assumed models: EvaluationForm (questions JSON cast to array),
 * EvaluationResponse (answers JSON cast to array), Training, Notification.
 * One form per training (old prototype behavior) — adjust if Person 1 allows many.
 */

namespace App\Http\Controllers;

use App\Models\EvaluationForm;
use App\Models\EvaluationResponse;
use App\Models\Notification;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EvaluationController extends Controller
{
    /** EC/PL overview: trainings with form status + response counts. */
    public function index()
    {
        $trainings = Training::withCount('participants')
            ->with(['evaluationForm' => fn ($q) => $q->withCount('responses')])
            ->orderByDesc('date_start')
            ->get();

        return view('evaluations.index', compact('trainings'));
    }

    public function builder(Training $training)
    {
        $form = $training->evaluationForm;

        $questions = $form->questions ?? [
            ['label' => 'Overall Rating', 'type' => 'rating', 'required' => true, 'options' => []],
            ['label' => 'What did you learn from this training?', 'type' => 'text', 'required' => false, 'options' => []],
            ['label' => 'Suggestions for improvement', 'type' => 'text', 'required' => false, 'options' => []],
        ];

        return view('evaluations.builder', compact('training', 'form', 'questions'));
    }

    public function saveForm(Request $request, Training $training)
    {
        $data = $request->validate([
            'title'                 => ['required', 'string', 'max:200'],
            'questions'             => ['required', 'array', 'min:1'],
            'questions.*.label'     => ['required', 'string', 'max:255'],
            'questions.*.type'      => ['required', 'in:rating,text,yesno,multiple_choice'],
            'questions.*.required'  => ['sometimes', 'boolean'],
            'questions.*.options'   => ['required_if:questions.*.type,multiple_choice', 'array'],
            'questions.*.options.*' => ['string', 'max:255'],
        ]);

        foreach ($data['questions'] as $q) {
            if ($q['type'] === 'multiple_choice' && count(array_filter($q['options'] ?? [])) < 2) {
                return back()->withInput()
                    ->with('error', 'Multiple choice questions need at least 2 options.');
            }
        }

        EvaluationForm::updateOrCreate(
            ['training_id' => $training->id],
            [
                'title'      => $data['title'],
                'questions'  => array_values($data['questions']),
                'created_by' => auth()->id(),
            ]
        );

        return redirect()->route('evaluations.index')->with('success', 'Evaluation form saved.');
    }

    /** Stamp sent_at and notify the Project Leader + linked beneficiaries. */
    public function send(Training $training)
    {
        $form = $training->evaluationForm;

        if (! $form) {
            return back()->with('error', 'No form found for this training. Create one first.');
        }

        $form->update(['sent_at' => now()]);

        $message = 'An evaluation form is available for training: '.$training->title;

        if ($training->trainer_id) {
            Notification::create([
                'user_id'     => $training->trainer_id,
                'training_id' => $training->id,
                'message'     => $message,
            ]);
        }

        foreach ($training->participants()->whereNotNull('beneficiary_id')->pluck('beneficiary_id')->unique() as $beneficiaryId) {
            Notification::create([
                'user_id'     => $beneficiaryId,
                'training_id' => $training->id,
                'message'     => $message,
            ]);
        }

        return back()->with('success', 'Evaluation form sent. Project Leader and beneficiaries notified.');
    }

    /** EC/PL view: each beneficiary's answers + simple summary. */
    public function responses(Training $training)
    {
        $form = $training->evaluationForm()->firstOrFail();

        $responses = $form->responses()->with('beneficiary')->latest('submitted_at')->get();

        // Averages for rating questions, keyed by question index
        $summary = [];
        foreach ($form->questions as $i => $q) {
            if ($q['type'] === 'rating') {
                $values = $responses->pluck("answers.$i")->filter(fn ($v) => is_numeric($v));
                $summary[$i] = $values->isEmpty() ? null : round($values->avg(), 2);
            }
        }

        return view('evaluations.responses', compact('training', 'form', 'responses', 'summary'));
    }

    /** Beneficiary side: render the questions. */
    public function answerForm(EvaluationForm $form)
    {
        $this->authorizeBeneficiary($form);

        $existing = EvaluationResponse::where('form_id', $form->id)
            ->where('beneficiary_id', auth()->id())
            ->first();

        return view('evaluations.answer', compact('form', 'existing'));
    }

    public function submit(Request $request, EvaluationForm $form)
    {
        $this->authorizeBeneficiary($form);

        $alreadySubmitted = EvaluationResponse::where('form_id', $form->id)
            ->where('beneficiary_id', auth()->id())
            ->exists();

        if ($alreadySubmitted) {
            return back()->with('error', 'You have already submitted this evaluation.');
        }

        $answers = $request->validate($this->answerRules($form))['answers'] ?? [];

        EvaluationResponse::create([
            'form_id'        => $form->id,
            'training_id'    => $form->training_id,
            'beneficiary_id' => auth()->id(),
            'answers'        => $answers,
            'submitted_at'   => now(),
        ]);

        return redirect()->route('beneficiary.evaluations')
            ->with('success', 'Thank you! Your evaluation has been submitted.');
    }

    /** Build per-question rules dynamically from the stored question list. */
    private function answerRules(EvaluationForm $form): array
    {
        $rules = ['answers' => ['required', 'array']];

        foreach ($form->questions as $i => $q) {
            $rule = [empty($q['required']) ? 'nullable' : 'required'];

            $rule[] = match ($q['type']) {
                'rating'          => 'integer',
                default           => 'string',
            };

            if ($q['type'] === 'rating') {
                $rule[] = 'between:1,5';
            } elseif ($q['type'] === 'yesno') {
                $rule[] = Rule::in(['Yes', 'No']);
            } elseif ($q['type'] === 'multiple_choice') {
                $rule[] = Rule::in($q['options'] ?? []);
            } else {
                $rule[] = 'max:2000';
            }

            $rules["answers.$i"] = $rule;
        }

        return $rules;
    }

    /** Form must be sent, and the logged-in beneficiary must be a participant of its training. */
    private function authorizeBeneficiary(EvaluationForm $form): void
    {
        abort_if($form->sent_at === null, 404);

        $isParticipant = $form->training->participants()
            ->where('beneficiary_id', auth()->id())
            ->exists();

        abort_unless($isParticipant, 403, 'This evaluation is not assigned to you.');
    }
}
