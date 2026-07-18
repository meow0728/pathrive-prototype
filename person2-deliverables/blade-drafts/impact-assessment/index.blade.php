{{-- DRAFT (Person 2). Evaluator side: submit form + own submissions list.
     Expects: $assessments (paginated), $completedTrainings. --}}
@extends('layouts.app')

@section('title', 'Impact Assessment')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">PAThrive &rsaquo; <span>Impact Assessment</span></div>
        <h1>Impact Assessment</h1>
        <p>Submit assessment reports to the Extension Coordinator</p>
    </div>
</div>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if ($errors->any())     <div class="alert alert-danger">{{ $errors->first() }}</div>    @endif

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><div class="card-title">New Assessment</div></div>
    <div class="card-body">
        <form method="POST" action="{{ route('impact-assessments.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Title *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                       placeholder="e.g. SMAW NC II Training Impact Assessment" required>
            </div>
            <div class="form-group">
                <label class="form-label">Training (Completed only)</label>
                <select name="training_id" class="form-control">
                    <option value="">— Select Training —</option>
                    @foreach ($completedTrainings as $training)
                        <option value="{{ $training->id }}" @selected(old('training_id') == $training->id)>
                            {{ $training->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Description / Findings</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Attachment (optional)</label>
                <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <small class="text-muted">PDF, DOC, DOCX, JPG, PNG — max 10 MB</small>
            </div>
            <div class="form-actions">
                <button type="submit" name="action" value="draft" class="btn btn-outline">Save as Draft</button>
                <button type="submit" name="action" value="submit" class="btn btn-primary">Submit to EC</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">My Assessments</div>
        <div class="card-subtitle">{{ $assessments->total() }} record(s)</div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Title</th><th>Training</th><th>Status</th><th>Submitted</th><th>EC Notes</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($assessments as $ia)
                    <tr>
                        <td><strong>{{ $ia->title }}</strong></td>
                        <td>{{ $ia->training->title ?? '—' }}</td>
                        <td>
                            <span class="badge badge-{{ strtolower($ia->status) }}">{{ $ia->status }}</span>
                        </td>
                        <td>{{ $ia->submitted_at?->format('M d, Y') ?? '—' }}</td>
                        <td>{{ $ia->ec_notes ?? '—' }}</td>
                        <td>
                            <div class="action-btns">
                                @if ($ia->file_path)
                                    <a href="{{ route('impact-assessments.download', $ia) }}" class="btn btn-sm btn-outline">File</a>
                                @endif
                                @if ($ia->status === 'Draft')
                                    <form method="POST" action="{{ route('impact-assessments.submit', $ia) }}" style="display:inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-primary">Submit</button>
                                    </form>
                                    <form method="POST" action="{{ route('impact-assessments.destroy', $ia) }}" style="display:inline"
                                          onsubmit="return confirm('Delete this draft?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">No assessments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $assessments->links() }}</div>
</div>
@endsection
