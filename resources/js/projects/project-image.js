document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('project_image');
    const dropzone = document.getElementById('projectImageDropzone');
    const preview = document.getElementById('projectImagePreview');
    const previewImage = document.getElementById('projectImagePreviewImage');
    const currentImage = document.getElementById('currentProjectImage');
    const status = document.getElementById('projectImageStatus');
    const removeButton = document.getElementById('removeProjectImage');

    if (!input || !dropzone || !preview || !previewImage) return;

    let previewUrl = null;
    const maxSize = 5 * 1024 * 1024;

    function clearPreview() {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = null;
        previewImage.removeAttribute('src');
        preview.hidden = true;
        currentImage.hidden = false;
    }

    function selectFile(file) {
        status.textContent = '';
        if (!file) return;

        if (!file.type.startsWith('image/') || file.size > maxSize) {
            input.value = '';
            status.textContent = file.size > maxSize
                ? 'That image is over 5 MB. Choose a smaller one.'
                : 'Choose a JPG, PNG, or WebP image.';
            return;
        }

        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = URL.createObjectURL(file);
        previewImage.src = previewUrl;
        currentImage.hidden = true;
        preview.hidden = false;
        preview.classList.remove('is-animating');
        void preview.offsetWidth;
        preview.classList.add('is-animating');
    }

    input.addEventListener('change', () => selectFile(input.files[0]));
    removeButton?.addEventListener('click', () => {
        input.value = '';
        clearPreview();
        status.textContent = 'Photo removed from this form.';
    });

    ['dragenter', 'dragover'].forEach(type => dropzone.addEventListener(type, event => {
        event.preventDefault();
        dropzone.classList.add('is-dragging');
    }));
    ['dragleave', 'drop'].forEach(type => dropzone.addEventListener(type, event => {
        event.preventDefault();
        dropzone.classList.remove('is-dragging');
    }));
    dropzone.addEventListener('drop', event => {
        const file = event.dataTransfer.files[0];
        if (!file) return;
        const transfer = new DataTransfer();
        transfer.items.add(file);
        input.files = transfer.files;
        selectFile(file);
    });

    window.addEventListener('beforeunload', () => {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
    });
});
