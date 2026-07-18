{{-- DRAFT (Person 2). Beneficiary answering page.
     Expects: $form (EvaluationForm, questions array), $existing (prior response or null). --}}
@extends('layouts.app')

@section('title', $form->title)

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">PAThrive &rsaquo; <span>Evaluations</span></div>
        <h1>{{ $form->title }}</h1>
        <p>{{ $form->training->title }}</p>
    </div>
</div>

@if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

@if ($existing)
    <div class="card">
        <div class="card-body empty-state">
            You submitted this evaluation on {{ $existing->submitted_at->format('M d, Y g:i A') }}. Thank you!
        </div>
    </div>
@else
    <div class="card" style="max-width:720px">
        <div class="card-body">
            <form method="POST" action="{{ route('evaluations.submit', $form) }}">
                @csrf
                @foreach ($form->questions as $i => $q)
                    <div class="form-group question-block">
                        <label class="form-label">
                            {{ $i + 1 }}. {{ $q['label'] }} @if(!empty($q['required']))<span class="req">*</span>@endif
                        </label>

                        @if ($q['type'] === 'rating')
                            <div class="rating-row">
                                @foreach ([1 => 'Poor', 2 => 'Fair', 3 => 'Good', 4 => 'Very Good', 5 => 'Excellent'] as $val => $label)
                                    <label class="rating-option">
                                        <input type="radio" name="answers[{{ $i }}]" value="{{ $val }}"
                                               @checked(old("answers.$i") == $val) @required(!empty($q['required']))>
                                        {{ $val }} — {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        @elseif ($q['type'] === 'yesno')
                            <label><input type="radio" name="answers[{{ $i }}]" value="Yes"
                                          @checked(old("answers.$i") === 'Yes') @required(!empty($q['required']))> Yes</label>
                            <label><input type="radio" name="answers[{{ $i }}]" value="No"
                                          @checked(old("answers.$i") === 'No')> No</label>
                        @elseif ($q['type'] === 'multiple_choice')
                            @foreach ($q['options'] ?? [] as $opt)
                                <label class="mc-option">
                                    <input type="radio" name="answers[{{ $i }}]" value="{{ $opt }}"
                                           @checked(old("answers.$i") === $opt) @required(!empty($q['required']))>
                                    {{ $opt }}
                                </label>
                            @endforeach
                        @else {{-- text --}}
                            <textarea name="answers[{{ $i }}]" class="form-control" rows="3"
                                      @required(!empty($q['required']))>{{ old("answers.$i") }}</textarea>
                        @endif

                        @error("answers.$i") <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                @endforeach

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Submit Evaluation</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
