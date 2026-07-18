{{-- DRAFT (Person 2). --}}
@extends('layouts.app')

@section('title', 'Edit Participant')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            PAThrive &rsaquo; <a href="{{ route('participants.index') }}">Participants</a> &rsaquo; <span>Edit</span>
        </div>
        <h1>Edit Participant</h1>
        <p>{{ $participant->full_name }} ({{ $participant->id_number }})</p>
    </div>
</div>

<div class="card" style="max-width:720px">
    <div class="card-body">
        <form method="POST" action="{{ route('participants.update', $participant) }}">
            @csrf
            @method('PUT')
            @include('participants._form')
            <div class="form-actions">
                <a href="{{ route('participants.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
