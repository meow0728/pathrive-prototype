{{-- DRAFT (Person 2). Layout name, routes, and CSS classes are placeholders for Person 1 to align. --}}
@extends('layouts.app')

@section('title', 'Participants')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">PAThrive &rsaquo; <span>Participants</span></div>
        <h1>Participants</h1>
        <p>Manage training beneficiaries and enrollments</p>
    </div>
    <a href="{{ route('participants.create') }}" class="btn btn-primary">+ Add Participant</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header">
        <div class="card-title">All Participants</div>
        <div class="card-subtitle">{{ $participants->total() }} records</div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('participants.index') }}" class="filter-row">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name or ID…">
            <select name="training" class="form-control" onchange="this.form.submit()">
                <option value="">All Trainings</option>
                @foreach ($trainings as $training)
                    <option value="{{ $training->id }}" @selected(request('training') == $training->id)>
                        {{ $training->title }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
            @if (request()->hasAny(['q', 'training']))
                <a href="{{ route('participants.index') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>ID Number</th>
                    <th>Phone</th>
                    <th>Age / Sex</th>
                    <th>Barangay / Municipality</th>
                    <th>Type</th>
                    <th>Training</th>
                    <th>Account</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($participants as $participant)
                    <tr>
                        <td>{{ $participants->firstItem() + $loop->index }}</td>
                        <td>
                            <strong>{{ $participant->full_name }}</strong>
                            @if ($participant->address)
                                <div class="text-muted small">{{ $participant->address }}</div>
                            @endif
                        </td>
                        <td>{{ $participant->id_number ?? '—' }}</td>
                        <td>{{ $participant->phone ?? '—' }}</td>
                        <td>{{ $participant->age ? $participant->age.' yrs' : '—' }} {{ $participant->sex }}</td>
                        <td>{{ $participant->barangay ?? '—' }}, {{ $participant->municipality ?? '—' }}</td>
                        <td>{{ $participant->beneficiary_type }}</td>
                        <td>{{ $participant->training->title ?? '—' }}</td>
                        <td>
                            @if ($participant->beneficiary_id)
                                <span class="badge badge-active">Registered</span>
                            @else
                                <span class="badge badge-pending">No account</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('participants.show', $participant) }}" class="btn btn-sm btn-outline">View</a>
                                <a href="{{ route('participants.edit', $participant) }}" class="btn btn-sm btn-outline">Edit</a>

                                <form method="POST" action="{{ route('participants.toggle', $participant) }}" style="display:inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $participant->is_active ? 'btn-danger' : 'btn-outline' }}"
                                            onclick="return confirm('{{ $participant->is_active ? 'Disable' : 'Enable' }} access for {{ $participant->full_name }}?')">
                                        {{ $participant->is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('participants.destroy', $participant) }}" style="display:inline"
                                      onsubmit="return confirm('Remove this participant?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="empty-row">No participants found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $participants->links() }}
    </div>
</div>
@endsection
