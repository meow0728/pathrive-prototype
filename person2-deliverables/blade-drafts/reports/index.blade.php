{{-- DRAFT (Person 2). Report tables page.
     Expects: $accomplishments, $attendanceSummary, $evaluationSummary, $impactByStatus, $impactRows. --}}
@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">PAThrive &rsaquo; <span>Reports</span></div>
        <h1>Reports</h1>
        <p>Training accomplishments, attendance, evaluations, and impact assessment status</p>
    </div>
    <button type="button" class="btn btn-outline" onclick="window.print()">Print / Export</button>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><div class="card-title">Training Accomplishments</div></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Training</th><th>Area</th><th>Project Leader</th><th>Schedule</th><th>Enrolled / Target</th><th>Accomplishment</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($accomplishments as $t)
                    <tr>
                        <td><strong>{{ $t->title }}</strong></td>
                        <td>{{ $t->area }}</td>
                        <td>{{ $t->trainer->name ?? 'TBA' }}</td>
                        <td>{{ $t->date_start?->format('M d, Y') ?? '—' }}</td>
                        <td>{{ $t->participants_count }} / {{ $t->target_participants }}</td>
                        <td>{{ $t->accomplishment_pct !== null ? $t->accomplishment_pct.'%' : '—' }}</td>
                        <td><span class="badge badge-{{ strtolower($t->status) }}">{{ $t->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-row">No trainings recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><div class="card-title">Attendance Summary</div></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Training</th><th>Sessions Held</th><th>Attendance Rate</th><th></th></tr></thead>
            <tbody>
                @forelse ($attendanceSummary as $row)
                    <tr>
                        <td><strong>{{ $row['training']->title }}</strong></td>
                        <td>{{ $row['sessions'] }}</td>
                        <td>{{ $row['rate'] }}%</td>
                        <td><a href="{{ route('attendance.summary', ['training' => $row['training']->id]) }}"
                               class="btn btn-sm btn-outline">Details</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty-row">No attendance recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><div class="card-title">Evaluation Summary</div></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Form</th><th>Training</th><th>Sent</th><th>Responses</th><th>Response Rate</th></tr></thead>
            <tbody>
                @forelse ($evaluationSummary as $row)
                    <tr>
                        <td><strong>{{ $row['form']->title }}</strong></td>
                        <td>{{ $row['form']->training->title }}</td>
                        <td>{{ $row['form']->sent_at?->format('M d, Y') }}</td>
                        <td>{{ $row['responses'] }} / {{ $row['linked'] }}</td>
                        <td>{{ $row['rate'] }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-row">No evaluation forms sent yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Impact Assessments</div>
        <div class="card-subtitle">
            Submitted: {{ $impactByStatus['Submitted'] ?? 0 }} &middot; Reviewed: {{ $impactByStatus['Reviewed'] ?? 0 }}
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Evaluator</th><th>Training</th><th>Submitted</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($impactRows as $ia)
                    <tr>
                        <td><strong>{{ $ia->title }}</strong></td>
                        <td>{{ $ia->evaluator->name ?? '—' }}</td>
                        <td>{{ $ia->training->title ?? '—' }}</td>
                        <td>{{ $ia->submitted_at?->format('M d, Y') ?? '—' }}</td>
                        <td><span class="badge badge-{{ strtolower($ia->status) }}">{{ $ia->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-row">No impact assessments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
