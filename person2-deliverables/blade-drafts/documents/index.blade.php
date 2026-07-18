{{-- DRAFT (Person 2). Upload zone + document list in one page (matches old prototype UX).
     Expects: $documents (paginated), $trainings. --}}
@extends('layouts.app')

@section('title', 'Documents')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">PAThrive &rsaquo; <span>Documents</span></div>
        <h1>Document Repository</h1>
        <p>Store and manage training materials, reports, and media files</p>
    </div>
</div>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if ($errors->any())     <div class="alert alert-danger">{{ $errors->first() }}</div>    @endif

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><div class="card-title">Upload File</div></div>
    <div class="card-body">
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="drop-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
                <p><strong>Drag &amp; drop a file here</strong> or click to browse</p>
                <p class="text-muted small">PDF, DOC, DOCX, JPG, JPEG, PNG — max 10 MB</p>
                <input type="file" id="fileInput" name="file" style="display:none"
                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                <div id="fileChosen" class="file-chosen"></div>
            </div>

            <div class="form-row" style="margin-top:16px;align-items:flex-end">
                <div class="form-group">
                    <label class="form-label">Link to Training (optional)</label>
                    <select name="training_id" class="form-control">
                        <option value="">— General / No Training —</option>
                        @foreach ($trainings as $training)
                            <option value="{{ $training->id }}" @selected(old('training_id') == $training->id)>
                                {{ $training->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Visibility</label>
                    <select name="visibility" class="form-control" required>
                        <option value="public"     @selected(old('visibility') === 'public')>Public (all users)</option>
                        <option value="restricted" @selected(old('visibility') === 'restricted')>Restricted (EC &amp; Project Leaders)</option>
                        <option value="private"    @selected(old('visibility') === 'private')>Private (uploader &amp; EC only)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Upload File</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">All Documents</div>
        <div class="card-subtitle">{{ $documents->total() }} files</div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('documents.index') }}" class="filter-row">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search documents…">
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
            @if (request('q'))
                <a href="{{ route('documents.index') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>File Name</th><th>Type</th><th>Size</th><th>Training</th>
                    <th>Visibility</th><th>Uploaded By</th><th>Date</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $doc)
                    <tr>
                        <td><strong>{{ $doc->original_name }}</strong></td>
                        <td>{{ strtoupper($doc->file_type) }}</td>
                        <td>{{ number_format($doc->file_size / 1024, 0) }} KB</td>
                        <td>{{ $doc->training->title ?? 'General' }}</td>
                        <td>
                            @can('manage', $doc) {{-- Person 1: or equivalent role check --}}
                                <form method="POST" action="{{ route('documents.visibility', $doc) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="visibility" class="form-control form-control-sm" onchange="this.form.submit()">
                                        <option value="public"     @selected($doc->visibility === 'public')>Public</option>
                                        <option value="restricted" @selected($doc->visibility === 'restricted')>Restricted</option>
                                        <option value="private"    @selected($doc->visibility === 'private')>Private</option>
                                    </select>
                                </form>
                            @else
                                <span class="badge">{{ ucfirst($doc->visibility) }}</span>
                            @endcan
                        </td>
                        <td>{{ $doc->uploader->name ?? '—' }}</td>
                        <td>{{ $doc->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('documents.view', $doc) }}" target="_blank" class="btn btn-sm btn-outline">View</a>
                                <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline">Download</a>
                                @can('manage', $doc)
                                    <form method="POST" action="{{ route('documents.destroy', $doc) }}" style="display:inline"
                                          onsubmit="return confirm('Delete “{{ $doc->original_name }}”? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty-row">No documents uploaded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $documents->links() }}</div>
</div>

<script>
    const dz = document.getElementById('dropZone');
    const fi = document.getElementById('fileInput');
    const fc = document.getElementById('fileChosen');

    fi.addEventListener('change', () => { fc.textContent = fi.files[0]?.name || ''; });
    dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('dragover'); });
    dz.addEventListener('dragleave', () => dz.classList.remove('dragover'));
    dz.addEventListener('drop', e => {
        e.preventDefault();
        dz.classList.remove('dragover');
        fi.files = e.dataTransfer.files;
        fc.textContent = fi.files[0]?.name || '';
    });
</script>
@endsection
