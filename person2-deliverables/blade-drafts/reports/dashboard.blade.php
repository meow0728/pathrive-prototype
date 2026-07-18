{{-- DRAFT (Person 2). Dashboard: 8 stat tiles + recent trainings.
     Expects: $cards (assoc array), $recentTrainings.
     Stat tiles per dataviz guidance: label + number in text ink, no decorative
     per-card colors; meaning lives in the tables' status badges. --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">PAThrive &rsaquo; <span>Dashboard</span></div>
        <h1>Dashboard Overview</h1>
        <p>Welcome back, {{ auth()->user()->first_name ?? auth()->user()->name }}!</p>
    </div>
</div>

<div class="stat-grid">
    @foreach ([
        'Total Trainings'       => $cards['total_trainings'],
        'Total Participants'    => $cards['total_participants'],
        'Ongoing Trainings'     => $cards['ongoing_trainings'],
        'Completed Trainings'   => $cards['completed_trainings'],
        'Total Beneficiaries'   => $cards['total_beneficiaries'],
        'Total Documents'       => $cards['total_documents'],
        'Pending Evaluations'   => $cards['pending_evaluations'],
        'Impact Assessments Submitted' => $cards['submitted_assessments'],
    ] as $label => $value)
        <div class="stat-tile">
            <div class="stat-label">{{ $label }}</div>
            <div class="stat-value">{{ number_format($value) }}</div>
        </div>
    @endforeach
</div>

<div class="card" style="margin-top:24px">
    <div class="card-header">
        <div class="card-title">Recent Trainings</div>
        <a href="{{ route('trainings.index') }}" class="btn btn-sm btn-outline">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Training</th><th>Area</th><th>Project Leader</th><th>Schedule</th><th>Enrolled / Target</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($recentTrainings as $t)
                    <tr>
                        <td><strong>{{ $t->title }}</strong></td>
                        <td>{{ $t->area }}</td>
                        <td>{{ $t->trainer->name ?? 'TBA' }}</td>
                        <td>{{ $t->date_start?->format('M d, Y') ?? '—' }}</td>
                        <td>{{ $t->participants_count }} / {{ $t->target_participants }}</td>
                        <td><span class="badge badge-{{ strtolower($t->status) }}">{{ $t->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">No trainings yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Suggested CSS for the tile grid (move to app stylesheet):
.stat-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; }
.stat-tile { background:var(--surface,#fff); border:1px solid var(--gray-200); border-radius:12px; padding:18px 20px; }
.stat-label { font-size:12px; font-weight:600; color:var(--gray-500); text-transform:uppercase; letter-spacing:.4px; }
.stat-value { font-size:28px; font-weight:800; color:var(--gray-900); margin-top:6px; font-variant-numeric:tabular-nums; }
--}}
@endsection
