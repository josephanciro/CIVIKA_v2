import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            // Keep page and shared entries grouped by resource type and feature.
            input: [
                // Shared layout and components
                'resources/css/layouts/app.css',
                'resources/css/components/sidebar.css',
                'resources/css/components/topbar.css',
                'resources/js/layouts/app.js',
                'resources/js/components/sidebar.js',

                // Pages
                'resources/css/dashboard/dashboard.css',
                'resources/css/tasks/index.css',
                'resources/js/tasks/index.js',
                'resources/css/calendar/index.css',
                'resources/js/calendar/index.js',
                'resources/css/map/map.css',
                'resources/js/map/map.js',
                'resources/css/settings/index.css',
                'resources/js/settings/index.js',
                'resources/css/users/welcome.css',
                'resources/js/users/welcome.js',

                // Projects
                'resources/css/projects/projects.css',
                'resources/css/projects/pro-create.css',
                'resources/css/projects/pro-details.css',
                'resources/css/projects/pro-timeline.css',
                'resources/css/projects/pro-edit.css',
                'resources/css/projects/delete.css',
                'resources/js/projects/projects.js',
                'resources/js/projects/pro-create.js',
                'resources/js/projects/project-location.js',
                'resources/js/projects/pro-details.js',
                'resources/js/projects/pro-timeline.js',
                'resources/js/projects/pro-edit.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
