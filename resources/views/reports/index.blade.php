@extends('layouts.app')
@section('title', 'Reports | Civika')
@section('main-class', 'reports-main')
@push('styles') @vite(['resources/css/reports/index.css']) @endpush

@section('content')
<div class="workspace-page">
    <header class="workspace-heading"><div><p class="eyebrow">WORKSPACE</p><h1>Reports</h1><p>Live summaries generated from your project and task records.</p></div><a class="primary-button" href="{{ route('reports.export') }}"><i class="fa-solid fa-download"></i> Export CSV</a></header>
    <section class="stats-grid">
        <article class="stat-card"><span>Total Projects</span><strong>{{ $projects->count() }}</strong></article>
        <article class="stat-card"><span>Total Tasks</span><strong>{{ $totalTasks }}</strong></article>
        <article class="stat-card"><span>Completed Tasks</span><strong>{{ $completedTasks }}</strong></article>
        <article class="stat-card"><span>Active Projects</span><strong>{{ $activeProjects }}</strong></article>
    </section>
    <section class="workspace-panel"><div class="panel-heading"><div><h2>Project Progress Report</h2><p>Current status, schedule, completion, and task count.</p></div><input id="reportSearch" placeholder="Search projects..."></div>
        <div class="table-wrap"><table id="reportTable"><thead><tr><th>Project</th><th>Category</th><th>Status</th><th>Due Date</th><th>Progress</th><th>Tasks</th></tr></thead><tbody>
        @forelse($projects as $project)<tr><td><strong>{{ $project->name }}</strong></td><td>{{ $project->category }}</td><td><span class="pill">{{ $project->status }}</span></td><td>{{ $project->due_date ?: '—' }}</td><td><div class="progress"><span style="width: {{ min(100, max(0, (int) $project->completion_percentage)) }}%"></span></div>{{ (int) $project->completion_percentage }}%</td><td>{{ $project->tasks_count }}</td></tr>
        @empty<tr><td colspan="6" class="empty">No projects available to report.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</div>
@endsection
@push('scripts') @vite(['resources/js/reports/index.js']) @endpush
