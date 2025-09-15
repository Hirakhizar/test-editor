<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index()
    {
        $files = File::latest()->get();
        return view('files.index', compact('files'));
    }

    public function create()
    {
        return view('files.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:pdf|max:10240', // 10MB
        ]);

        $file = $request->file('file');
        $path = $file->store('uploads', 'public');

        File::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
        ]);

        return redirect()->route('files.index')->with('success','Uploaded.');
    }

    public function show(File $file)
    {
        return view('files.show', compact('file'));
    }

    /**
     * Receive edited PDF blob from client and overwrite the stored file.
     */
    public function saveEdited(Request $request, File $file)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf|max:51200', // 50MB adjust as needed
        ]);
        $uploaded = $request->file('file');

        // Overwrite the existing public file
        Storage::disk('public')->put($file->path, file_get_contents($uploaded->getRealPath()));

        // Reflect change in DB (updates updated_at)
        $file->touch();

        return response()->json([
            'message' => 'Saved',
            'updated_at' => $file->fresh()->updated_at,
        ], 200);
    }
}
