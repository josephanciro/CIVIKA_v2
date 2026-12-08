
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('editProjectForm');

    if (!form) return;

    const startDate = form.querySelector('#startDate');
    const dueDate = form.querySelector('#dueDate');

    function validateDates() {
        if (!startDate || !dueDate) return true;

        dueDate.setCustomValidity('');

        if (
            startDate.value &&
            dueDate.value &&
            dueDate.value < startDate.value
        ) {
            dueDate.setCustomValidity(
                'The due date cannot be earlier than the start date.'
            );

            return false;
        }

        return true;
    }

    startDate?.addEventListener('change', validateDates);
    dueDate?.addEventListener('change', validateDates);

    // Allow valid forms to submit to Laravel.
    form.addEventListener('submit', (event) => {
        if (!validateDates()) {
            event.preventDefault();
            dueDate.reportValidity();
        }
    });
});
