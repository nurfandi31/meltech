<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalDocument;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LegalDocumentController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/LegalDocuments', [
            'documents' => LegalDocument::orderBy('sort')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['file'] = Media::store($request->file('file'), 'uploads/documents');

        LegalDocument::create($data);

        return back()->with('success', 'Dokumen legalitas berhasil ditambahkan.');
    }

    public function update(Request $request, LegalDocument $document): RedirectResponse
    {
        $data = $this->validated($request);
        $data['file'] = Media::store($request->file('file'), 'uploads/documents', $document->file);

        $document->update($data);

        return back()->with('success', 'Dokumen legalitas berhasil diperbarui.');
    }

    public function destroy(LegalDocument $document): RedirectResponse
    {
        Media::delete($document->file);
        $document->delete();

        return back()->with('success', 'Dokumen legalitas berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'number' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);
    }
}
