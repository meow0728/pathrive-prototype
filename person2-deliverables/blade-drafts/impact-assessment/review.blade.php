{{-- DRAFT (Person 2). EC review queue. Expects: $assessments (paginated, Submitted+Reviewed only). --}}
@extends('layouts.app')

@section('title', 'Impact Assessment Review')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">PAThrive &rsaquo; <span>Impact Assessment</span></div>
        <h1>Impact Assessment Review</h1>
        <p>Review assessments submitted by evaluators</p>
    </div>
</div>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('impact-assessments.review') }}" class="filter-row">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Search title or evaluator…">
            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="Submitted" @selected(request('status') === 'Submitted')>Submitted</option>
                <option value="Reviewed"  @selected(request('status') === 'Reviewed')>Reviewed</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Title</th><th>Evaluator</th><th>Training</th><th>Submitted</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($assessments as $ia)
                    <tr>
                        <td>
                            <strong>{{ $ia->title }}</strong>
                            @if ($ia->description)
                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($ia->description, 90) }}</div>
                            @endif
                        </td>
                        <td>{{ $ia->evaluator->name ?? '—' }}</td>
                        <td>{{ $ia->training->title ?? '—' }}</td>
                        <td>{{ $ia->submitted_at?->format('M d, Y') ?? '—' }}</td>
                        <td><span class="badge badge-{{ strtolower($ia->status) }}">{{ $ia->status }}</span></td>
                        <td>
                            <div class="action-btns">
                                @if ($ia->file_path)
                                    <a href="{{ route('impact-assessments.download', $ia) }}" class="btn btn-sm btn-outline">File</a>
                                @endif
                                @if ($ia->status === 'Submitted')
                                    <button type="button" class="btn btn-sm btn-primary"
                                            onclick="document.getElementById('review-{{ $ia->id }}').style.display='table-row'">
                                        Review
                                    </button>
                                @else
                                    <span class="text-muted small">Reviewed {{ $ia->reviewed_at?->format('M d') }}</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @if ($ia->status === 'Submitted')
                        <tr id="review-{{ $ia->id }}" style="display:none;background:var(--gray-50)">
                            <td colspan="6">
                                <form method="POST" action="{{ route('impact-assessments.markReviewed', $ia) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="form-group">
                                        <label class="form-label">Review Notes (optional)</label>
                                        <textarea name="ec_notes" class="form-control" rows="2"
                                                  placeholder="Feedback for the evaluator…"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">Mark as Reviewed</button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr><td colspan="6" class="empty-row">No submissions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $assessments->links() }}</div>
</div>
@endsection
