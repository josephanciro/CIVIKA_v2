<section class="form-section project-photo-section">
    <div class="form-section-heading">
        <div class="section-icon"><i class="fa-regular fa-image" aria-hidden="true"></i></div>
        <div><h2>Project Photo <span class="optional-label">Optional</span></h2><p>Add a site or project image. You can skip this and add one later.</p></div>
    </div>
    <div class="project-image-upload">
        <label class="project-image-dropzone" id="projectImageDropzone" for="project_image">
            <input type="file" id="project_image" name="project_image" accept="image/jpeg,image/png,image/webp">
            <span class="image-upload-icon"><i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i></span>
            <span class="image-upload-copy"><strong>Drop a photo here or browse</strong><small>JPG, PNG, or WebP · up to 5 MB</small></span>
        </label>
        <p class="image-upload-status" id="projectImageStatus" role="status" aria-live="polite"></p>
        <div class="project-image-preview" id="projectImagePreview" hidden>
            <img id="projectImagePreviewImage" alt="Preview of the selected project photo">
            <div><strong>Your photo is ready</strong><button type="button" id="removeProjectImage">Remove photo</button></div>
        </div>
        @if (isset($projectImage) && $projectImage)
            <div class="project-image-current" id="currentProjectImage">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($projectImage->path) }}" alt="Current photo for {{ isset($project) ? $project->name : 'project' }}">
                <div><strong>Current project photo</strong><small>Choose a new image above to add another photo.</small></div>
            </div>
        @else
            <div class="project-image-current" id="currentProjectImage" hidden></div>
        @endif
    </div>
    @error('project_image')<p class="field-error">{{ $message }}</p>@enderror
</section>
