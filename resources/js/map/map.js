import L from 'leaflet';

// Wait until the HTML document has loaded before accessing its elements.
document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('map');

    // Stop if the page does not contain the map element.
    if (!mapElement) return;
    // Read the projects passed from Laravel through the HTML data attribute.
    const container = document.getElementById('project-container');

    // Stop if the project container is missing.
    if (!container) return;

    // Convert the JSON string into a JavaScript array of project objects.
    const projects = JSON.parse(container.dataset.projects || '[]');
    // Start over Davao City so the map also works when no projects have coordinates yet.
    const map = L.map(mapElement).setView([7.1907, 125.4553], 12);
    const emptyState = document.getElementById('mapEmptyState');
    const emptyTitle = document.getElementById('mapEmptyTitle');
    const emptyMessage = document.getElementById('mapEmptyMessage');
    const emptyLink = document.getElementById('mapEmptyLink');

    // Load the map tiles from OpenStreetMap.
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    const get = id => document.getElementById(id);  // Helper function for finding HTML elements by their IDs.
    const filter = () => get('mapFilter')?.value || 'All'; // Get the currently selected project type from the filter dropdown.

    // Create the popup content shown when a project marker is clicked.
    function popupContent(project) {
        const wrapper = document.createElement('div');

        const title = document.createElement('strong');
        title.textContent = project.name || 'Unnamed project';

        const type = document.createElement('div');
        type.textContent = 'Type: ' + (project.category || 'Unknown');

        const description = document.createElement('div');
        description.textContent =
            project.description || 'No description provided.';

        wrapper.append(title, type, description);

        return wrapper;
    }

    // Create markers for all existing projects loaded from Laravel.
    // This is the main fix: previously, existing projects did not have
    // a Leaflet marker assigned to their project.marker property.
    projects.forEach(project => {
        const latitude = Number(project.latitude);
        const longitude = Number(project.longitude);

        // Skip projects that do not have valid geographic coordinates.
        if (
            project.latitude == null ||
            project.longitude == null ||
            !Number.isFinite(latitude) ||
            !Number.isFinite(longitude) ||
            latitude < -90 ||
            latitude > 90 ||
            longitude < -180 ||
            longitude > 180
        ) {
            console.warn('Skipping project with invalid coordinates:', project);
            return;
        }

        // Save the marker on the project so filtering can show or hide it.
        project.marker = L.marker([latitude, longitude])
            .bindPopup(popupContent(project));
    });

    // Render the project list, update counts, and apply the selected filter.
    function renderProjects() {
        const selectedFilter = filter();

        // Only show projects matching the selected type, or all projects.
        const visible = projects.filter(project =>
            selectedFilter === 'All' || project.category === selectedFilter
        );

        const list = get('projectList');

        // Build the project list only if its HTML element exists.
        if (list) {
            list.replaceChildren();

            // Show a message if the filter returns no projects.
            if (visible.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'map-empty';
                empty.textContent = projects.length
                    ? 'No projects match this filter.'
                    : 'No projects added yet.';

                list.append(empty);
            }

            // Create a clickable list item for each visible project.
            visible.forEach(project => {
                const item = document.createElement('button');

                item.type = 'button';
                item.className = 'map-project-item';
                item.style.width = '100%';
                item.style.textAlign = 'left';

                const name = document.createElement('strong');
                name.textContent = project.name || 'Unnamed project';

                const type = document.createElement('span');
                type.textContent = project.category || 'Unknown';

                item.append(name, type);

                // Clicking a project in the list moves the map to its marker.
                item.addEventListener('click', () => {
                    if (!project.marker) return;

                    map.setView(project.marker.getLatLng(), 16);
                    project.marker.openPopup();
                });

                list.append(item);
            });
        }

        // Update the counters, if those elements exist in the HTML.
        if (get('projectListCount')) {
            get('projectListCount').textContent = visible.length;
        }

        if (get('totalProjects')) {
            get('totalProjects').textContent = projects.length;
        }

        if (get('roadProjects')) {
            get('roadProjects').textContent =
                projects.filter(project => project.category === 'Road').length;
        }

        if (get('otherProjects')) {
            get('otherProjects').textContent =
                projects.filter(project => project.category !== 'Road').length;
        }

        // Add or remove each valid marker according to the selected filter.
        projects.forEach(project => {
            // Projects with invalid coordinates were skipped above.
            if (!project.marker) return;

            const shouldShow =
                selectedFilter === 'All' || project.category === selectedFilter;

            if (shouldShow && !map.hasLayer(project.marker)) {
                project.marker.addTo(map);
            } else if (!shouldShow && map.hasLayer(project.marker)) {
                map.removeLayer(project.marker);
            }
        });
    }

    // Re-render the project list and markers when the filter changes.
    const mapFilter = get('mapFilter');

    if (mapFilter) {
        mapFilter.addEventListener('change', renderProjects);
    }

    // Display all valid project markers and populate the project list on startup.
    renderProjects();

    const markers = projects.map(project => project.marker).filter(Boolean);

    if (emptyState && markers.length === 0) {
        emptyState.hidden = false;

        if (projects.length === 0) {
            emptyTitle.textContent = 'No projects yet';
            emptyMessage.textContent = 'Add a project to see its location on the map.';
            emptyLink.textContent = 'View projects';
        } else {
            emptyTitle.textContent = 'No project locations yet';
            emptyMessage.textContent = 'Add coordinates to a project to show it on the map.';
            emptyLink.textContent = 'View projects';
        }
    }

    // Frame all saved project locations when markers are available.
    if (markers.length > 0) {
        map.fitBounds(L.featureGroup(markers).getBounds().pad(0.15));
    }

    // Recalculate the map dimensions when the browser window is resized.
    window.addEventListener('resize', () => {
        map.invalidateSize();
    });
});
