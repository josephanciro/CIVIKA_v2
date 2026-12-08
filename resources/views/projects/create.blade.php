@extends('layouts.app')

@section('title', 'Project Manager - Create Project')

@push('styles')
    @vite(['resources/css/projects/pro-create.css'])
    @vite(['resources/css/map/map.css'])
@endpush

@push('scripts')
    @vite(['resources/js/projects/pro-create.js'])
    @vite(['resources/js/projects/project-location.js'])
@endpush

@section('content')
    @auth
        <div class="create-page">
            <div class="create-header">
                <div>
                    <div class="section-label">PROJECT MANAGEMENT</div>
                    <h1>Create New Project</h1>
                    <p>Add the basic information for a new project.</p>
                </div>
                <div class="header-icon">
                    <i class="fa-solid fa-folder-plus" aria-hidden="true"></i>
                </div>
            </div>

            <div class="form-card">
                @if ($errors->any())
                    <div class="form-feedback error" role="alert">
                        <strong>Project could not be created.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('projects.store') }}" method="POST" id="createProjectForm">
                    @csrf

                    <section class="form-section">
                        <div class="form-section-heading">
                            <div class="section-icon"><i class="fa-solid fa-file-lines" aria-hidden="true"></i></div>
                            <div>
                                <h2>Project Information</h2>
                                <p>Enter the main details about your project.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group full">
                                <label for="projectName">Project Name <span>*</span></label>
                                <input type="text" id="projectName" name="name" value="{{ old('name') }}" placeholder="Enter project name" required maxlength="255">
                            </div>

                            <div class="form-group">
                                <label for="projectType">Project Category <span>*</span></label>
                                <select id="projectType" name="category" required>
                                    <option value="">Select project type</option>
                                    @foreach (['Road Development', 'Bridge Construction', 'Public Facility', 'Infrastructure', 'Other'] as $category)
                                        <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="status">Initial Status</label>
                                <select id="status" name="status">
                                    @foreach (['Planning', 'In Progress', 'On Hold', 'Completed', 'Cancelled'] as $status)
                                        <option value="{{ $status }}" @selected(old('status', 'Planning') === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group full">
                                <label for="description">Project Description</label>
                                <textarea id="description" name="description" placeholder="Describe the project, its goals, and expected outcomes..." rows="5">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </section>

                    <section class="form-section">
                        <div class="form-section-heading">
                            <div class="section-icon"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i></div>
                            <div>
                                <h2>Project Schedule</h2>
                                <p>Set the planned start and expected completion dates.</p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="startDate">Start Date <span>*</span></label>
                                <input type="date" id="startDate" name="start_date" value="{{ old('start_date') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="endDate">Expected Due Date <span>*</span></label>
                                <input type="date" id="endDate" name="due_date" value="{{ old('due_date') }}" required>
                            </div>
                        </div>
                    </section>

                    <section class="form-section">
                        <div class="form-section-heading">
                            <div class="section-icon"><i class="fa-solid fa-coins" aria-hidden="true"></i></div>
                            <div>
                                <h2>Budget &amp; Scope</h2>
                                <p>Set the approved budget and describe what the project includes.</p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group full">
                                <label for="approvedBudget">Approved Budget</label>
                                <input type="number" id="approvedBudget" name="approved_budget" value="{{ old('approved_budget') }}" placeholder="0.00" min="0" step="0.01">
                            </div>
                            <div class="form-group full">
                                <label for="scope">Project Scope</label>
                                <textarea id="scope" name="scope" rows="5" placeholder="What is included in this project? List the main deliverables and what is out of scope...">{{ old('scope') }}</textarea>
                            </div>
                        </div>
                    </section>

                    <section class="form-section" style="border: none; margin-bottom: 10px; padding-bottom: 15px;">
                        <div class="form-section-heading">
                            <div class="section-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></div>
                            <div>
                                <h2>Project Location</h2>
                                <p>Specify where the project will take place.</p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group full">
                                <label for="location">Location <span>*</span></label>
                                <div class="input-with-icon">
                                    <i class="fa-solid fa-map-pin" aria-hidden="true"></i>
                                    <input type="text" id="location" name="location" value="{{ old('location') }}" placeholder="Enter project location" required maxlength="255">
                                </div>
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
                                value="{{ old('latitude') }}" 
                                placeholder="Enter Latitude" 
                                step="any"
                                required >
                            </div>
                            <div class="input-with-icon">
                                <input 
                                type="number" 
                                id="longitude" 
                                name="longitude" 
                                value="{{ old('longitude') }}" 
                                placeholder="Enter Longitude" 
                                step="any"
                                required >
                            </div>
                        </div>
                    </div>

                    
                    <section class="map-display-panel">
                        <div class="map-display-heading">
                            <div>
                                <h2>Map</h2><p class="map-subtitle">Click location</p>
                            </div>
                        </div>

                        <! -- Map Display -->
                        <div id="map" aria-label="Interactive map of project locations"></div>
                        <p class="map-footnote"><i class="fa-solid fa-circle-info"></i> Projects added here are kept in this browser session only and are not saved to the database.</p>

                    </section>

                    <div id="createProjectFeedback" class="form-feedback" role="status" aria-live="polite" hidden></div>

                    <div class="form-actions">
                        <a href="{{ route('projects.index') }}" class="cancel-btn">Cancel</a>
                        <button type="submit" class="save-btn" id="createProjectBtn">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            Create Project
                        </button>
                    </div>
                </form>
            </div>

            <div class="form-footer">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <span>Make sure the project details are correct before creating it.</span>
            </div>
        </div>
    @else
        @include('components.not_logged_in')
    @endauth
@endsection
