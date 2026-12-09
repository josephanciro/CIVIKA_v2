@extends('layouts.app')
@section('title', $project->name . ' Phases | Civika')
@push('styles') @vite(['resources/css/phases/index.css']) @endpush

@section('content')
@php
    $statusLabels = ['planned' => 'To Do', 'pending' => 'In Progress', 'completed' => 'Completed'];
        $canEdit = auth()->user()->hasRole('admin', 'project_manager') && auth()->user()->canManageProject($project);
    $fmt = fn ($date) => $date ? \Carbon\Carbon::parse($date)->format('M d, Y') : null;
@endphp
<div class="workspace-page">
    <header class="workspace-heading">
        <div>
            <p class="eyebrow">PROJECT PHASES</p>
            <h1>{{ $project->name }}</h1>
            <p>Break the project into phases (milestones). Each phase holds its tasks.</p>
        </div>
        <a class="secondary-button" href="{{ route('projects.show', $project) }}"><i class="fa-solid fa-arrow-left"></i> Back to project</a>
    </header>

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if ($canEdit)
    <section class="workspace-panel">
        <div class="panel-heading">
            <div>
                <h2>Add Phase</h2>
                <p>For example: Planning, Construction, Inspection.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('projects.phases.store', $project) }}" class="phase-form">
            @csrf
            <input type="hidden" name="form" value="add">
            <label class="field">Phase name *
                <input name="name" value="{{ old('form') === 'add' ? old('name') : '' }}" maxlength="255" required>
            </label>
            <label class="field">Start date
                <input type="date" name="start_date" value="{{ old('form') === 'add' ? old('start_date') : '' }}">
            </label>
            <label class="field">Due date
                <input type="date" name="due_date" value="{{ old('form') === 'add' ? old('due_date') : '' }}">
            </label>
            <label class="field full">Description
                <textarea name="description" rows="2">{{ old('form') === 'add' ? old('description') : '' }}</textarea>
            </label>
            <div class="form-actions">
                <button class="primary-button" type="submit"><i class="fa-solid fa-plus"></i> Add Phase</button>
            </div>
        </form>
    </section>
    @endif

    @forelse ($phases as $phase)
        @php
            $total = $phase->tasks->count();
            $done = $phase->tasks->where('status', 'completed')->count();
            $percent = $total ? (int) round($done / $total * 100) : 0;
        @endphp
        <section class="workspace-panel">
            <div class="panel-heading">
                <div>
                    <h2>{{ $loop->iteration }}. {{ $phase->name }}</h2>
                    <p>
                        {{ $fmt($phase->start_date) ?? 'No start date' }} to {{ $fmt($phase->due_date) ?? 'No due date' }}
                        &middot; {{ $done }} of {{ $total }} task(s) done
                    </p>
                </div>
                <div class="phase-progress">
                    <span class="progress"><span style="width: {{ $percent }}%"></span></span>{{ $percent }}%
                </div>
            </div>

            @if ($phase->description)
                <p class="phase-description">{{ $phase->description }}</p>
            @endif

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Task</th><th>Assigned To</th><th>Status</th><th>Due Date</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($phase->tasks as $task)
                        <tr>
                            <td><strong>{{ $task->name }}</strong></td>
                            <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                            <td><span class="pill">{{ $statusLabels[$task->status] ?? $task->status }}</span></td>
                            <td>{{ $task->due_date ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">No tasks in this phase yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if ($canEdit)
            <div class="phase-actions">
                <a class="primary-button" href="{{ route('projects.tasks.create', ['project' => $project, 'phase' => $phase->id]) }}">+ Add task</a>

                <details>
                    <summary class="secondary-button">Edit phase</summary>
                    <form method="POST" action="{{ route('projects.phases.update', [$project, $phase]) }}" class="phase-form">
                        @csrf
                        @method('PUT')
                        <label class="field">Phase name *
                            <input name="name" value="{{ $phase->name }}" maxlength="255" required>
                        </label>
                        <label class="field">Start date
                            <input type="date" name="start_date" value="{{ $phase->start_date }}">
                        </label>
                        <label class="field">Due date
                            <input type="date" name="due_date" value="{{ $phase->due_date }}">
                        </label>
                        <label class="field full">Description
                            <textarea name="description" rows="2">{{ $phase->description }}</textarea>
                        </label>
                        <div class="form-actions">
                            <button class="primary-button" type="submit">Save changes</button>
                        </div>
                    </form>
                </details>

                <form method="POST" action="{{ route('projects.phases.destroy', [$project, $phase]) }}" onsubmit="return confirm('Delete this phase? Its tasks stay in the project without a phase.')">
                    @csrf
                    @method('DELETE')
                    <button class="secondary-button" type="submit">Delete phase</button>
                </form>
            </div>
            @endif
        </section>
    @empty
        <section class="workspace-panel">
            <p class="empty">No phases yet. Add the first phase of this project above.</p>
        </section>
    @endforelse

    @if ($unassignedTasks->isNotEmpty())
    <section class="workspace-panel">
        <div class="panel-heading">
            <div>
                <h2>Tasks without a phase</h2>
                <p>{{ $unassignedTasks->count() }} task(s). Edit a task to place it in a phase.</p>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Task</th><th>Assigned To</th><th>Status</th><th>Due Date</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($unassignedTasks as $task)
                    <tr>
                        <td><strong>{{ $task->name }}</strong></td>
                        <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                        <td><span class="pill">{{ $statusLabels[$task->status] ?? $task->status }}</span></td>
                        <td>{{ $task->due_date ?: '—' }}</td>
                        <td><a href="{{ route('projects.tasks.edit', [$project, $task]) }}">Edit</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endif
</div>
@endsection
