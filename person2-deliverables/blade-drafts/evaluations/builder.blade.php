{{-- DRAFT (Person 2). Question builder with repeatable rows.
     Expects: $training, $form (nullable), $questions (array). --}}
@extends('layouts.app')

@section('title', 'Evaluation Form Builder')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            PAThrive &rsaquo; <a href="{{ route('evaluations.index') }}">Evaluations</a> &rsaquo; <span>Builder</span>
        </div>
        <h1>{{ $form ? 'Edit' : 'Create' }} Evaluation Form</h1>
        <p>For: <strong>{{ $training->title }}</strong></p>
    </div>
    <a href="{{ route('evaluations.index') }}" class="btn btn-outline">&larr; Back</a>
</div>

@if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
@if ($errors->any())   <div class="alert alert-danger">{{ $errors->first() }}</div>  @endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('evaluations.saveForm', $training) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Form Title *</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $form->title ?? 'Training Evaluation Form') }}" required>
            </div>

            <div id="questions">
                @foreach (old('questions', $questions) as $i => $q)
                    <fieldset class="question-row" data-index="{{ $i }}">
                        <div class="form-row">
                            <div class="form-group" style="flex:2">
                                <label class="form-label">Question *</label>
                                <input type="text" name="questions[{{ $i }}][label]" class="form-control"
                                       value="{{ $q['label'] ?? '' }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Type</label>
                                <select name="questions[{{ $i }}][type]" class="form-control question-type">
                                    <option value="rating"          @selected(($q['type'] ?? '') === 'rating')>Rating (1–5)</option>
                                    <option value="text"            @selected(($q['type'] ?? '') === 'text')>Text</option>
                                    <option value="yesno"           @selected(($q['type'] ?? '') === 'yesno')>Yes / No</option>
                                    <option value="multiple_choice" @selected(($q['type'] ?? '') === 'multiple_choice')>Multiple Choice</option>
                                </select>
                            </div>
                            <div class="form-group form-check-inline">
                                <label>
                                    <input type="hidden" name="questions[{{ $i }}][required]" value="0">
                                    <input type="checkbox" name="questions[{{ $i }}][required]" value="1"
                                           @checked(! empty($q['required']))>
                                    Required
                                </label>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger remove-question">&times;</button>
                        </div>
                        <div class="form-group options-group" @if(($q['type'] ?? '') !== 'multiple_choice') hidden @endif>
                            <label class="form-label">Options (one per line, min 2)</label>
                            <textarea name="questions[{{ $i }}][options_text]" class="form-control options-text"
                                      rows="3">{{ implode("\n", $q['options'] ?? []) }}</textarea>
                        </div>
                    </fieldset>
                @endforeach
            </div>

            <button type="button" class="btn btn-outline" id="addQuestion">+ Add Question</button>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Form</button>
            </div>
        </form>
    </div>
</div>

<script>
// Turns each options textarea into questions[i][options][] inputs on submit,
// clones the last row for "+ Add Question", re-indexes names.
document.querySelector('form').addEventListener('submit', () => {
    document.querySelectorAll('.question-row').forEach(row => {
        const ta = row.querySelector('.options-text');
        const idx = row.dataset.index;
        if (!ta || row.querySelector('.options-group').hidden) { ta?.removeAttribute('name'); return; }
        ta.value.split('\n').map(s => s.trim()).filter(Boolean).forEach(opt => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `questions[${idx}][options][]`;
            input.value = opt;
            row.appendChild(input);
        });
        ta.removeAttribute('name');
    });
});

document.getElementById('addQuestion').addEventListener('click', () => {
    const rows = document.querySelectorAll('.question-row');
    const last = rows[rows.length - 1];
    const clone = last.cloneNode(true);
    const idx = rows.length;
    clone.dataset.index = idx;
    clone.querySelectorAll('[name]').forEach(el => {
        el.name = el.name.replace(/questions\[\d+\]/, `questions[${idx}]`);
        if (el.type === 'checkbox') el.checked = false;
        else if (el.tagName !== 'SELECT') el.value = '';
    });
    clone.querySelector('.options-group').hidden = true;
    document.getElementById('questions').appendChild(clone);
});

document.getElementById('questions').addEventListener('change', e => {
    if (e.target.classList.contains('question-type')) {
        const group = e.target.closest('.question-row').querySelector('.options-group');
        group.hidden = e.target.value !== 'multiple_choice';
    }
});

document.getElementById('questions').addEventListener('click', e => {
    if (e.target.classList.contains('remove-question')) {
        if (document.querySelectorAll('.question-row').length > 1) {
            e.target.closest('.question-row').remove();
        }
    }
});
</script>
@endsection
