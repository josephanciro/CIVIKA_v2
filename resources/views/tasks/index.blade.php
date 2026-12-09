@extends('layouts.app')

@section('title', 'Project Tasks')

@push('styles')
    @vite(['resources/css/tasks/index.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tasks/index.js'])
@endpush

@section('content')
<section class="page-content">
    <div class="page-heading">
        <div>
            <h1>{{ $project->name }} Tasks</h1>
            <p>Manage the tasks for this project.</p>
        </div>
        @if (auth()->user()->hasRole('admin', 'project_manager'))
        <a class="primary-button" href="{{ route('projects.tasks.create', $project) }}">+ Create Task</a>
        @endif
    </div>

    @if (session('success')) <p role="status">{{ session('success') }}</p> @endif

    <div class="task-panel">
        <div class="panel-header"><div><h2>Project Tasks</h2><p>{{ $tasks->count() }} task(s) in this project.</p></div></div>
        <div class="filter-section">
            <div class="search-box"><input type="text" id="taskSearch" placeholder="Search tasks..." aria-label="Search tasks"></div>
            <select class="filter-select" id="statusFilter" aria-label="Filter by status">
                <option value="">All Statuses</option>
                <option value="planned">To Do</option><option value="pending">In Progress</option><option value="completed">Completed</option>
            </select>
            <select class="filter-select" id="priorityFilter" aria-label="Filter by priority"><option value="">All Priorities</option></select>
            <button class="reset-button" type="button" id="resetFilters">Reset</button>
        </div>
        <div class="table-wrapper">
            <table class="task-table">

                    <thead><tr><th>Task</th><th>Owner</th><th>Assigned To</th><th>Phase</th><th>Status</th><th>Start Date</th><th>Due Date</th><th>Actions</th></tr></thead>


                <tbody id="taskTableBody">
                @forelse ($tasks as $task)
                    <tr data-status="{{ $task->status }}">
                        <td><div class="task-name">{{ $task->name }}</div><span class="task-project">{{ $task->description }}</span></td>
                        <td>{{ $task->user?->name ?? '—' }}</td>
                        <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                        <td>{{ $task->phase?->name ?? '—' }}</td>

                        <td><span class="status status-progress">{{ ['planned' => 'To Do', 'pending' => 'In Progress', 'completed' => 'Completed'][$task->status] ?? $task->status }}</span></td>
                        <td>{{ $task->start_date ?: '—' }}</td><td>{{ $task->due_date ?: '—' }}</td>
                        <td>
                            <div class="action-buttons">
                                
                            @if (auth()->user()->canManageProject($project))
                            <a class="action-button" href="{{ route('projects.tasks.edit', [$project, $task]) }}" aria-label="Edit task"><i class="fa-solid fa-pen"></i></a>
                            @endif

                            @if (auth()->user()->hasRole('admin', 'project_manager'))
                            <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}" method="POST" onsubmit="return confirm('Delete this task?')">@csrf @method('DELETE')<button class="action-button delete" type="submit" aria-label="Delete task"><i class="fa-solid fa-trash"></i></button></form>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="8">No tasks for this project yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="empty-state" id="emptyState" hidden>No tasks match your filters.</div>
        <div class="table-footer" id="tableFooter">Showing {{ $tasks->count() }} tasks</div>
    </div>
</section>
@endsection
