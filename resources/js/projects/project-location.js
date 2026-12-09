import L from 'leaflet';

document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('map');
    const form = document.querySelector('#createProjectForm, #editProjectForm');
    if (!mapElement || !form) return;

    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const locationInput = document.getElementById('location');
    const status = document.getElementById('locationLookupStatus');
    const currentLocationButton = document.getElementById('useCurrentLocation');
    const lookupUrl = mapElement.dataset.reverseGeocodeUrl;
    const map = L.map(mapElement).setView([7.1907, 125.4553], 12);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);

    let selectedMarker = null;
    let lookupTimer = null;
    let lookupController = null;
    let selectionId = 0;
    let placeDetails = '';

    function showStatus(message, isError = false) {
        status.textContent = message;
        status.classList.toggle('is-error', isError);
    }

    function popupContent() {
        const content = document.createElement('div');
        const title = document.createElement('strong');
        title.textContent = locationInput.value.trim() || 'Selected project site';
        content.append(title);
        if (placeDetails) {
            const details = document.createElement('div');
            details.className = 'location-popup-details';
            details.textContent = placeDetails;
            content.append(details);
        }
        return content;
    }

    function getProjectLocation(address, fallback) {
        const barangay = address.barangay || address.suburb || address.neighbourhood || address.city_district || address.quarter;
        const locality = address.city || address.town || address.municipality || address.village || address.hamlet;
        const province = address.state || address.province || address.county;
        const parts = [barangay, locality, province, address.country]
            .filter(Boolean)
            .filter((part, index, all) => all.findIndex(value => value.toLowerCase() === part.toLowerCase()) === index);
        const result = parts.join(', ') || fallback || '';
        return result.length > 255 ? result.slice(0, 252).trimEnd() + '…' : result;
    }

    function updatePopup() {
        if (selectedMarker) selectedMarker.setPopupContent(popupContent());
    }

    locationInput.addEventListener('input', updatePopup);

    async function lookupPlace(lat, lng, currentSelection) {
        if (!lookupUrl) return;
        lookupController?.abort();
        lookupController = new AbortController();

        const params = new URLSearchParams({ latitude: lat.toFixed(5), longitude: lng.toFixed(5) });
        try {
            const response = await fetch(`${lookupUrl}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
                signal: lookupController.signal,
            });
            const result = await response.json();
            if (currentSelection !== selectionId) return;
            if (!response.ok) {
                throw new Error(result.message || 'Place lookup is temporarily unavailable.');
            }

            placeDetails = result.display_name || '';
            const projectLocation = getProjectLocation(result.address || {}, result.display_name);
            if (projectLocation) locationInput.value = projectLocation;
            updatePopup();
            showStatus(projectLocation
                ? `Found: ${projectLocation}`
                : 'Place found. Review the location name and adjust it if needed.');
        } catch (error) {
            if (error.name === 'AbortError' || currentSelection !== selectionId) return;
            placeDetails = '';
            updatePopup();
            showStatus(`${error.message} You can enter the city or barangay manually.`, true);
        }
    }

    function updatePoint(lat, lng, { animate = false, shouldLookup = false } = {}) {
        latitudeInput.value = lat.toFixed(6);
        longitudeInput.value = lng.toFixed(6);
        selectionId += 1;
        const currentSelection = selectionId;
        window.clearTimeout(lookupTimer);
        lookupController?.abort();
        placeDetails = '';

        if (!selectedMarker) {
            selectedMarker = L.marker([lat, lng], { draggable: true }).addTo(map);
            selectedMarker.on('dragend', event => {
                const point = event.target.getLatLng();
                updatePoint(point.lat, point.lng, { animate: true, shouldLookup: true });
            });
        } else {
            selectedMarker.setLatLng([lat, lng]);
        }

        updatePopup();
        if (animate) {
            const zoom = Math.max(14, Math.min(16, map.getZoom()));
            map.flyTo([lat, lng], zoom, { animate: true, duration: 1.2, easeLinearity: 0.22 });
        }
        selectedMarker.openPopup();

        if (shouldLookup) {
            showStatus('Finding the city and nearby place details…');
            // Keep user-triggered requests below Nominatim's one-request-per-second limit.
            lookupTimer = window.setTimeout(() => lookupPlace(lat, lng, currentSelection), 1100);
        } else {
            showStatus('Project site selected. Drag the pin to adjust it.');
        }
    }

    map.on('click', event => updatePoint(event.latlng.lat, event.latlng.lng, { animate: true, shouldLookup: true }));

    const initialLatitude = Number(latitudeInput.value);
    const initialLongitude = Number(longitudeInput.value);
    if (
        latitudeInput.value !== '' && longitudeInput.value !== '' &&
        Number.isFinite(initialLatitude) && Number.isFinite(initialLongitude) &&
        initialLatitude >= -90 && initialLatitude <= 90 &&
        initialLongitude >= -180 && initialLongitude <= 180
    ) {
        updatePoint(initialLatitude, initialLongitude);
        map.setView([initialLatitude, initialLongitude], 15);
    }

    currentLocationButton.addEventListener('click', () => {
        if (!navigator.geolocation) {
            showStatus('Your browser cannot detect your location. Click the map to place a pin.', true);
            return;
        }
        showStatus('Finding your current location…');
        navigator.geolocation.getCurrentPosition(
            position => updatePoint(position.coords.latitude, position.coords.longitude, { animate: true, shouldLookup: true }),
            () => showStatus('Could not get your location. Check browser permission or click the map instead.', true),
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
        );
    });

    form.addEventListener('submit', event => {
        if (latitudeInput.value && longitudeInput.value) return;
        event.preventDefault();
        showStatus('Choose a point on the map to set the project location.', true);
        mapElement.focus({ preventScroll: true });
        mapElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    window.addEventListener('resize', () => map.invalidateSize());
    window.setTimeout(() => map.invalidateSize(), 120);
});
