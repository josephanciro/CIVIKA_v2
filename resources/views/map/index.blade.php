@extends('layouts.app')

@section('title', 'Project Map | Project Manager')
@section('main-class', 'map-main')

@push('styles')
    @vite(['resources/css/map/map.css'])
@endpush

@section('content')
<main class="map-page">
    <header class="map-page-heading">
        <div><p class="map-eyebrow">WORKSPACE</p><h1>Project Map</h1><p>Register infrastructure projects and explore their locations.</p></div>
    </header>

        <section class="map-display-panel" id="project-container" data-projects="{{ json_encode($projects) }}">
            <div class="map-display-heading"><div><h2>Map</h2><p class="map-subtitle">Explore project locations.</p></div>
                <label class="map-filter-label" for="mapFilter">Filter projects<select id="mapFilter"><option value="All">All Projects</option><option value="Road">Roads</option><option value="Bridge">Bridges</option><option value="Building">Buildings</option><option value="Drainage">Drainage</option><option value="Water System">Water Systems</option><option value="Other">Other</option></select></label>
            </div>
            <div class="map-summary-grid">
                <article class="map-summary-card"><p>Total Projects</p><strong id="totalProjects">0</strong></article>
                <article class="map-summary-card"><p>Road Projects</p><strong id="roadProjects">0</strong></article>
                <article class="map-summary-card"><p>Other Projects</p><strong id="otherProjects">0</strong></article>
            </div>
            <div id="map" aria-label="Interactive map of project locations"></div>
            <p class="map-footnote"><i class="fa-solid fa-circle-info"></i> Projects added here are kept in this browser session only and are not saved to the database.</p>
        </section>
</main>
@endsection

@push('scripts')
    @vite(['resources/js/map/map.js'])
@endpush
