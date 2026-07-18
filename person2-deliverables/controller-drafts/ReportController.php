<?php

/**
 * DRAFT — Person 2 preparation (Week 2). Not wired to routes.
 * Assumed models: Training, Participant, Document, EvaluationForm,
 * ImpactAssessment, Attendance, User.
 * EC scope shown; for Project Leader dashboards add trainer_id scoping as
 * noted in 09-reports-module.md.
 */

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Document;
use App\Models\EvaluationForm;
use App\Models\ImpactAssessment;
use App\Models\Participant;
use App\Models\Training;
use App\Models\User;

class ReportController extends Controller
{
    /** The 8 spec cards + recent trainings table. */
    public function dashboard()
    {
        $cards = [
            'total_trainings'      => Training::count(),
            'total_participants'   => Participant::count(),
            'ongoing_trainings'    => Training::where('status', 'Ongoing')->count(),
            'completed_trainings'  => Training::where('status', 'Completed')->count(),
            'total_beneficiaries'  => User::beneficiaries()->count(), // adjust to Person 1's role scope
            'total_documents'      => Document::count(),
            'pending_evaluations'  => $this->pendingEvaluations(),
            'submitted_assessments'=> ImpactAssessment::where('status', 'Submitted')->count(),
        ];

        $recentTrainings = Training::withCount('participants')
            ->with('trainer')
            ->latest()
            ->limit(8)
            ->get();

        return view('reports.dashboard', compact('cards', 'recentTrainings'));
    }

    /** Full report tables page. */
    public function index()
    {
        $accomplishments = Training::withCount('participants')
            ->with('trainer')
            ->orderByDesc('date_start')
            ->get()
            ->map(function ($t) {
                $t->accomplishment_pct = $t->target_participants > 0
                    ? round($t->participants_count / $t->target_participants * 100)
                    : null;

                return $t;
            });

        $attendanceSummary = Training::has('attendance')->get()->map(function ($t) {
            $sessions = Attendance::where('training_id', $t->id)
                ->distinct('session_date')->count('session_date');
            $total   = Attendance::where('training_id', $t->id)->count();
            $attended = Attendance::where('training_id', $t->id)
                ->whereIn('status', ['Present', 'Late'])->count();

            return [
                'training' => $t,
                'sessions' => $sessions,
                'rate'     => $total ? round($attended / $total * 100) : 0,
            ];
        });

        $evaluationSummary = EvaluationForm::whereNotNull('sent_at')
            ->with('training')
            ->withCount('responses')
            ->get()
            ->map(function ($form) {
                $linked = $form->training->participants()
                    ->whereNotNull('beneficiary_id')->count();

                return [
                    'form'      => $form,
                    'linked'    => $linked,
                    'responses' => $form->responses_count,
                    'rate'      => $linked ? round($form->responses_count / $linked * 100) : 0,
                ];
            });

        $impactByStatus = ImpactAssessment::where('status', '!=', 'Draft')
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $impactRows = ImpactAssessment::where('status', '!=', 'Draft')
            ->with(['training', 'evaluator'])
            ->latest('submitted_at')
            ->get();

        return view('reports.index', compact(
            'accomplishments', 'attendanceSummary', 'evaluationSummary',
            'impactByStatus', 'impactRows'
        ));
    }

    /** Formula 3: sent forms' linked beneficiaries minus responses received. */
    private function pendingEvaluations(): int
    {
        return EvaluationForm::whereNotNull('sent_at')
            ->withCount('responses')
            ->get()
            ->sum(function ($form) {
                $linked = $form->training->participants()
                    ->whereNotNull('beneficiary_id')->count();

                return max(0, $linked - $form->responses_count);
            });
    }
}
