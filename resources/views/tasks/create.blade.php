@extends('layouts.app')

@section('title', 'Create Task | Civika')

@push('styles')
    @vite(['resources/css/projects/pro-create.css'])
    @vite(['resources/css/forms/entity-forms.css'])
@endpush

@section('content')
@auth
<div class="create-page entity-form-page">
    <header class="create-header">
        <div><p class="section-label">TASK MANAGEMENT</p><h1>Create Task</h1><p>Add a clear task, set its schedule, and assign a teammate.</p></div>
        <div class="header-icon"><i class="fa-solid fa-list-check" aria-hidden="true"></i></div>
    </header>
    <div class="form-card">
        @if ($errors->any())
            <div class="form-feedback error" role="alert"><strong>Please correct the following:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form action="{{ $project ? route('projects.tasks.store', $project) : route('tasks.store') }}" method="POST">
            @csrf
            @if (!$project)
                <section class="form-section">
                    <h2 class="form-section-title">Project</h2>
                    <p class="form-section-description">Choose which project this task belongs to.</p>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="project_id">Project <span class="required">*</span></label>
                            <select id="project_id" name="project_id" required>
                                <option value="">Select a project</option>
                                @foreach (($projects ?? collect()) as $option)
                                    <option value="{{ $option->id }}" @selected(old('project_id') == $option->id)>{{ $option->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </section>
            @endif

            <section class="form-section">
                <h2 class="form-section-title">Task Details</h2>
                <p class="form-section-description">Describe the work so the assigned teammate knows what to do.</p>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="name">Task Name <span class="required">*</span></label>
                        <input id="name" name="name" value="{{ old('name') }}" maxlength="255" placeholder="e.g. Complete site survey" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Add instructions, deliverables, or notes">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="phase_id">Phase / Milestone</label>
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
                        <label for="assigned_to">Assign To</label>
                        <select id="assigned_to" name="assigned_to"><option value="">Unassigned</option>@foreach ($users as $user)<option value="{{ $user->id }}" @selected(old('assigned_to') == $user->id)>{{ $user->name }}</option>@endforeach</select>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h2 class="form-section-title">Status &amp; Schedule</h2>
                <p class="form-section-description">You can update task progress as work moves forward.</p>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="status">Status <span class="required">*</span></label>
                        <select id="status" name="status" required>@foreach (['planned' => 'To Do', 'pending' => 'In Progress', 'completed' => 'Completed'] as $value => $label)<option value="{{ $value }}" @selected(old('status', 'planned') === $value)>{{ $label }}</option>@endforeach</select>
                    </div>
                    <div class="form-group"><label for="start_date">Start Date</label><input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}"></div>
                    <div class="form-group"><label for="due_date">Due Date</label><input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}"></div>
                </div>
            </section>

            <div class="form-actions">
                <a class="secondary-btn" href="{{ $project ? route('projects.tasks.index', $project) : route('tasks.allTasks') }}">Cancel</a>
                <button class="primary-button" type="submit"><i class="fa-solid fa-plus" aria-hidden="true"></i> Create Task</button>
            </div>
        </form>
    </div>
</div>
@else
@include('components.not_logged_in')
@endauth
@endsection
