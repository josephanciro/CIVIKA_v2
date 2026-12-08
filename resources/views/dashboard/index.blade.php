@extends('layouts.app')

@section('title', 'Project Manager Dashboard')

@push('styles')
    @vite(['resources/css/dashboard/dashboard.css'])
@endpush

@section('content')
@auth
<main class="dashboard-page">
    <section class="welcome">
        <div>
            <p class="eyebrow">YOUR WORKSPACE</p>
            <h1>Good day, {{ str(auth()->user()->name)->before(' ') }}.</h1>
            <p>Here's what's happening with your projects.</p>
        </div>
        @if (auth()->user()->hasRole('admin', 'project_manager'))
        <a href="{{ route('projects.create') }}" class="dashboard-primary-button">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> New Project
        </a>
        @endif
    </section>

    <section class="stats" aria-label="Workspace summary">
        <article class="stat-card">
            <div class="stat-card-top"><span class="stat-label">TOTAL PROJECTS</span><span class="stat-icon"><i class="fa-solid fa-folder-open"></i></span></div>
            <div class="stat-number">{{ $projects->count() }}</div>
            <div class="stat-small">Projects you own</div>
        </article>
        <article class="stat-card">
            <div class="stat-card-top"><span class="stat-label">IN PROGRESS</span><span class="stat-icon"><i class="fa-solid fa-chart-line"></i></span></div>
            <div class="stat-number">{{ $projects->where('status', 'In Progress')->count() }}</div>
            <div class="stat-small">Projects being worked on</div>
        </article>
        <article class="stat-card">
            <div class="stat-card-top"><span class="stat-label">YOUR TASKS</span><span class="stat-icon"><i class="fa-solid fa-list-check"></i></span></div>
            <div class="stat-number">{{ $tasks->count() }}</div>
            <div class="stat-small">Tasks assigned to you</div>
        </article>
    </section>

    <section class="content-grid">
        <div class="card projects-card">
            <div class="card-header">
                <div><p class="eyebrow">OVERVIEW</p><h2>Active Projects</h2></div>
                <a href="{{ route('projects.index') }}" class="view-all">View all <span aria-hidden="true">→</span></a>
            </div>

            @forelse ($projects as $project)
                <article class="project">
                    <div class="project-top">
                        <div class="project-name"> {{ $project->name }} </div>
                        <div class="status">{{ $project->status }}</div>
                    </div>
                    <div class="progress-meta"><span>Progress</span><strong>{{ $project->completion_percentage ?? 0 }}%</strong></div>
                    <div class="progress-bar" role="progressbar" aria-valuenow="{{ $project->completion_percentage ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress" style="width: {{ max(0, min(100, $project->completion_percentage ?? 0)) }}%;"></div>
                    </div>
                    <div class="project-bottom">
                        <span>{{ $project->tasks()->count() }} tasks</span>
                        <span>Due {{ $project->due_date ?: 'Not set' }}</span>
                    </div>
                    <div class="project-actions">
                        <a href="{{ route('projects.tasks.index', $project) }}"><i class="fa-solid fa-list-check"></i> View tasks</a>
                    </div>
                </article>
                @empty
                <div class="empty-state">
                    <span class="empty-state-icon"><i class="fa-solid fa-folder-open"></i></span>
                    <h3>No projects yet</h3>
                    <p>Create your first project to start organizing your work.</p>
                    @if (auth()->user()->hasRole('admin', 'project_manager'))
                    <a href="{{ route('projects.create') }}" class="dashboard-primary-button">Create a project</a>
                    @endif
                </div>
                @endforelse<!-- End forelse Project -->
                
            </div>
            <!-- RIGHT COLUMN -->
            <div>
                    <!-- UPCOMING TASKS -->
                    <div class="card">
                        <div class="card-header">
                            <h2>Upcoming Tasks</h2>
                            <a href="{{ route('tasks.allTasks') }}" class="view-all">View all →</a>
                        </div>
                        @forelse ($projects as $project)
                        @foreach ($project->tasks as $task)

                        <div class="task">
                            <div class="task-icon"><i class="fa-solid fa-list-check" aria-hidden="true"></i></div>
                            <div class="task-info">
                                <div class="task-name">{{ $task->name }}</div>
                                <div class="task-date">{{ $task->due_date ?: 'No due date' }} · {{ ucfirst($task->status) }}</div>
                            </div>
                        </div>
                        
                        @endforeach
                        @empty
                        <p>No tasks for this project yet.</p>
                        @endforelse

                
                </div>
                <a class="shortcut-link" href="{{ route('projects.index') }}"><span class="shortcut-icon"><i class="fa-solid fa-folder"></i></span><span><strong>All Projects</strong><small>Review your projects</small></span><i class="fa-solid fa-chevron-right"></i></a>
                <a class="shortcut-link" href="{{ route('tasks.allTasks') }}"><span class="shortcut-icon"><i class="fa-solid fa-list-check"></i></span><span><strong>All Tasks</strong><small>Review your assigned tasks</small></span><i class="fa-solid fa-chevron-right"></i></a>
                <a class="shortcut-link" href="{{ route('reports.index') }}"><span class="shortcut-icon"><i class="fa-solid fa-chart-column"></i></span><span><strong>Reports</strong><small>View project summaries</small></span><i class="fa-solid fa-chevron-right"></i></a>
            </div>
        </div>
    </section>
</main>
@else
    @include('components.not_logged_in')
@endauth
@endsection
