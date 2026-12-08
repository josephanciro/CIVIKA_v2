@extends('layouts.app')

@section('title', 'Create Task')

@push('styles')
    @vite(['resources/css/projects/pro-create.css'])
@endpush

@section('content')
@auth
<div class="create-page">
    <div class="create-header">
        <div><div class="section-label">TASK MANAGEMENT</div><h1>Create Task</h1><p>Add a task to a project and assign it to a team member.</p></div>
        <div class="header-icon"><i class="fa-solid fa-list-check" aria-hidden="true"></i></div>
    </div>
    <div class="form-card">
        @if ($errors->any())
            <div class="form-feedback error" role="alert"><strong>Please correct the following:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form action="{{ $project ? route('projects.tasks.store', $project) : route('tasks.store') }}" method="POST">
            @csrf
            @if (!$project)
                <section class="form-section"><div class="form-grid"><div class="form-group full">
                    <label for="project_id">Project <span>*</span></label>
                    <select id="project_id" name="project_id" required><option value="">Select a project</option>
                        @foreach (($projects ?? collect()) as $option)<option value="{{ $option->id }}" @selected(old('project_id') == $option->id)>{{ $option->name }}</option>@endforeach
                    </select>
                </div></div></section>
            @endif
            <section class="form-section">
                <div class="form-section-heading"><div class="section-icon"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i></div><div><h2>Task Information</h2><p>Enter the task details.</p></div></div>
                <div class="form-grid">
                    <div class="form-group full"><label for="name">Task Name <span>*</span></label><input id="name" name="name" value="{{ old('name') }}" maxlength="255" required></div>
                    <div class="form-group full"><label for="description">Description</label><textarea id="description" name="description" rows="4">{{ old('description') }}</textarea></div>

                                        <div class="form-group full">
                        <label for="phase_id">Phase</label>
                        <select id="phase_id" name="phase_id">
                            <option value="">No phase</option>
                            @if ($project)
                                @foreach ($phases as $phase)
                                    <option value="{{ $phase->id }}" @selected((string) old('phase_id', request('phase')) === (string) $phase->id)>{{ $phase->name }}</option>
                                @endforeach
                            @else
                                @foreach (($projects ?? collect()) as $option)
                                    @php $projectPhases = ($phases ?? collect())->where('project_id', $option->id); @endphp
                                    @if ($projectPhases->isNotEmpty())
                                        <optgroup label="{{ $option->name }}">
                                            @foreach ($projectPhases as $phase)
                                                <option value="{{ $phase->id }}" @selected((string) old('phase_id', request('phase')) === (string) $phase->id)>{{ $phase->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="assigned_to">Assign To</label><select id="assigned_to" name="assigned_to"><option value="">Unassigned</option>@foreach ($users as $user)<option value="{{ $user->id }}" @selected(old('assigned_to') == $user->id)>{{ $user->name }}</option>@endforeach</select>
                    </div>
                    <div class="form-group"><label for="status">Status <span>*</span></label><select id="status" name="status" required>@foreach (['planned' => 'To Do', 'pending' => 'In Progress', 'completed' => 'Completed'] as $value => $label)<option value="{{ $value }}" @selected(old('status', 'planned') === $value)>{{ $label }}</option>@endforeach</select></div>
                    <div class="form-group"><label for="start_date">Start Date</label><input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}"></div>
                    <div class="form-group"><label for="due_date">Due Date</label><input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}"></div>
                </div>
            </section>
            <div class="form-actions"><a class="secondary-btn" href="{{ $project ? route('projects.tasks.index', $project) : route('tasks.allTasks') }}">Cancel</a><button class="primary-button" type="submit">Create Task</button></div>
        </form>
    </div>
</div>
@else
@include('components.not_logged_in')
@endauth
@endsection
