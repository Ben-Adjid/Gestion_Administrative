<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Dossier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::with(['dossier', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return response()->json($documents);
    }
    
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
            'dossier_id' => 'required|exists:dossiers,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('documents', $fileName, 'public');
        
        $document = Document::create([
            'title' => $request->title,
            'file_path' => $filePath,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'dossier_id' => $request->dossier_id,
            'user_id' => Auth::id(),
            'description' => $request->description,
            'metadata' => [
                'original_name' => $file->getClientOriginalName(),
                'extension' => $file->getClientOriginalExtension()
            ]
        ]);
        
        return response()->json([
            'success' => true,
            'document' => $document->load(['dossier', 'user'])
        ]);
    }
    
    public function download(Document $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return response()->json(['error' => 'File not found'], 404);
        }
        
        return Storage::disk('public')->download($document->file_path, $document->title);
    }
    
    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();
        
        return response()->json(['success' => true]);
    }
}
