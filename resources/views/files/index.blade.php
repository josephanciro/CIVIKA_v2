@extends('layouts.app')
@section('title', 'Files | Civika')
@section('main-class', 'files-main')
@push('styles') @vite(['resources/css/files/index.css']) @endpush

@section('content')
<div class="workspace-page">
    <header class="workspace-heading"><div><p class="eyebrow">WORKSPACE</p><h1>Files</h1><p>Upload and download project documents.</p></div></header>
    @if(session('success'))<p class="notice">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="notice error">{{ $errors->first() }}</div>@endif
    <section class="workspace-panel project-export-panel">
        <div class="panel-heading"><div><h2>Export project reports</h2><p>Download a PDF with project details, progress, tasks, phases, team, coordinates, images, and attached files.</p></div></div>
        @if($projects->isNotEmpty())
            <div class="project-export-grid">
                @foreach($projects as $project)
                    <article class="project-export-card">
                        <div class="project-export-icon"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></div>
                        <div class="project-export-copy"><strong>{{ $project->name }}</strong><small>Project report</small></div>
                        <a href="{{ route('files.projects.pdf', $project) }}" class="project-export-button"><i class="fa-solid fa-download" aria-hidden="true"></i> Export PDF</a>
                    </article>
                @endforeach
            </div>
        @else
            <p class="empty">No projects are available to export yet.</p>
        @endif
    </section>

    @if($manageableProjects->isNotEmpty())
        <section class="workspace-panel upload-panel"><h2>Upload files</h2><form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data">@csrf
            <label for="project_id">Project</label><select name="project_id" id="project_id" required>@foreach($manageableProjects as $project)<option value="{{ $project->id }}">{{ $project->name }}</option>@endforeach</select>
            <label for="files">Choose files (max 20 MB each)</label><input type="file" name="files[]" id="files" multiple required accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.gif,.webp,.zip">
            <button class="primary-button" type="submit">Upload files</button>
        </form></section>
    @endif

    <section class="workspace-panel"><div class="panel-heading"><div><h2>Project Documents</h2><p>Files are shown only for projects you can access.</p></div><input id="fileSearch" placeholder="Search files..."></div>
    <div class="table-wrap"><table id="filesTable"><thead><tr><th>File name</th><th>Project</th><th>Size</th><th>Uploaded by</th><th>Date added</th><th>Actions</th></tr></thead><tbody>
    @forelse($files as $file)
        <tr><td><strong>{{ $file->original_name }}</strong></td><td>{{ $file->project->name }}</td><td>{{ number_format($file->size / 1048576, 2) }} MB</td><td>{{ $file->user?->name ?? '—' }}</td><td>{{ $file->created_at->format('M d, Y') }}</td><td class="actions"><a href="{{ route('files.download', $file) }}">Download</a>@if(auth()->user()->canManageProject($file->project))<form method="POST" action="{{ route('files.destroy', $file) }}" onsubmit="return confirm('Delete this file?')">@csrf @method('DELETE')<button type="submit">Delete</button></form>@endif</td></tr>
    @empty
        <tr><td colspan="6" class="empty">No files uploaded yet.</td></tr>
    @endforelse
    </tbody></table></div><div class="pagination">{{ $files->links() }}</div></section>
</div>
@endsection
@push('scripts') @vite(['resources/js/files/index.js']) @endpush
