<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $project->name }} — Project Report</title>
    <style>
        @page { margin: 34px 38px; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #243b37; font-family: DejaVu Sans, sans-serif; font-size: 9px; line-height: 1.45; }
        h1, h2, h3, p { margin: 0; }
        h1 { color: #123f3a; font-size: 22px; line-height: 1.2; }
        h2 { margin-bottom: 9px; color: #123f3a; font-size: 13px; }
        h3 { color: #123f3a; font-size: 10px; }
        .eyebrow { margin-bottom: 5px; color: #6b817a; font-size: 8px; font-weight: bold; letter-spacing: 1.2px; }
        .report-head { padding-bottom: 14px; border-bottom: 2px solid #d7f56b; }
        .report-head-meta { margin-top: 5px; color: #6b817a; }
        .summary { width: 100%; margin: 14px 0 18px; border-spacing: 6px 0; table-layout: fixed; }
        .summary td { padding: 10px; border: 1px solid #e5e9e2; border-radius: 7px; background: #f7f9f4; vertical-align: top; }
        .summary-label { color: #74837e; font-size: 7px; font-weight: bold; text-transform: uppercase; }
        .summary-value { display: block; margin-top: 4px; color: #123f3a; font-size: 17px; font-weight: bold; }
        .section { margin-top: 16px; page-break-inside: avoid; }
        .section + .section { margin-top: 18px; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th, .data-table td { padding: 6px 7px; border-bottom: 1px solid #e8ece5; text-align: left; vertical-align: top; }
        .data-table th { width: 22%; color: #71817b; font-size: 8px; font-weight: bold; }
        .records th { background: #f4f7f0; color: #61736e; font-size: 7px; text-transform: uppercase; }
        .records td { font-size: 8px; }
        .muted { color: #788680; }
        .description { margin-top: 4px; white-space: pre-line; }
        .cover-image { max-width: 100%; max-height: 280px; margin-top: 10px; border-radius: 6px; }
        .image-item { display: inline-block; width: 48%; margin: 0 1% 9px 0; page-break-inside: avoid; }
        .image-item img { display: block; width: 100%; max-height: 210px; object-fit: contain; }
        .image-caption { margin-top: 3px; color: #71817b; font-size: 7px; }
        .progress-track { width: 100%; height: 7px; margin-top: 6px; border-radius: 5px; background: #e9eee5; }
        .progress-fill { height: 7px; border-radius: 5px; background: #6d8f61; }
        .footer { margin-top: 22px; padding-top: 8px; border-top: 1px solid #e5e9e2; color: #87938e; font-size: 7px; }
        a { color: #27665a; text-decoration: none; }
    </style>
</head>
<body>
    <header class="report-head">
        <p class="eyebrow">CIVIKA · PROJECT REPORT</p>
        <h1>{{ $project->name }}</h1>
        <p class="report-head-meta">{{ $project->category ?: 'Project' }} · {{ $project->status ?: 'Status not set' }} · Generated {{ now()->format('F j, Y') }}</p>
    </header>

    <table class="summary"><tr>
        <td><span class="summary-label">Project completion</span><strong class="summary-value">{{ max(0, min(100, $completion)) }}%</strong><div class="progress-track"><div class="progress-fill" style="width: {{ max(0, min(100, $completion)) }}%;"></div></div></td>
        <td><span class="summary-label">Total tasks</span><strong class="summary-value">{{ $taskCount }}</strong></td>
        <td><span class="summary-label">Finished</span><strong class="summary-value">{{ $completedCount }}</strong></td>
        <td><span class="summary-label">In progress</span><strong class="summary-value">{{ $inProgressCount }}</strong></td>
        <td><span class="summary-label">To do</span><strong class="summary-value">{{ $todoCount }}</strong></td>
    </tr></table>
    <p class="muted">Task completion: {{ $taskCompletion }}% ({{ $completedCount }} of {{ $taskCount }} tasks finished).</p>

    <section class="section">
        <h2>Project details</h2>
        <table class="data-table">
            <tr><th>Project name</th><td>{{ $project->name }}</td><th>Owner</th><td>{{ $project->user?->name ?? '—' }}</td></tr>
            <tr><th>Category</th><td>{{ $project->category ?: '—' }}</td><th>Status</th><td>{{ $project->status ?: '—' }}</td></tr>
            <tr><th>Location</th><td colspan="3">{{ $project->location ?: '—' }}</td></tr>
            <tr><th>Start date</th><td>{{ $project->start_date ?: '—' }}</td><th>Expected due date</th><td>{{ $project->due_date ?: '—' }}</td></tr>
            <tr><th>Approved budget</th><td>{{ $project->approved_budget !== null ? 'PHP '.number_format((float) $project->approved_budget, 2) : '—' }}</td><th>Scope</th><td>{{ $project->scope ?: '—' }}</td></tr>
            <tr><th>Coordinates</th><td colspan="3">
                @if($project->latitude !== null && $project->longitude !== null)
                    {{ $project->latitude }}, {{ $project->longitude }} · <a href="https://www.openstreetmap.org/?mlat={{ $project->latitude }}&amp;mlon={{ $project->longitude }}#map=16/{{ $project->latitude }}/{{ $project->longitude }}">Open project location map</a>
                @else
                    No coordinates recorded
                @endif
            </td></tr>
            <tr><th>Description</th><td colspan="3"><div class="description">{{ $project->description ?: '—' }}</div></td></tr>
        </table>
    </section>

    @if($projectImages->isNotEmpty())
    <section class="section">
        <h2>Project images</h2>
        @foreach($projectImages as $image)
            <div class="image-item"><img src="{{ $image['data'] }}" alt="{{ $image['name'] }}"><p class="image-caption">{{ $image['name'] }}</p></div>
        @endforeach
    </section>
    @endif

    <section class="section">
        <h2>Project team</h2>
        <table class="data-table records">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead>
            <tbody>
                @if($project->user)
                    <tr><td>{{ $project->user->name }}</td><td>{{ $project->user->email }}</td><td>Project owner</td></tr>
                @endif
                @forelse($project->members as $member)
                    <tr><td>{{ $member->name }}</td><td>{{ $member->email }}</td><td>{{ $member->role_label }}</td></tr>
                @empty
                    @unless($project->user)<tr><td colspan="3" class="muted">No team members recorded.</td></tr>@endunless
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="section">
        <h2>Phases and milestones</h2>
        <table class="data-table records">
            <thead><tr><th>Phase</th><th>Description</th><th>Start</th><th>Due</th></tr></thead>
            <tbody>
                @forelse($project->phases as $phase)
                    <tr><td>{{ $phase->name }}</td><td>{{ $phase->description ?: '—' }}</td><td>{{ $phase->start_date ?: '—' }}</td><td>{{ $phase->due_date ?: '—' }}</td></tr>
                @empty
                    <tr><td colspan="4" class="muted">No phases or milestones recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="section">
        <h2>Project tasks</h2>
        <table class="data-table records">
            <thead><tr><th>Task</th><th>Phase</th><th>Owner</th><th>Assigned to</th><th>Status</th><th>Start</th><th>Due</th></tr></thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr><td>{{ $task->name }}<br><span class="muted">{{ $task->description }}</span></td><td>{{ $task->phase?->name ?? '—' }}</td><td>{{ $task->user?->name ?? '—' }}</td><td>{{ $task->assignee?->name ?? 'Unassigned' }}</td><td>{{ ['planned' => 'To Do', 'pending' => 'In Progress', 'completed' => 'Completed'][strtolower($task->status)] ?? $task->status }}</td><td>{{ $task->start_date ?: '—' }}</td><td>{{ $task->due_date ?: '—' }}</td></tr>
                @empty
                    <tr><td colspan="7" class="muted">No tasks recorded for this project.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="section">
        <h2>Related project files</h2>
        <table class="data-table records">
            <thead><tr><th>File</th><th>Type</th><th>Size</th><th>Uploaded by</th><th>Date added</th></tr></thead>
            <tbody>
                @forelse($project->files->sortBy('original_name') as $file)
                    <tr><td>{{ $file->original_name }}</td><td>{{ $file->mime_type ?: '—' }}</td><td>{{ number_format($file->size / 1048576, 2) }} MB</td><td>{{ $file->user?->name ?? '—' }}</td><td>{{ $file->created_at?->format('M j, Y') ?? '—' }}</td></tr>
                @empty
                    <tr><td colspan="5" class="muted">No files are attached to this project.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <footer class="footer">Civika project report · Includes available project records as of {{ now()->format('F j, Y g:i A') }}</footer>
</body>
</html>
