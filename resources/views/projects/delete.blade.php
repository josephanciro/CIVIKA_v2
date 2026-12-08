@extends('layouts.app')

@section('title', 'Project Manager - Delete Project')

@push('styles')
    @vite(['resources/css/projects/delete.css'])
@endpush

@section('content')
    @auth
        <div class="delete-page">
            <a href="{{ route('projects.show', $project) }}" class="delete-back-link">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                Back to Project
            </a>

            <header class="delete-page-header">
                <div>
                    <p class="delete-eyebrow">PROJECT WORKSPACE</p>
                    <h1>Delete Project</h1>
                    <p>Review the project information before confirming deletion.</p>
                </div>
            </header>

            <div class="delete-layout">
                <section class="delete-card">
                    <div class="delete-icon"><i class="fa-solid fa-trash-can" aria-hidden="true"></i></div>
                    <h2>Are you sure you want to delete this project?</h2>
                    <p class="delete-description">You are about to delete this project from your workspace. Review its details carefully before proceeding.</p>

                    <div class="delete-warning" role="note">
                        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                        <p><strong>Warning:</strong> This action cannot be undone. The project and its related information may be permanently removed.</p>
                    </div>

                    <div class="project-summary">
                        <div class="project-summary-heading">
                            <div>
                                <h3>{{ $project->name }}</h3>
                                <p class="project-type">{{ $project->category ?: 'Uncategorized project' }}</p>
                            </div>
                            <span class="project-status">{{ strtoupper($project->status ?: 'Not set') }}</span>
                        </div>
                        <div class="project-summary-details">
                            <div class="summary-item"><span>Project ID</span><strong>#{{ $project->id }}</strong></div>
                            <div class="summary-item"><span>Progress</span><strong>{{ $project->completion_percentage ?? 0 }}%</strong></div>
                            <div class="summary-item"><span>Start Date</span><strong>{{ $project->start_date ?: 'Not set' }}</strong></div>
                            <div class="summary-item"><span>Due Date</span><strong>{{ $project->due_date ?: 'Not set' }}</strong></div>
                        </div>
                    </div>

                    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="delete-confirmation" id="deleteForm">
                        @csrf
                        @method('DELETE')
                        <label for="confirmProjectName">Type <span>{{ $project->name }}</span> to confirm deletion.</label>
                        <input type="text" id="confirmProjectName" name="confirmProjectName" placeholder="Enter the project name" autocomplete="off" required>
                        <div class="delete-actions">
                            <a href="{{ route('projects.show', $project) }}" class="delete-btn">Cancel</a>
                            <button class="delete-btn danger" id="confirmDeleteBtn" type="submit" disabled>
                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                Delete Project
                            </button>
                        </div>
                    </form>
                </section>

                <aside class="delete-card delete-help-card">
                    <h2>Before You Delete</h2>
                    <p class="delete-description">Make sure deleting this project is the right decision for your workspace.</p>
                    <div class="delete-info-list">
                        <div class="delete-info-item"><span class="delete-info-icon"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span><div><h3>Review project records</h3><p>Check tasks, progress, and other information you may need later.</p></div></div>
                        <div class="delete-info-item"><span class="delete-info-icon"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span><div><h3>Check team assignments</h3><p>Consider whether project assignments need to be transferred.</p></div></div>
                        <div class="delete-info-item"><span class="delete-info-icon"><i class="fa-solid fa-file-shield" aria-hidden="true"></i></span><div><h3>Keep important information</h3><p>Save any records or documents you may need for future reference.</p></div></div>
                        <div class="delete-info-item"><span class="delete-info-icon"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></span><div><h3>Consider other options</h3><p>If the project is inactive, updating its status may be a better option.</p></div></div>
                    </div>
                    <div class="delete-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i><span>You can return to the project details page if you only need to make changes.</span></div>
                    <a href="{{ route('projects.edit', $project) }}" class="delete-btn edit-project-link"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit Project Instead</a>
                </aside>
            </div>
        </div>
    @else
        @include('components.not_logged_in')
    @endauth
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('deleteForm');
            const input = document.getElementById('confirmProjectName');
            const button = document.getElementById('confirmDeleteBtn');
            if (!form || !input || !button) return;

            const projectName = @json($project->name);
            const updateButton = () => {
                button.disabled = input.value.trim() !== projectName;
            };

            input.addEventListener('input', updateButton);
            form.addEventListener('submit', (event) => {
                if (input.value.trim() !== projectName) {
                    event.preventDefault();
                    input.setCustomValidity('Enter the exact project name to confirm deletion.');
                    input.reportValidity();
                }
            });
            input.addEventListener('input', () => input.setCustomValidity(''));
            updateButton();
        });
    </script>
@endpush
