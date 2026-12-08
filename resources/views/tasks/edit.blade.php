@extends('layouts.app')

@section('title', 'Edit Task')

@push('styles')
    @vite(['resources/css/projects/pro-edit.css'])
@endpush

@section('content')
@auth
<div class="projects-page">
    <div class="projects-header"><div><h1>Edit Task</h1><p>Update the task details and assignment.</p></div></div>
    <form class="edit-form-card" action="{{ route('projects.tasks.update', [$project, $task]) }}" method="POST">
        @csrf @method('PUT')
        @if ($errors->any())<div class="form-message show" role="alert"><strong>Please correct the following:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <section class="form-section"><h2 class="form-section-title">Task Information</h2><p class="form-section-description">Edit the task's details below.</p>
            <div class="form-grid">
                <div class="form-group"><label for="name">Task Name <span class="required">*</span></label><input class="form-control" id="name" name="name" value="{{ old('name', $task->name) }}" maxlength="255" required></div>
                <div class="form-group"><label for="assigned_to">Assign To</label><select class="form-control" id="assigned_to" name="assigned_to"><option value="">Unassigned</option>@foreach ($users as $user)<option value="{{ $user->id }}" @selected((string) old('assigned_to', $task->assigned_to) === (string) $user->id)>{{ $user->name }}</option>@endforeach</select></div>

                <div class="form-group full-width"><label for="phase_id">Phase</label><select class="form-control" id="phase_id" name="phase_id"><option value="">No phase</option>@foreach ($phases as $phase)<option value="{{ $phase->id }}" @selected((string) old('phase_id', $task->phase_id) === (string) $phase->id)>{{ $phase->name }}</option>@endforeach</select></div>

                <div class="form-group full-width"><label for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $task->description) }}</textarea></div>

                <div class="form-group"><label for="status">Status <span class="required">*</span></label><select class="form-control" id="status" name="status" required>@foreach (['planned' => 'To Do', 'pending' => 'In Progress', 'completed' => 'Completed'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $task->status) === $value)>{{ $label }}</option>@endforeach</select></div>
                <div class="form-group"><label for="start_date">Start Date</label><input class="form-control" type="date" id="start_date" name="start_date" value="{{ old('start_date', $task->start_date) }}"></div>
                <div class="form-group"><label for="due_date">Due Date</label><input class="form-control" type="date" id="due_date" name="due_date" value="{{ old('due_date', $task->due_date) }}"></div>
            </div>
        </section>
        <div class="form-actions"><a class="secondary-btn" href="{{ route('projects.tasks.index', $project) }}">Cancel</a><button class="primary-button" type="submit">Save Changes</button></div>
    </form>
</div>
@else
@include('components.not_logged_in')
@endauth
@endsection
