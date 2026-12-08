<!-- SHARED MOBILE HAMBURGER -->
<button class="hamburger" id="hamburger" type="button" aria-label="Open sidebar" aria-expanded="false" aria-controls="sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>

<button class="sidebar-overlay" id="sidebarOverlay" type="button" aria-label="Close sidebar" tabindex="-1"></button>
<aside class="sidebar" id="sidebar">

    <div class="sidebar-header">
        <a href="{{ route('dashboard.index') }}" class="sidebar-logo"><span class="sidebar-label"><span class="highlight">Civika</span></span></a>
        <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Collapse sidebar" aria-expanded="true" title="Collapse sidebar"><i class="fa-solid fa-angles-left" aria-hidden="true"></i></button>
    </div>

    <div class="menu-title">
        WORKSPACE
    </div>
    <nav class="menu" aria-label="Workspace navigation">
        <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.*') ? 'active' : '' }}"><i class="menu-icon fa-solid fa-gauge-high"></i><span class="sidebar-label">Dashboard</span></a>

        <a href="{{ route('projects.index') }}" 
        class="{{ request()->routeIs(
            'projects.index',
            'projects.edit',
            'projects.create',
            'projects.delete',
            'projects.show',
            'projects.timeline'
            ) ? 'active' : '' }}">
        <i class="menu-icon fa-solid fa-folder-open"></i><span class="sidebar-label">Projects</span></a>

        @if (! auth()->user()?->hasRole('approver'))
        <a href="{{ route('tasks.allTasks') }}" class="{{ request()->routeIs(
            'tasks.*',
            'projects.tasks.*'
            ) ? 'active' : '' }}">
        <i class="menu-icon fa-solid fa-list-check"></i><span class="sidebar-label">Tasks</span></a>
        @endif

        <a href="{{ route('calendar.index') }}" class="{{ request()->routeIs('calendar.*') ? 'active' : '' }}"><i class="menu-icon fa-solid fa-calendar-days"></i><span class="sidebar-label">Calendar</span></a>

        <a href="{{ route('teams.index') }}" class="{{ request()->routeIs('teams.*') ? 'active' : '' }}"><i class="menu-icon fa-solid fa-people-group"></i><span class="sidebar-label">Teams</span></a>

        <a href="{{ route('map.index') }}" class="{{ request()->routeIs('map.*') ? 'active' : '' }}"><i class="menu-icon fa-solid fa-map-location-dot"></i><span class="sidebar-label">Project Map</span></a>

        <a href="{{ route('files.index') }}" class="{{ request()->routeIs('files.*') ? 'active' : '' }}"><i class="menu-icon fa-solid fa-folder"></i><span class="sidebar-label">Files</span></a>
        
        @if (! auth()->user()?->hasRole('user'))
        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="menu-icon fa-solid fa-chart-column"></i><span class="sidebar-label">Reports</span></a>
        @endif

        <div class="menu-title" style="margin-top: 15px;">ACCOUNT</div>
        
        <nav class="menu" aria-label="Account navigation">
            <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}"><i class="menu-icon fa-solid fa-gear"></i><span class="sidebar-label">Settings</span></a>
            <form action="{{ route('logOutForm') }}" method="POST">@csrf<button type="submit" class="sidebar-logout"><i class="menu-icon fa-solid fa-right-from-bracket"></i><span class="sidebar-label">Log out</span></button></form>
        </nav>
    </nav>

</aside>