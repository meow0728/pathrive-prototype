{{-- DRAFT (Person 2). ID Number is auto-generated on save (BF-0001 style). --}}
@extends('layouts.app')

@section('title', 'Add Participant')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            PAThrive &rsaquo; <a href="{{ route('participants.index') }}">Participants</a> &rsaquo; <span>Add</span>
        </div>
        <h1>Add Participant</h1>
    </div>
</div>

<div class="card" style="max-width:720px">
    <div class="card-body">
        <form method="POST" action="{{ route('participants.store') }}">
            @csrf
            @include('participants._form', ['participant' => null])
            <div class="form-actions">
                <a href="{{ route('participants.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Register Participant</button>
            </div>
        </form>
    </div>
</div>
@endsection
