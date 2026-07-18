{{-- DRAFT (Person 2). EC/PL responses view.
     Expects: $training, $form, $responses, $summary (rating averages keyed by question index). --}}
@extends('layouts.app')

@section('title', 'Evaluation Responses')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            PAThrive &rsaquo; <a href="{{ route('evaluations.index') }}">Evaluations</a> &rsaquo; <span>Responses</span>
        </div>
        <h1>{{ $form->title }}</h1>
        <p>{{ $training->title }} &middot; {{ $responses->count() }} response(s)</p>
    </div>
    <a href="{{ route('evaluations.index') }}" class="btn btn-outline">&larr; Back</a>
</div>

@if ($summary)
    <div class="card" style="margin-bottom:20px">
        <div class="card-header"><div class="card-title">Rating Averages</div></div>
        <div class="card-body">
            @foreach ($summary as $i => $avg)
                <p>
                    <strong>{{ $form->questions[$i]['label'] }}</strong>:
                    {{ $avg !== null ? $avg.' / 5' : 'No numeric answers yet' }}
                </p>
            @endforeach
        </div>
    </div>
@endif

@forelse ($responses as $response)
    <div class="card" style="margin-bottom:16px">
        <div class="card-header">
            <div>
                <div class="card-title">{{ $response->beneficiary->name ?? 'Beneficiary #'.$response->beneficiary_id }}</div>
                <div class="card-subtitle">Submitted {{ $response->submitted_at->format('M d, Y g:i A') }}</div>
            </div>
        </div>
        <div class="card-body">
            @foreach ($form->questions as $i => $q)
                <div class="answer-block">
                    <div class="answer-label">{{ $q['label'] }}</div>
                    <div class="answer-value">{{ $response->answers[$i] ?? '—' }}</div>
                </div>
            @endforeach
        </div>
    </div>
@empty
    <div class="card"><div class="card-body empty-state">No responses submitted yet.</div></div>
@endforelse
@endsection
