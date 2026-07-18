<?php

/**
 * DRAFT — Person 2 preparation. Not wired to routes.
 * Assumed models: Attendance, Participant, Training.
 * Role checks are sketched with an authorizeTraining() helper — Person 1's
 * RoleMiddleware/policies are the real gate; adjust to match.
 */

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /** Grid view: participants (rows) x session days (columns). */
    public function index(Request $request)
    {
        $trainings = $this->visibleTrainings()->orderByDesc('date_start')->get(['id', 'title']);

        $training = null;
        $participants = collect();
        $days = collect();
        $grid = [];

        if ($request->filled('training')) {
            $training = $this->authorizeTraining((int) $request->training);
            $participants = $training->participants()->orderBy('full_name')->get();

            $days = Attendance::where('training_id', $training->id)
                ->distinct()->orderBy('session_date')->pluck('session_date');

            // grid[session_date][participant_id] => Attendance row
            foreach (Attendance::where('training_id', $training->id)->get() as $a) {
                $grid[$a->session_date->toDateString()][$a->participant_id] = $a;
            }
        }

        return view('attendance.index', compact('trainings', 'training', 'participants', 'days', 'grid'));
    }

    /** "Add Day": seed an Absent record for every enrolled participant so the day persists. */
    public function addDay(Request $request)
    {
        $data = $request->validate([
            'training_id'  => ['required', 'integer', 'exists:trainings,id'],
            'session_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $training = $this->authorizeTraining((int) $data['training_id']);

        $exists = Attendance::where('training_id', $training->id)
            ->whereDate('session_date', $data['session_date'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'That session date already exists.');
        }

        DB::transaction(function () use ($training, $data) {
            foreach ($training->participants()->pluck('id') as $participantId) {
                Attendance::create([
                    'training_id'    => $training->id,
                    'participant_id' => $participantId,
                    'session_date'   => $data['session_date'],
                    'status'         => 'Absent',
                    'recorded_by'    => auth()->id(),
                ]);
            }
        });

        return back()->with('success', 'Session day added.');
    }

    /** Bulk upsert one session day's statuses. records[<participant_id>] = [status, time_in, time_out]. */
    public function save(Request $request)
    {
        $data = $request->validate([
            'training_id'        => ['required', 'integer', 'exists:trainings,id'],
            'session_date'       => ['required', 'date'],
            'records'            => ['required', 'array'],
            'records.*.status'   => ['required', 'in:Present,Absent,Late'],
            'records.*.time_in'  => ['nullable', 'date_format:H:i'],
            'records.*.time_out' => ['nullable', 'date_format:H:i'],
        ]);

        $training = $this->authorizeTraining((int) $data['training_id']);
        $enrolled = $training->participants()->pluck('id')->all();

        DB::transaction(function () use ($training, $data, $enrolled) {
            foreach ($data['records'] as $participantId => $record) {
                if (! in_array((int) $participantId, $enrolled, true)) {
                    continue; // ignore ids not enrolled in this training
                }

                if (! empty($record['time_in']) && ! empty($record['time_out'])
                    && $record['time_out'] < $record['time_in']) {
                    continue; // guarded again here since wildcard rule can't compare siblings reliably
                }

                Attendance::updateOrCreate(
                    [
                        'training_id'    => $training->id,
                        'participant_id' => (int) $participantId,
                        'session_date'   => $data['session_date'],
                    ],
                    [
                        'status'      => $record['status'],
                        'time_in'     => $record['time_in'] ?? null,
                        'time_out'    => $record['time_out'] ?? null,
                        'recorded_by' => auth()->id(),
                    ]
                );
            }
        });

        return back()->with('success', 'Attendance saved.');
    }

    /** Per-participant totals + attendance rate, for EC review and reports. */
    public function summary(Request $request)
    {
        $training = $this->authorizeTraining((int) $request->training);

        $totalDays = Attendance::where('training_id', $training->id)
            ->distinct('session_date')->count('session_date');

        $rows = $training->participants()->orderBy('full_name')->get()
            ->map(function ($p) use ($training, $totalDays) {
                $byStatus = Attendance::where('training_id', $training->id)
                    ->where('participant_id', $p->id)
                    ->selectRaw("status, count(*) as c")
                    ->groupBy('status')->pluck('c', 'status');

                $present = (int) ($byStatus['Present'] ?? 0);
                $late    = (int) ($byStatus['Late'] ?? 0);

                return [
                    'participant' => $p,
                    'present'     => $present,
                    'late'        => $late,
                    'absent'      => (int) ($byStatus['Absent'] ?? 0),
                    'rate'        => $totalDays ? round((($present + $late) / $totalDays) * 100) : 0,
                ];
            });

        return view('attendance.summary', compact('training', 'rows', 'totalDays'));
    }

    /** EC sees every training; Project Leader only their own. */
    private function visibleTrainings()
    {
        $user = auth()->user();

        return $user->isExtensionCoordinator() // adjust to Person 1's role helper
            ? Training::query()
            : Training::where('trainer_id', $user->id);
    }

    private function authorizeTraining(int $trainingId): Training
    {
        return $this->visibleTrainings()->findOrFail($trainingId);
    }
}
