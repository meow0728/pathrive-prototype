<?php

/**
 * DRAFT — Person 2 preparation. Not wired to routes.
 * Person 1: adjust namespace, model imports, and route names to match the real app,
 * then move into app/Http/Controllers/.
 * Assumed models: Participant, Training (Eloquent).
 */

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $participants = Participant::query()
            ->with(['training', 'beneficiary'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('full_name', 'ilike', '%'.$request->q.'%')
                       ->orWhere('id_number', 'ilike', '%'.$request->q.'%');
                });
            })
            ->when($request->filled('training'), fn ($q) => $q->where('training_id', $request->training))
            ->orderBy('full_name')
            ->paginate(25)
            ->withQueryString();

        $trainings = Training::orderBy('title')->get(['id', 'title']);

        return view('participants.index', compact('participants', 'trainings'));
    }

    public function create()
    {
        $trainings = Training::orderBy('title')->get(['id', 'title']);

        return view('participants.create', compact('trainings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['id_number'] = $this->generateIdNumber();

        $participant = Participant::create($data);

        return redirect()->route('participants.index')
            ->with('success', 'Participant registered. Assigned ID: '.$participant->id_number);
    }

    public function show(Participant $participant)
    {
        $participant->load(['training', 'beneficiary', 'attendance']);

        $attendanceSummary = [
            'present' => $participant->attendance->where('status', 'Present')->count(),
            'late'    => $participant->attendance->where('status', 'Late')->count(),
            'absent'  => $participant->attendance->where('status', 'Absent')->count(),
            'total'   => $participant->attendance->count(),
        ];

        return view('participants.show', compact('participant', 'attendanceSummary'));
    }

    public function edit(Participant $participant)
    {
        $trainings = Training::orderBy('title')->get(['id', 'title']);

        return view('participants.edit', compact('participant', 'trainings'));
    }

    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate($this->rules($participant));

        $participant->update($data);

        return redirect()->route('participants.index')->with('success', 'Participant updated.');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()->route('participants.index')->with('success', 'Participant removed.');
    }

    /** Enable/disable portal access without deleting records. */
    public function toggle(Participant $participant)
    {
        $participant->update(['is_active' => ! $participant->is_active]);

        return back()->with('success', 'Participant access updated.');
    }

    private function rules(?Participant $participant = null): array
    {
        $rules = [
            'full_name'        => ['required', 'string', 'max:160'],
            'training_id'      => ['nullable', 'integer', 'exists:trainings,id'],
            'phone'            => ['nullable', 'string', 'max:30', 'regex:/^09\d{2}\s?\d{3}\s?\d{4}$/'],
            'address'          => ['nullable', 'string', 'max:255'],
            'age'              => ['nullable', 'integer', 'min:1', 'max:120'],
            'sex'              => ['nullable', Rule::in(['Male', 'Female', 'Other'])],
            'barangay'         => ['nullable', 'string', 'max:120'],
            'municipality'     => ['nullable', 'string', 'max:120'],
            'beneficiary_type' => ['required', Rule::in([
                'Out-of-School Youth', 'Displaced Worker', 'Solo Parent', 'Farmer', 'Retiree', 'Other',
            ])],
        ];

        if ($participant) {
            $rules['id_number'] = [
                'nullable', 'string', 'max:40',
                Rule::unique('participants', 'id_number')->ignore($participant->id),
            ];
        }

        return $rules;
    }

    /** BF-YYYY-0001 style, mirroring the old prototype's generateNextId() in includes/db.php. */
    private function generateIdNumber(): string
    {
        $prefix = 'BF-'.now()->year.'-';

        $last = Participant::where('id_number', 'like', $prefix.'%')
            ->orderByDesc('id_number')
            ->value('id_number');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
