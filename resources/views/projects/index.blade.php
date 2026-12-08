@extends('layouts.app')

@section('title', 'Project Manager - Projects')

@push('styles')
    @vite(['resources/css/projects/projects.css'])
@endpush

@push('scripts')
    @vite(['resources/js/projects/projects.js'])
@endpush

@section('content')
        @auth

        <!-- PROJECTS PAGE -->
        <div class="projects-page">
            <!-- HEADER -->
            <div class="projects-header">
                <div>
                    <h1>Projects</h1>
                    <p>Manage and monitor your current projects.</p>
                </div>
                @if (auth()->user()->hasRole('admin', 'project_manager'))
                <a href="{{ route('projects.create') }}" class="create-btn">
                    + Create New Project
                </a>
                @endif
            </div>

            <!-- FILTERS -->
            <div class="project-filters" role="group" aria-label="Filter projects">
                <button class="active" type="button" data-filter="all" aria-pressed="true">
                    All Projects
                </button>

                <button type="button" data-filter="progress" aria-pressed="false">
                    In Progress
                </button>

                <button type="button" data-filter="planning" aria-pressed=  "false">
                    Planning
                </button>

                <button type="button" data-filter="completed" aria-pressed="false">
                    Completed
                </button>
            </div>

            <!-- PROJECT LIST -->
            <div class="projects-list" id="projectsList">

                @forelse ($projects as $project)

                <article class="project-card">
                    <div class="project-card-top">
                        <div>
                            <h2>{{ $project->name }}</h2>
                            <div class="project-type">Bridge Construction</div>
                        </div>

                        <span class="project-status status-progress"> {{ $project->status }} </span>
                    </div>

                    <p class="project-description">
                        {{ $project->description }}
                    </p>

                    <!-- I dunno how this part -->
                    <!-- just thought of it maybe it should be based on the tasks and how many of it is finished and it auto calculates when you add or remove a task and finish one -->
                    <div class="progress-info">
                        <span>Progress</span>
                        <strong> {{ $project->completion_percentage }}%</strong>
                    </div>

                    <!-- this will be project tasks -->
                    <!-- I dunno how this part too -->
                    <div class="progress-bar">
                        <div class="progress" 
                        style="--progress-width: {{ $project->completion_percentage }}%;"></div>
                    </div>

                    <div class="project-details">
                        <span>Start: {{ $project->start_date }}</span>
                        <span>Due: {{ $project->due_date }}</span>
                    </div>

                    <a href="{{ route('projects.show', [$project]) }}" class="view-project">View Project →</a>
                    <a href="{{ route('projects.tasks.index', $project) }}" class="view-project">Tasks ({{ $project->tasks()->count() }}) →</a>
                </article>
                @empty
                <!-- Display something if projects table is empty -->
                <p>no projects yet</p>
                @endforelse
            </div>
        </div>
        @else
        @include('components.not_logged_in')
        @endauth


@endsection
