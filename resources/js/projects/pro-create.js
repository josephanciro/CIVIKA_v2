/* Project form behavior; shared navigation is handled in components/sidebar.js. */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('createProjectForm');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const button = document.getElementById('createProjectBtn');
    const feedback = document.getElementById('createProjectFeedback');

    if (!form || !startDate || !endDate || !button || !feedback) return;

    const showFeedback = (message, type = 'error') => {
        feedback.textContent = message;
        feedback.className = 'form-feedback ' + type;
        feedback.hidden = false;
    };

    startDate.addEventListener('change', () => {
        endDate.min = startDate.value;

        if (endDate.value && endDate.value < startDate.value) {
            endDate.value = '';
            showFeedback('The due date was cleared because it cannot be earlier than the start date.', 'error');
        }
    });

    endDate.addEventListener('change', () => {
        if (startDate.value && endDate.value < startDate.value) {
            endDate.value = '';
            showFeedback('The expected due date cannot be earlier than the start date.', 'error');
            endDate.focus();
        } else {
            feedback.hidden = true;
        }
    });

    form.addEventListener('submit', (event) => {
        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            showFeedback('Please complete the required fields and check the dates.', 'error');
            return;
        }

        if (startDate.value && endDate.value && endDate.value < startDate.value) {
            event.preventDefault();
            showFeedback('The expected due date cannot be earlier than the start date.', 'error');
            endDate.focus();
            return;
        }

        button.disabled = true;
        button.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Creating Project...';
        showFeedback('Submitting your project. Please wait...', 'pending');
    });
});
