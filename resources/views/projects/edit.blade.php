@extends('layouts.app')

@section('title', 'Project Manager - Edit Project')

@push('styles')
    @vite(['resources/css/projects/pro-edit.css'])
@endpush

@push('scripts')
    @vite(['resources/js/projects/pro-edit.js'])
@endpush

@section('content')
    @auth
        <div class="projects-page">

            <div class="projects-header">
                <div>
                    <h1>Edit Project</h1>
                    <p>Update the project information and save your changes.</p>
                </div>
            </div>

            <form
                id="editProjectForm"
                class="edit-form-card"
                action="{{ route('projects.update', $project) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                {{-- Show validation errors --}}
                @if ($errors->any())
                    <div class="form-message show" role="alert">
                        <strong>Please correct the following:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Project information --}}
                <section class="form-section">
                    <h2 class="form-section-title">Project Information</h2>
                    <p class="form-section-description">
                        Edit the basic information and description of your project.
                    </p>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="projectName">
                                Project Name <span class="required">*</span>
                            </label>
                            <input
                                class="form-control"
                                type="text"
                                id="projectName"
                                name="name"
                                value="{{ old('name', $project->name) }}"
                                placeholder="Enter project name"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="projectType">
                                Project Category <span class="required">*</span>
                            </label>
                            <select
                                class="form-control"
                                id="projectType"
                                name="category"
                                required
                            >
                                <option value="">Select project category</option>
                                @foreach ([
                                    'Road Development',
                                    'Bridge Construction',
                                    'Public facility',
                                    'Infrastructure',
                                    'Other'
                                ] as $category)
                                    <option
                                        value="{{ $category }}"
                                        @selected(old('category', $project->category) === $category)
                                    >
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="projectDescription">Project Description</label>
                            <textarea
                                class="form-control"
                                id="projectDescription"
                                name="description"
                                rows="5"
                                placeholder="Describe the project"
                            >{{ old('description', $project->description) }}</textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="projectLocation">
                                Project Location <span class="required">*</span>
                            </label>
                            <input
                                class="form-control"
                                type="text"
                                id="projectLocation"
                                name="location"
                                value="{{ old('location', $project->location) }}"
                                placeholder="Enter project location"
                                required
                            >
                        </div>
                    </div>
                </section>

                {{-- Project schedule --}}
                <section class="form-section">
                    <h2 class="form-section-title">Project Schedule</h2>
                    <p class="form-section-description">
                        Update the planned start date, deadline, and current status.
                    </p>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="startDate">
                                Start Date <span class="required">*</span>
                            </label>
                            <input
                                class="form-control"
                                type="date"
                                id="startDate"
                                name="start_date"
                                value="{{ old('start_date', $project->start_date) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="dueDate">
                                Due Date <span class="required">*</span>
                            </label>
                            <input
                                class="form-control"
                                type="date"
                                id="dueDate"
                                name="due_date"
                                value="{{ old('due_date', $project->due_date) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="projectStatus">
                                Project Status <span class="required">*</span>
                            </label>
                            <select
                                class="form-control"
                                id="projectStatus"
                                name="status"
                                required
                            >
                                @foreach ([
                                    'Planning',
                                    'In Progress',
                                    'On Hold',
                                    'Completed',
                                    'Cancelled'
                                ] as $status)
                                    <option
                                        value="{{ $status }}"
                                        @selected(old('status', $project->status) === $status)
                                    >
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                    </div>
                </section>
                <div class="form-section">
                        <div class="form-group full display:">
                            <label for="coordinates">Coordinates <span>*</span></label>
                            <div class="input-with-icon" style="margin-bottom: 0.5rem;">
                                <input 
                                type="number" 
                                id="latitude" 
                                name="latitude" 
                                value="{{ $project->latitude }}" 
                                placeholder="Enter Latitude" 
                                step="any"
                                required >
                            </div>
                            <div class="input-with-icon">
                                <input 
                                type="number" 
                                id="longitude" 
                                name="longitude" 
                                value="{{ $project->longitude }}" 
                                placeholder="Enter Longitude" 
                                step="any"
                                required >
                            </div>
                        </div>
                    </div>

                                    {{-- Budget and scope --}}
                <section class="form-section">
                    <h2 class="form-section-title">Budget &amp; Scope</h2>
                    <p class="form-section-description">
                        Update the approved budget and what the project includes.
                    </p>

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="approvedBudget">Approved Budget</label>
                            <input
                                class="form-control"
                                type="number"
                                id="approvedBudget"
                                name="approved_budget"
                                value="{{ old('approved_budget', $project->approved_budget) }}"
                                placeholder="0.00"
                                min="0"
                                step="0.01"
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="scope">Project Scope</label>
                            <textarea
                                class="form-control"
                                id="scope"
                                name="scope"
                                rows="5"
                                placeholder="What is included in this project?"
                            >{{ old('scope', $project->scope) }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- Actions --}}
                <div class="form-actions">
                    <a
                        href="{{ route('projects.show', $project) }}"
                        class="form-btn cancel-btn"
                    >
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        Cancel
                    </a>

                    <button type="submit" class="form-btn save-btn">
                        <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                        Save Changes
                    </button>
                </div>
            </form>

            <div class="form-footer">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <span>
                    Review the updated project details before saving your changes.
                </span>
            </div>

        </div>
    @else
        @include('components.not_logged_in')
    @endauth
@endsection
