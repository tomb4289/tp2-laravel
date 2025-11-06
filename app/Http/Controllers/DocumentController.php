<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::select()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('documents.index', ['documents' => $documents]);
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => [
                'required',
                'file',
                'max:10240',
                function ($attribute, $value, $fail) {
                    if (!$value || !$value->isValid()) {
                        $fail(trans('lang.validation_file_upload_failed'));
                        return;
                    }
                    
                    $extension = strtolower($value->getClientOriginalExtension());
                    $allowedExtensions = ['pdf', 'zip', 'doc', 'docx'];
                    
                    if (!in_array($extension, $allowedExtensions)) {
                        $fail(trans('lang.validation_file_format'));
                    }
                },
            ],
            'language' => 'required|in:en,fr',
        ]);

        $file = $request->file('file');
        
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('documents', $fileName, 'public');

        Document::create([
            'title' => $request->title,
            'file_path' => $filePath,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $file->getClientOriginalExtension(),
            'language' => $request->language,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('documents.index')
            ->with('success', trans('lang.success_document_uploaded'));
    }

    public function show(Document $document)
    {
        $document->load('user');
        return view('documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        if ($document->user_id !== Auth::id()) {
            abort(403);
        }

        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        if ($document->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'nullable|file|max:10240|mimes:pdf,zip,doc,docx',
            'language' => 'required|in:en,fr',
        ]);

        $data = [
            'title' => $request->title,
            'language' => $request->language,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            Storage::disk('public')->delete($document->file_path);
            
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('documents', $fileName, 'public');
            
            $data['file_path'] = $filePath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $file->getClientOriginalExtension();
        }

        $document->update($data);

        return redirect()->route('documents.index')
            ->with('success', trans('lang.success_document_updated'));
    }

    public function destroy(Document $document)
    {
        if ($document->user_id !== Auth::id()) {
            abort(403);
        }

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', trans('lang.success_document_deleted'));
    }

    public function download(Document $document)
    {
        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }
}
