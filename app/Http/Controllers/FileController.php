<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index()
    {
        return view('files.index', [
            'files' => ProjectFile::with(['project', 'user'])->latest()->paginate(15),
            'projects' => Project::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => ['nullable', 'exists:projects,id'],
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['file', 'max:20480', 'mimes:pdf,doc,docx,xls,xlsx,csv,ppt,pptx,txt,jpg,jpeg,png,gif,webp,zip'],
        ]);

        foreach ($request->file('files', []) as $file) {
            $path = $file->store('project-files', 'public');
            ProjectFile::create([
                'project_id' => $data['project_id'] ?? null,
                'user_id' => $request->user()->id,
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        return redirect()->route('files.index')->with('success', 'Files uploaded successfully.');
    }

    public function download(ProjectFile $file)
    {
        abort_unless(Storage::disk('public')->exists($file->path), 404);
        return Storage::disk('public')->download($file->path, $file->original_name);
    }

    public function destroy(ProjectFile $file)
    {
        Storage::disk('public')->delete($file->path);
        $file->delete();
        return redirect()->route('files.index')->with('success', 'File deleted.');
    }
}
