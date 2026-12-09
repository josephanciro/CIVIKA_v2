
@extends('layouts.app')

@section('title', 'Project Manager - Project Details')

@push('styles')
    @vite(['resources/css/projects/pro-details.css'])
@endpush

@section('content')
    @auth
        <div class="project-details-page">

            {{-- Back navigation --}}
            <a href="{{ route('projects.index') }}" class="back-link">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                Back to Projects
            </a>

            {{-- Project header --}}
            <div class="project-header">
                <div>
                    <h1>{{ $project->name }}</h1>
                    <p>{{ $project->category }}</p>
                </div>

                <span class="status">
                    {{ $project->status }}
                </span>
            </div>

            @if ($projectImage)
                <figure class="project-cover-image">
                    <img src="{{ route('files.preview', $projectImage) }}" alt="Project photo for {{ $project->name }}">
                </figure>
            @endif

            {{-- Project details grid --}}
            <div class="details-grid">

                {{-- Left column --}}
                <div class="details-column">

                    {{-- Project description --}}
                    <section class="details-card">
                        <div class="card-header">
                            <i class="fa-regular fa-file-lines"
                               aria-hidden="true"></i>
                            <h2>Project Description</h2>
                        </div>

                        <p class="description">
                            {{ $project->description ?: 'No project description provided.' }}
                        </p>
                    </section>

                                        {{-- Time, budget and scope --}}
                    @php
                        $start = $project->start_date ? \Carbon\Carbon::parse($project->start_date)->startOfDay() : null;
                        $due = $project->due_date ? \Carbon\Carbon::parse($project->due_date)->startOfDay() : null;
                        $today = now()->startOfDay();

                        $totalDays = ($start && $due) ? max((int) $start->diffInDays($due, false), 1) : null;
                        $elapsedDays = $start ? (int) $start->diffInDays($today, false) : 0;
                        $daysLeft = $due ? (int) $today->diffInDays($due, false) : null;
                        $timePercent = $totalDays ? max(0, min(100, (int) round($elapsedDays / $totalDays * 100))) : 0;

                        if ($project->status === 'Completed') {
                            $timeText = 'Project completed';
                        } elseif ($daysLeft !== null && $daysLeft < 0) {
                            $timeText = 'Overdue by ' . abs($daysLeft) . ' day(s)';
                        } elseif ($elapsedDays < 0) {
                            $timeText = 'Starts in ' . abs($elapsedDays) . ' day(s)';
                        } elseif ($daysLeft !== null) {
                            $timeText = $daysLeft . ' day(s) left';
                        } else {
                            $timeText = '';
                        }
                    @endphp
                    <section class="details-card" style="margin-top: 20px;">
                        <div class="card-header">
                            <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                            <h2>Time, Budget &amp; Scope</h2>
                        </div>

                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Time</span>
                                <span class="info-value">
                                    {{ $start ? $start->format('M d, Y') : 'Not set' }} to {{ $due ? $due->format('M d, Y') : 'Not set' }}
                                    @if ($totalDays) ({{ $totalDays }} days) @endif
                                </span>
                                <div class="progress-bar" role="progressbar" aria-valuenow="{{ $timePercent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Time used">
                                    <div class="progress" style="width: {{ $timePercent }}%"></div>
                                </div>
                                <span class="info-label">{{ $timePercent }}% of time used &middot; {{ $timeText }}</span>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Approved Budget</span>
                                <span class="info-value">
                                    {{ $project->approved_budget !== null ? number_format($project->approved_budget, 2) : 'Not set' }}
                                </span>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Scope</span>
                                <span class="info-value" style="font-weight: 400; line-height: 1.7;">{!! $project->scope ? nl2br(e($project->scope)) : 'No scope defined yet.' !!}</span>
                            </div>
                        </div>
                    </section>


                    {{-- Project progress --}}
                    <section class="details-card" style="margin-top: 20px;">
                        <div class="card-header">
                            <i class="fa-solid fa-chart-line"
                               aria-hidden="true"></i>
                            <h2>Project Progress</h2>
                        </div>

                        <div class="progress-info">
                            <span>Overall Progress</span>
                            <strong>72%</strong>
                        </div>

                        <div
                            class="progress-bar"
                            role="progressbar"
                            aria-valuenow="{{ $project->completion_percentage ?? 0 }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-label="Overall project progress"
                        >
                            <div class="progress"></div>
                        </div>
                    </section>

                    {{-- Project actions --}}
                    <div class="action-buttons">

                        @if (auth()->user()->hasRole('admin', 'project_manager'))
                        <a href="{{ route('projects.edit', $project) }}"
                           class="primary-btn">
                            <i class="fa-solid fa-pen-to-square"
                               aria-hidden="true"></i>
                            Edit Project
                        </a>
                        @endif

                        @if (! auth()->user()->hasRole('approver'))
                        <a href="{{ route('projects.tasks.index', $project) }}" class="secondary-btn">
                            <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                            View Tasks ({{ $project->tasks()->count() }})
                        </a>
                        @endif

                        
                        <a href="{{ route('projects.phases.index', $project) }}" class="secondary-btn">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                            Phases ({{ \App\Models\Phase::where('project_id', $project->id)->count() }})
                        </a>

                        
                        <a href="{{ route('projects.team.index', $project) }}" class="secondary-btn">
                            <i class="fa-solid fa-user-group" aria-hidden="true"></i>
                            Team ({{ $project->members()->count() + 1 }})
                        </a>


                        <a href="{{ route('projects.timeline', $project) }}"
                           class="secondary-btn">
                            <i class="fa-regular fa-calendar"
                               aria-hidden="true"></i>
                            View Timeline
                        </a>

                        @if (auth()->user()->isAdmin())
                        <a href="{{ route('projects.confirm-delete', $project) }}" class="secondary-btn">
                            <i class="fa-solid fa-trash" aria-hidden="true"></i>
                            Delete Project
                        </a>
                        @endif

                    </div>
                </div>

                {{-- Right column: Project information --}}
                <section class="details-card">
                    <div class="card-header">
                        <i class="fa-solid fa-circle-info"
                           aria-hidden="true"></i>
                        <h2>Project Information</h2>
                    </div>

                    <div class="info-list">

                        <div class="info-item">
                            <span class="info-label">Project Category</span>
                            <span class="info-value">
                                {{ $project->category }}
                            </span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value">
                                {{ $project->status }}
                            </span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Start Date</span>
                            <span class="info-value">
                                {{ $project->start_date }}
                            </span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Expected End</span>
                            <span class="info-value">
                                {{ $project->due_date }}
                            </span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Location</span>
                            <span class="info-value">
                                {{ $project->location ?: 'Not specified' }}
                            </span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Project Manager</span>
                            <span class="info-value">Jay</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Coordinates</span>
                            <span class="info-value">Latitude: {{ $project->latitude }}</span>
                            <span class="info-value">Longitude: {{ $project->longitude }}</span>
                        </div>

                    </div>
                </section>

            </div>
        </div>
    @else
        @include('components.not_logged_in')
    @endauth
@endsection


