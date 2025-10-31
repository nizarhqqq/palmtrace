<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documents = Document::with('batch.farm')
            ->latest()
            ->paginate(10);
        
        // Get statistics
        $totalDocuments = Document::count();
        $validDocuments = Document::where('validation_status', 'valid')->count();
        $pendingDocuments = Document::where('validation_status', 'pending')->count();
        $rejectedDocuments = Document::where('validation_status', 'rejected')->count();

        return view('documents.index', compact(
            'documents',
            'totalDocuments',
            'validDocuments',
            'pendingDocuments',
            'rejectedDocuments'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $batches = Batch::with('farm')->get();
        return view('documents.create', compact('batches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'document_type' => 'required|in:CoO,CoA,Bill of Lading,Other',
            'document_name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('documents', $fileName, 'public');

            $validated['file_path'] = $filePath;
            $validated['file_type'] = $file->getClientOriginalExtension();
            $validated['file_size'] = $file->getSize();
            $validated['validation_status'] = 'pending';
            $validated['ai_validation_progress'] = 0;

            Document::create($validated);

            return redirect()->route('documents.index')
                ->with('success', 'Dokumen berhasil diupload dan sedang divalidasi!');
        }

        return back()->with('error', 'Gagal mengupload file!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        $document->load('batch.farm');
        return view('documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        $batches = Batch::with('farm')->get();
        return view('documents.edit', compact('document', 'batches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'document_type' => 'required|in:CoO,CoA,Bill of Lading,Other',
            'document_name' => 'required|string|max:255',
            'validation_status' => 'required|in:pending,valid,rejected',
            'validation_notes' => 'nullable|string',
        ]);

        if ($validated['validation_status'] !== 'pending') {
            $validated['validated_at'] = now();
            $validated['ai_validation_progress'] = 100;
        }

        $document->update($validated);

        return redirect()->route('documents.index')
            ->with('success', 'Dokumen berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        // Delete file from storage
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', 'Dokumen berhasil dihapus!');
    }

    /**
     * Download document file
     */
    public function download(Document $document)
    {
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download($document->file_path, $document->document_name);
        }

        return back()->with('error', 'File tidak ditemukan!');
    }
}
