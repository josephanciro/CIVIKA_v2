document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.settings-page');

    if (!page) {
        return;
    }

    const navItems = [...page.querySelectorAll('[data-settings-target]')];
    const panels = [...page.querySelectorAll('[data-settings-panel]')];

    // Keep the selected navigation item and visible panel in sync.
    function showPanel(name) {
        navItems.forEach((item) => {
            const isActive = item.dataset.settingsTarget === name;

            item.classList.toggle('is-active', isActive);
            item.setAttribute('aria-current', isActive ? 'page' : 'false');
        });

        panels.forEach((panel) => {
            const isActive = panel.dataset.settingsPanel === name;

            panel.hidden = !isActive;
            panel.classList.toggle('is-active', isActive);
        });
    }

    // Apply display-only preferences to the settings page.
    function applyPreference(input) {
        if (input.dataset.localPreference === 'compact') {
            page.classList.toggle('is-compact', input.checked);
        }

        if (input.dataset.localPreference === 'motion') {
            page.classList.toggle('is-reduced-motion', input.checked);
        }
    }

    // Register navigation and preference controls.
    navItems.forEach((item) => {
        item.addEventListener('click', () => showPanel(item.dataset.settingsTarget));
    });

    page.querySelectorAll('[data-local-preference]').forEach((input) => {
        input.addEventListener('change', () => applyPreference(input));
    });

    // Restore the requested panel from the URL, then prioritize validation errors.
    const hashTarget = window.location.hash.replace('#settings-', '');

    if (panels.some((panel) => panel.dataset.settingsPanel === hashTarget)) {
        showPanel(hashTarget);
    }

    const error = page.querySelector('.settings-alert-error');

    if (error) {
        const hasPasswordError = /password|current password/i.test(error.textContent || '');

        showPanel(hasPasswordError ? 'security' : 'profile');
    }
});
