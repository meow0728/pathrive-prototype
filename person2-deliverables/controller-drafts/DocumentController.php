<?php

/**
 * DRAFT — Person 2 preparation. Not wired to routes.
 * Assumed model: Document. Files go through Laravel Storage (local disk,
 * storage/app/documents) and are served only via controller — never a public folder.
 * Role helpers (isExtensionCoordinator / isProjectLeader) are placeholders for
 * Person 1's role setup.
 */

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = $this->visibleDocuments()
            ->with(['training', 'uploader'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('original_name', 'ilike', '%'.$request->q.'%')
                       ->orWhereHas('training', fn ($t) => $t->where('title', 'ilike', '%'.$request->q.'%'));
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $trainings = Training::orderBy('title')->get(['id', 'title']);

        return view('documents.index', compact('documents', 'trainings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'file'        => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'training_id' => ['nullable', 'integer', 'exists:trainings,id'],
            'visibility'  => ['required', 'in:public,restricted,private'],
        ]);

        $file = $request->file('file');
        $path = $file->store('documents');

        Document::create([
            'training_id'   => $data['training_id'] ?? null,
            'uploaded_by'   => auth()->id(),
            'file_name'     => basename($path),
            'original_name' => $file->getClientOriginalName(),
            'file_type'     => strtolower($file->getClientOriginalExtension()),
            'file_size'     => $file->getSize(),
            'file_path'     => $path,
            'visibility'    => $data['visibility'],
        ]);

        return redirect()->route('documents.index')->with('success', 'File uploaded successfully.');
    }

    public function download(Document $document)
    {
        $this->authorizeView($document);

        return Storage::download($document->file_path, $document->original_name);
    }

    /** Inline view for images/PDF; falls back to download for other types. */
    public function view(Document $document)
    {
        $this->authorizeView($document);

        if (! in_array($document->file_type, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
            return $this->download($document);
        }

        return Storage::response($document->file_path, $document->original_name);
    }

    public function setVisibility(Request $request, Document $document)
    {
        $this->authorizeManage($document);

        $request->validate(['visibility' => ['required', 'in:public,restricted,private']]);

        $document->update(['visibility' => $request->visibility]);

        return back()->with('success', 'Visibility updated.');
    }

    public function destroy(Document $document)
    {
        $this->authorizeManage($document);

        Storage::delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document deleted.');
    }

    /** Scope list by role: EC sees all; PL sees public+restricted+own; others public only. */
    private function visibleDocuments()
    {
        $user = auth()->user();

        if ($user->isExtensionCoordinator()) {
            return Document::query();
        }

        if ($user->isProjectLeader()) {
            return Document::where(function ($q) use ($user) {
                $q->whereIn('visibility', ['public', 'restricted'])
                  ->orWhere('uploaded_by', $user->id);
            });
        }

        return Document::where('visibility', 'public');
    }

    private function authorizeView(Document $document): void
    {
        abort_unless(
            $this->visibleDocuments()->whereKey($document->id)->exists(),
            403,
            'You do not have access to this document.'
        );
    }

    /** Only the uploader or an EC may change visibility / delete. */
    private function authorizeManage(Document $document): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isExtensionCoordinator() || $document->uploaded_by === $user->id,
            403
        );
    }
}
