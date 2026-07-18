{{-- DRAFT (Person 2). Expects $participant (with training/beneficiary/attendance loaded) and $attendanceSummary. --}}
@extends('layouts.app')

@section('title', $participant->full_name)

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            PAThrive &rsaquo; <a href="{{ route('participants.index') }}">Participants</a> &rsaquo; <span>Details</span>
        </div>
        <h1>{{ $participant->full_name }}</h1>
        <p>{{ $participant->id_number }} &middot; {{ $participant->beneficiary_type }}</p>
    </div>
    <a href="{{ route('participants.edit', $participant) }}" class="btn btn-primary">Edit</a>
</div>

<div class="card" style="margin-bottom:20px">
    <div class="card-header"><div class="card-title">Profile</div></div>
    <div class="card-body">
        <dl class="detail-grid">
            <dt>Phone</dt><dd>{{ $participant->phone ?? '—' }}</dd>
            <dt>Age / Sex</dt><dd>{{ $participant->age ?? '—' }} / {{ $participant->sex ?? '—' }}</dd>
            <dt>Barangay</dt><dd>{{ $participant->barangay ?? '—' }}</dd>
            <dt>Municipality</dt><dd>{{ $participant->municipality ?? '—' }}</dd>
            <dt>Address</dt><dd>{{ $participant->address ?? '—' }}</dd>
            <dt>Assigned Training</dt><dd>{{ $participant->training->title ?? 'None' }}</dd>
            <dt>Portal Account</dt>
            <dd>
                @if ($participant->beneficiary_id)
                    <span class="badge badge-active">Registered</span>
                @else
                    <span class="badge badge-pending">Not yet registered</span>
                @endif
            </dd>
            <dt>Status</dt>
            <dd>
                <span class="badge {{ $participant->is_active ? 'badge-active' : 'badge-danger' }}">
                    {{ $participant->is_active ? 'Active' : 'Disabled' }}
                </span>
            </dd>
        </dl>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title">Attendance Summary</div></div>
    <div class="card-body">
        @if ($attendanceSummary['total'] === 0)
            <p class="text-muted">No attendance records yet.</p>
        @else
            <p>
                Present: <strong>{{ $attendanceSummary['present'] }}</strong> &middot;
                Late: <strong>{{ $attendanceSummary['late'] }}</strong> &middot;
                Absent: <strong>{{ $attendanceSummary['absent'] }}</strong> &middot;
                Rate: <strong>{{ round((($attendanceSummary['present'] + $attendanceSummary['late']) / $attendanceSummary['total']) * 100) }}%</strong>
                of {{ $attendanceSummary['total'] }} session(s)
            </p>
        @endif
    </div>
</div>
@endsection
