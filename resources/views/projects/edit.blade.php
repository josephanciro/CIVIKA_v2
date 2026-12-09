@extends('layouts.app')

@section('title', 'Edit Project | Civika')

@push('styles')
    @vite(['resources/css/projects/pro-edit.css'])
    @vite(['resources/css/map/map.css'])
    @vite(['resources/css/forms/entity-forms.css'])
@endpush

@push('scripts')
    @vite(['resources/js/projects/pro-edit.js'])
    @vite(['resources/js/projects/project-location.js'])
    @vite(['resources/js/projects/project-image.js'])
@endpush

@section('content')
@auth
<div class="projects-page entity-form-page">
    <header class="projects-header">
        <div><p class="section-label">PROJECT MANAGEMENT</p><h1>Edit Project</h1><p>Update the details, schedule, photo, and site location.</p></div>
    </header>

    <form id="editProjectForm" class="edit-form-card" action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="form-message show" role="alert">
                <strong>Please correct the following:</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="form-section">
            <h2 class="form-section-title">Project Information</h2>
            <p class="form-section-description">Update the name and basic details.</p>
            <div class="form-grid">
                <div class="form-group">
                    <label for="projectName">Project Name <span class="required">*</span></label>
                    <input class="form-control" type="text" id="projectName" name="name" value="{{ old('name', $project->name) }}" placeholder="Enter project name" maxlength="255" required>
                </div>
                <div class="form-group">
                    <label for="projectType">Project Category <span class="required">*</span></label>
                    <select class="form-control" id="projectType" name="category" required>
                        <option value="">Select project category</option>
                        @foreach (['Road Development', 'Bridge Construction', 'Public Facility', 'Infrastructure', 'Other'] as $category)
                            <option value="{{ $category }}" @selected(old('category', $project->category) === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group full-width">
                    <label for="projectDescription">Project Description</label>
                    <textarea class="form-control" id="projectDescription" name="description" rows="4" placeholder="Describe the project and its expected outcomes">{{ old('description', $project->description) }}</textarea>
                </div>
            </div>
        </section>

        <section class="form-section">
            <h2 class="form-section-title">Project Schedule</h2>
            <p class="form-section-description">Set the planned start and expected completion dates.</p>
            <div class="form-grid">
                <div class="form-group">
                    <label for="startDate">Start Date <span class="required">*</span></label>
                    <input class="form-control" type="date" id="startDate" name="start_date" value="{{ old('start_date', $project->start_date) }}" required>
                </div>
                <div class="form-group">
                    <label for="dueDate">Expected Due Date <span class="required">*</span></label>
                    <input class="form-control" type="date" id="dueDate" name="due_date" value="{{ old('due_date', $project->due_date) }}" required>
                </div>
                <div class="form-group">
                    <label for="projectStatus">Project Status</label>
                    <select class="form-control" id="projectStatus" name="status">
                        @foreach (['Planning', 'In Progress', 'On Hold', 'Completed', 'Cancelled'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $project->status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <section class="form-section">
            <h2 class="form-section-title">Budget &amp; Scope</h2>
            <p class="form-section-description">Update the approved budget and what the project includes.</p>
            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="approvedBudget">Approved Budget</label>
                    <input class="form-control" type="number" id="approvedBudget" name="approved_budget" value="{{ old('approved_budget', $project->approved_budget) }}" placeholder="0.00" min="0" step="0.01">
                </div>
                <div class="form-group full-width">
                    <label for="scope">Project Scope</label>
                    <textarea class="form-control" id="scope" name="scope" rows="4" placeholder="List the main deliverables and what is out of scope">{{ old('scope', $project->scope) }}</textarea>
                </div>
            </div>
        </section>

        @include('projects.partials.image-upload')
        @include('projects.partials.location-picker')

        <div class="form-actions">
            <a href="{{ route('projects.show', $project) }}" class="form-btn cancel-btn"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Cancel</a>
            <button type="submit" class="form-btn save-btn"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save Changes</button>
        </div>
    </form>
</div>
@else
@include('components.not_logged_in')
@endauth
@endsection
