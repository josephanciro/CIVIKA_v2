@extends('layouts.app')

@section('title', 'Project Manager - Project Timeline')

@push('styles')
    @vite(['resources/css/projects/pro-timeline.css'])
@endpush

@section('content')
        @auth

        <!-- TIMELINE PAGE -->
        <div class="timeline-page">
            <div class="timeline-header">
                <a href="{{ route('projects.show', $project) }}" class="back-link">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Project
                </a>

                <h1>Project Timeline</h1>

                <p>
                    Riverside Bridge project schedule and progress.
                </p>
            </div>

            <!-- TIMELINE -->
            <div class="timeline-card">
                <div class="timeline">

                    <!-- STEP 1 -->
                    <div class="timeline-item completed">
                        <div class="timeline-dot"></div>

                        <div class="timeline-date">
                            September 01, 2026
                        </div>

                        <h2>Project Started</h2>

                        <p>
                            The Riverside Bridge project officially started.
                            Initial planning and preparation activities were completed.
                        </p>

                        <span class="timeline-status completed-status">
                            COMPLETED
                        </span>
                    </div>

                    <!-- STEP 2 -->
                    <div class="timeline-item completed">
                        <div class="timeline-dot"></div>

                        <div class="timeline-date">
                            September 05, 2026
                        </div>

                        <h2>Site Preparation</h2>

                        <p>
                            The project area was prepared and the required
                            materials and equipment were organized.
                        </p>

                        <span class="timeline-status completed-status">
                            COMPLETED
                        </span>
                    </div>

                    <!-- STEP 3 -->
                    <div class="timeline-item current">
                        <div class="timeline-dot"></div>

                        <div class="timeline-date">
                            September 15, 2026
                        </div>

                        <h2>Bridge Construction</h2>

                        <p>
                            Main construction activities are currently being
                            performed. Structural work is in progress.
                        </p>

                        <span class="timeline-status current-status">
                            IN PROGRESS
                        </span>
                    </div>

                    <!-- STEP 4 -->
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>

                        <div class="timeline-date">
                            October 10, 2026
                        </div>

                        <h2>Safety Inspection</h2>

                        <p>
                            The completed construction sections will be checked
                            for safety and quality.
                        </p>

                        <span class="timeline-status upcoming-status">
                            UPCOMING
                        </span>
                    </div>

                    <!-- STEP 5 -->
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>

                        <div class="timeline-date">
                            October 24, 2026
                        </div>

                        <h2>Project Completion</h2>

                        <p>
                            Final inspection and project completion are scheduled
                            for this date.
                        </p>

                        <span class="timeline-status upcoming-status">
                            UPCOMING
                        </span>
                    </div>

                </div>
            </div>
        </div>
        @else
        @include('components.not_logged_in')
        @endauth

@endsection
