{{-- DRAFT (Person 2). Attendance grid: participants x session days.
     Expects: $trainings, $training (nullable), $participants, $days, $grid[date][participant_id] => Attendance.
     Old prototype used a Present checkbox; spec requires Present/Absent/Late, so cells are selects. --}}
@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">PAThrive &rsaquo; <span>Attendance</span></div>
        <h1>Attendance</h1>
        <p>Mark each participant per session day</p>
    </div>
</div>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if (session('error'))   <div class="alert alert-danger">{{ session('error') }}</div>   @endif

<div class="card" style="margin-bottom:20px">
    <div class="card-body">
        <form method="GET" action="{{ route('attendance.index') }}">
            <label class="form-label">Training</label>
            <select name="training" class="form-control" onchange="this.form.submit()">
                <option value="">— Select Training —</option>
                @foreach ($trainings as $t)
                    <option value="{{ $t->id }}" @selected(($training->id ?? null) == $t->id)>{{ $t->title }}</option>
                @endforeach
            </select>
        </form>
    </div>
</div>

@if (! $training)
    <div class="card"><div class="card-body empty-state">Select a training to begin.</div></div>
@elseif ($participants->isEmpty())
    <div class="card"><div class="card-body empty-state">No participants enrolled — add participants first.</div></div>
@else
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">{{ $training->title }}</div>
                <div class="card-subtitle">{{ $participants->count() }} participants &middot; {{ $days->count() }} day(s)</div>
            </div>
        </div>

        @if ($days->isEmpty())
            <div class="card-body empty-state">No session days yet — add Day 1 below.</div>
        @else
            {{-- One save form per day keeps the payload small; grid renders all days. --}}
            <div class="table-wrap">
                <table class="att-grid">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th class="name-col">Participant</th>
                            @foreach ($days as $di => $day)
                                <th>
                                    Day {{ $di + 1 }}<br>
                                    <small>{{ \Illuminate\Support\Carbon::parse($day)->format('M d') }}</small>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($participants as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="name-col">
                                    <strong>{{ $p->full_name }}</strong>
                                    @if ($p->id_number)<div class="text-muted small">{{ $p->id_number }}</div>@endif
                                </td>
                                @foreach ($days as $day)
                                    @php $cell = $grid[\Illuminate\Support\Carbon::parse($day)->toDateString()][$p->id] ?? null; @endphp
                                    <td>
                                        <select class="att-status"
                                                form="day-form-{{ $loop->index }}"
                                                name="records[{{ $p->id }}][status]">
                                            @foreach (['Present', 'Absent', 'Late'] as $status)
                                                <option value="{{ $status }}" @selected(($cell->status ?? 'Absent') === $status)>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Hidden per-day forms the selects post into --}}
            @foreach ($days as $di => $day)
                <form id="day-form-{{ $di }}" method="POST" action="{{ route('attendance.save') }}">
                    @csrf
                    <input type="hidden" name="training_id" value="{{ $training->id }}">
                    <input type="hidden" name="session_date" value="{{ \Illuminate\Support\Carbon::parse($day)->toDateString() }}">
                </form>
            @endforeach

            <div class="card-footer" style="display:flex;gap:8px;justify-content:flex-end">
                @foreach ($days as $di => $day)
                    <button type="submit" form="day-form-{{ $di }}" class="btn btn-primary btn-sm">
                        Save Day {{ $di + 1 }}
                    </button>
                @endforeach
            </div>
        @endif

        <div class="card-footer" style="background:var(--gray-50)">
            <form method="POST" action="{{ route('attendance.addDay') }}" class="filter-row">
                @csrf
                <input type="hidden" name="training_id" value="{{ $training->id }}">
                <strong>Add Day {{ $days->count() + 1 }}:</strong>
                <input type="date" name="session_date" class="form-control" style="width:170px"
                       value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required>
                <button type="submit" class="btn btn-outline">+ Add Day</button>
            </form>
        </div>
    </div>
@endif
@endsection
