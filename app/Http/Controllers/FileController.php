<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectFile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $projects = $user->visibleProjects()->orderBy('name')->get(['id', 'name', 'user_id']);

        return view('files.index', [
            'files' => ProjectFile::with(['project', 'user'])
                ->whereIn('project_id', $projects->pluck('id'))
                ->latest()
                ->paginate(15),
            'projects' => $projects,
            'manageableProjects' => $projects->filter(fn (Project $project) => $user->canManageProject($project)),
        ]);
    }

    public function projectPdf(Project $project)
    {
        abort_unless(auth()->user()->canAccessProject($project), 403);

        $project->load([
            'user',
            'members',
            'phases',
            'tasks.phase',
            'tasks.user',
            'tasks.assignee',
            'files.user',
        ]);

        $tasks = $project->tasks->sortBy([
            ['due_date', 'asc'],
            ['name', 'asc'],
        ])->values();
        $taskCount = $tasks->count();
        $completedCount = $tasks->filter(fn ($task) => strtolower($task->status) === 'completed')->count();
        $inProgressCount = $tasks->filter(fn ($task) => in_array(strtolower($task->status), ['pending', 'in progress'], true))->count();
        $todoCount = $tasks->filter(fn ($task) => in_array(strtolower($task->status), ['planned', 'to do'], true))->count();
        $taskCompletion = $taskCount > 0 ? (int) round(($completedCount / $taskCount) * 100) : 0;
        $completion = $project->completion_percentage !== null
            ? (int) $project->completion_percentage
            : $taskCompletion;

        $imageFile = $project->files
            ->filter(fn ($file) => str_starts_with(strtolower($file->mime_type ?? ''), 'image/'))
            ->sortByDesc('created_at')
            ->first();
        $projectImages = collect();
        if ($imageFile && Storage::disk('local')->exists($imageFile->path)) {
            $projectImages->push([
                'name' => $imageFile->original_name,
                'mime' => $imageFile->mime_type,
                'data' => 'data:'.$imageFile->mime_type.';base64,'.base64_encode(Storage::disk('local')->get($imageFile->path)),
            ]);
        }

        $filename = (Str::slug($project->name) ?: 'project').'-project-report.pdf';

        return Pdf::loadView('files.project-report', compact(
            'project', 'tasks', 'taskCount', 'completedCount', 'inProgressCount',
            'todoCount', 'taskCompletion', 'completion', 'projectImages'
        ))->setPaper('a4')->download($filename);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['file', 'max:20480', 'mimes:pdf,doc,docx,xls,xlsx,csv,ppt,pptx,txt,jpg,jpeg,png,gif,webp,zip'],
        ]);

        $project = $request->user()->visibleProjects()->findOrFail($data['project_id']);
        abort_unless($request->user()->canManageProject($project), 403);

        foreach ($request->file('files', []) as $file) {
            $path = $file->store('project-files', 'local');
            ProjectFile::create([
                'project_id' => $project->id,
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
        $this->ensureCanAccessFile($file);
        abort_unless(Storage::disk('local')->exists($file->path), 404);
        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    public function preview(ProjectFile $file)
    {
        $this->ensureCanAccessFile($file);
        abort_unless(str_starts_with(strtolower($file->mime_type ?? ''), 'image/'), 404);
        abort_unless(Storage::disk('local')->exists($file->path), 404);

        return response()->file(Storage::disk('local')->path($file->path), [
            'Content-Type' => $file->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(ProjectFile $file)
    {
        $this->ensureCanManageFile($file);
        Storage::disk('local')->delete($file->path);
        $file->delete();
        return redirect()->route('files.index')->with('success', 'File deleted.');
    }

    private function ensureCanAccessFile(ProjectFile $file): void
    {
        abort_unless($file->project && auth()->user()->canAccessProject($file->project), 403);
    }

    private function ensureCanManageFile(ProjectFile $file): void
    {
        abort_unless($file->project && auth()->user()->canManageProject($file->project), 403);
    }
}
