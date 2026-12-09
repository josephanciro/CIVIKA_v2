@extends('layouts.app')

@section('title', 'Project Manager - All Tasks')
@section('main-class', 'tasks-main')

@push('styles')
    @vite(['resources/css/tasks/index.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tasks/index.js'])
@endpush

@section('content')
<section class="page-content">
    <div class="page-heading">
        <div><h1>All Tasks</h1><p>Tasks assigned to you across your projects.</p></div>
        @if (auth()->user()->hasRole('admin', 'project_manager'))
        <a class="primary-button" href="{{ route('tasks.create') }}"><i class="fa-solid fa-plus"></i> Create Task</a>
        @endif
    </div>

    @if (session('success'))<p role="status">{{ session('success') }}</p>@endif

    <div class="summary-grid">
        <div class="summary-card"><div class="summary-top"><span class="summary-label">Total Tasks</span><div class="summary-icon"><i class="fa-solid fa-list-check"></i></div></div><div class="summary-number" id="totalTasks">{{ $tasks->count() }}</div><div class="summary-description">Tasks assigned to you</div></div>
        <div class="summary-card"><div class="summary-top"><span class="summary-label">In Progress</span><div class="summary-icon"><i class="fa-solid fa-spinner"></i></div></div><div class="summary-number" id="progressTasks">{{ $tasks->where('status', 'pending')->count() }}</div><div class="summary-description">Tasks currently ongoing</div></div>
        <div class="summary-card"><div class="summary-top"><span class="summary-label">Completed</span><div class="summary-icon"><i class="fa-solid fa-circle-check"></i></div></div><div class="summary-number" id="completedTasks">{{ $tasks->where('status', 'completed')->count() }}</div><div class="summary-description">Finished tasks</div></div>
        <div class="summary-card"><div class="summary-top"><span class="summary-label">To Do</span><div class="summary-icon"><i class="fa-solid fa-clock"></i></div></div><div class="summary-number" id="todoTasks">{{ $tasks->where('status', 'planned')->count() }}</div><div class="summary-description">Tasks waiting to start</div></div>
    </div>

    <div class="task-panel">
        <div class="panel-header"><div><h2>Your Tasks</h2><p>Search, filter, edit, or delete your assigned tasks.</p></div></div>
        <div class="filter-section">
            <div class="search-box"><input type="text" id="taskSearch" placeholder="Search tasks or projects..." aria-label="Search tasks or projects"></div>
            <select class="filter-select" id="statusFilter" aria-label="Filter by status"><option value="">All Statuses</option><option value="progress">In Progress</option><option value="todo">To Do</option><option value="completed">Completed</option></select>
            <select class="filter-select" id="priorityFilter" aria-label="Filter by priority"><option value="">All Priorities</option></select>
            <button class="reset-button" type="button" id="resetFilters">Reset</button>
        </div>
        <div class="table-wrapper">
            <table class="task-table">
                <thead><tr><th>Task</th><th>Project</th><th>Owner</th><th>Assigned To</th><th>Status</th><th>Due Date</th><th>Actions</th></tr></thead>
                <tbody id="taskTableBody">
                @forelse ($tasks as $task)
                    <tr data-status="{{ ['planned' => 'todo', 'pending' => 'progress', 'completed' => 'completed'][$task->status] ?? $task->status }}">
                        <td><div class="task-name">{{ $task->name }}</div><span class="task-project">{{ $task->description }}</span></td>
                        <td><a href="{{ route('projects.tasks.index', $task->project) }}">{{ $task->project?->name ?? 'Project unavailable' }}</a></td>
                        <td>{{ $task->user?->name ?? '—' }}</td>
                        <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                        <td><span class="status status-progress">{{ ['planned' => 'To Do', 'pending' => 'In Progress', 'completed' => 'Completed'][$task->status] ?? $task->status }}</span></td>
                        <td>{{ $task->due_date ?: '—' }}</td>
                        <td><div class="action-buttons">
                            @if ($task->project)

                                @if (auth()->user()->canManageProject($task->project))
                                <a class="action-button" href="{{ route('projects.tasks.edit', [$task->project, $task]) }}" aria-label="Edit task"><i class="fa-solid fa-pen"></i></a>
                                @endif
                                
                            @endif
                            @if (auth()->user()->hasRole('admin', 'project_manager'))
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">@csrf @method('DELETE')<button class="action-button delete" type="submit" aria-label="Delete task"><i class="fa-solid fa-trash"></i></button></form>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="7">No tasks are assigned to you yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="empty-state" id="emptyState" hidden>No tasks match your search or filters.</div>
        <div class="table-footer" id="tableFooter">Showing {{ $tasks->count() }} tasks</div>
    </div>
</section>
@endsection
