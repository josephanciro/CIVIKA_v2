@php
    $locationLatitude = old('latitude', isset($project) ? $project->latitude : '');
    $locationLongitude = old('longitude', isset($project) ? $project->longitude : '');
    $locationName = old('location', isset($project) ? $project->location : '');
@endphp
<section class="form-section project-location-section">
    <div class="form-section-heading">
        <div class="section-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></div>
        <div><h2>Project Location</h2><p>Choose the site on the map to see nearby place details and fill in its city or barangay.</p></div>
    </div>
    <div class="form-group full-width">
        <label for="location">Location <span class="required">*</span></label>
        <input class="form-control" type="text" id="location" name="location" value="{{ $locationName }}" placeholder="City, barangay, or project address" required maxlength="255" autocomplete="street-address">
        <small class="field-hint" id="locationLookupStatus" role="status" aria-live="polite">Click the map to choose a project site.</small>
    </div>
    <input type="hidden" id="latitude" name="latitude" value="{{ $locationLatitude }}">
    <input type="hidden" id="longitude" name="longitude" value="{{ $locationLongitude }}">
    <div class="location-picker-toolbar">
        <span class="location-picker-tip"><i class="fa-solid fa-hand-pointer" aria-hidden="true"></i> Click to drop a pin, drag to fine-tune</span>
        <button type="button" id="useCurrentLocation" class="location-picker-button"><i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Use my location</button>
    </div>
    <div id="map" tabindex="0" aria-label="Choose the project location by clicking the map or moving the marker" data-reverse-geocode-url="{{ route('projects.location.reverse-geocode') }}"></div>
    <p class="map-footnote"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Pin coordinates are saved with the project. Place details are provided by OpenStreetMap contributors (Nominatim).</p>
</section>
