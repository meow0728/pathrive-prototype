<?php

/**
 * DRAFT — Person 2 preparation (Week 2). Not wired to routes.
 * Assumed models: ImpactAssessment, Training, Notification, User.
 * Covers the EVALUATOR-SUBMISSION strand; the participant-survey strand (old
 * impact_assessment_forms/_responses tables) reuses the EvaluationController
 * pattern if Person 1 keeps it in scope.
 */

namespace App\Http\Controllers;

use App\Models\ImpactAssessment;
use App\Models\Notification;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ImpactAssessmentController extends Controller
{
    /** Evaluator: own submissions. */
    public function index(Request $request)
    {
        $assessments = ImpactAssessment::where('evaluator_id', auth()->id())
            ->with('training')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'ilike', '%'.$request->q.'%'))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        $completedTrainings = Training::where('status', 'Completed')->orderBy('title')->get(['id', 'title']);

        return view('impact-assessments.index', compact('assessments', 'completedTrainings'));
    }

    /** Evaluator: create as Draft or submit directly (submit button sets action=submit). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'training_id' => ['nullable', 'integer',
                              Rule::exists('trainings', 'id')->where('status', 'Completed')],
            'file'        => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'action'      => ['required', 'in:draft,submit'],
        ]);

        $fileMeta = [];
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('impact-assessments');
            $fileMeta = [
                'file_name'     => basename($path),
                'original_name' => $file->getClientOriginalName(),
                'file_type'     => strtolower($file->getClientOriginalExtension()),
                'file_size'     => $file->getSize(),
                'file_path'     => $path,
            ];
        }

        $submitting = $data['action'] === 'submit';

        $assessment = ImpactAssessment::create([
            'evaluator_id' => auth()->id(),
            'training_id'  => $data['training_id'] ?? null,
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'status'       => $submitting ? 'Submitted' : 'Draft',
            'submitted_at' => $submitting ? now() : null,
        ] + $fileMeta);

        if ($submitting) {
            $this->notifyCoordinators($assessment);
        }

        return redirect()->route('impact-assessments.index')->with(
            'success',
            $submitting ? 'Impact assessment submitted.' : 'Draft saved. Submit it when ready.'
        );
    }

    /** Evaluator: promote own Draft to Submitted. */
    public function submit(ImpactAssessment $impactAssessment)
    {
        abort_unless($impactAssessment->evaluator_id === auth()->id(), 403);
        abort_unless($impactAssessment->status === 'Draft', 422, 'Only drafts can be submitted.');

        $impactAssessment->update(['status' => 'Submitted', 'submitted_at' => now()]);
        $this->notifyCoordinators($impactAssessment);

        return back()->with('success', 'Impact assessment submitted.');
    }

    /** Evaluator (own Draft) or EC may delete; attachment removed from storage. */
    public function destroy(ImpactAssessment $impactAssessment)
    {
        $user = auth()->user();
        $ownDraft = $impactAssessment->evaluator_id === $user->id
            && $impactAssessment->status === 'Draft';

        abort_unless($ownDraft || $user->isExtensionCoordinator(), 403);

        if ($impactAssessment->file_path) {
            Storage::delete($impactAssessment->file_path);
        }
        $impactAssessment->delete();

        return back()->with('success', 'Assessment deleted.');
    }

    public function download(ImpactAssessment $impactAssessment)
    {
        $user = auth()->user();
        abort_unless(
            $user->isExtensionCoordinator() || $impactAssessment->evaluator_id === $user->id,
            403
        );
        abort_unless($impactAssessment->file_path, 404);

        return Storage::download($impactAssessment->file_path, $impactAssessment->original_name);
    }

    /** EC: review queue with status filter + search. */
    public function review(Request $request)
    {
        $assessments = ImpactAssessment::query()
            ->where('status', '!=', 'Draft') // drafts stay private to the evaluator
            ->with(['training', 'evaluator'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('title', 'ilike', '%'.$request->q.'%')
                       ->orWhereHas('evaluator', fn ($e) => $e->where('name', 'ilike', '%'.$request->q.'%'));
                });
            })
            ->latest('submitted_at')
            ->paginate(20)
            ->withQueryString();

        return view('impact-assessments.review', compact('assessments'));
    }

    /** EC: mark Submitted assessment as Reviewed with optional notes; notify the evaluator. */
    public function markReviewed(Request $request, ImpactAssessment $impactAssessment)
    {
        abort_unless($impactAssessment->status === 'Submitted', 422, 'Only submitted assessments can be reviewed.');

        $data = $request->validate(['ec_notes' => ['nullable', 'string', 'max:5000']]);

        $impactAssessment->update([
            'status'      => 'Reviewed',
            'ec_notes'    => $data['ec_notes'] ?? null,
            'reviewed_at' => now(),
        ]);

        Notification::create([
            'user_id'     => $impactAssessment->evaluator_id,
            'training_id' => $impactAssessment->training_id,
            'message'     => 'Your impact assessment "'.$impactAssessment->title.'" has been reviewed.',
        ]);

        return back()->with('success', 'Assessment marked as reviewed.');
    }

    private function notifyCoordinators(ImpactAssessment $assessment): void
    {
        foreach (User::extensionCoordinators()->pluck('id') as $ecId) { // adjust to Person 1's role scope
            Notification::create([
                'user_id'     => $ecId,
                'training_id' => $assessment->training_id,
                'message'     => 'New impact assessment submitted: '.$assessment->title,
            ]);
        }
    }
}
