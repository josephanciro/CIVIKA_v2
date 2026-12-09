<?php

use App\Http\Controllers\ProjectTeamController;
use App\Http\Controllers\PhaseController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'index'])->name('loginPage');
Route::resource('dashboard', DashboardController::class);
Route::post('/signInForm', [UserController::class, 'signIn'])->name('signInForm');
Route::post('/signUpForm', [UserController::class, 'signUp'])->name('signUpForm');
Route::post('/logOut', [UserController::class, 'logOut'])->name('logOutForm');

Route::middleware('auth')->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::patch('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/map', [MapController::class, 'index'])->name('map.index');
    Route::get('/projects/location/reverse-geocode', [MapController::class, 'reverseGeocode'])->name('projects.location.reverse-geocode');

    Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
        Route::patch('/teams/{user}/role', [TeamController::class, 'updateRole'])->middleware('role:admin')->name('teams.role');    

            Route::post('/teams', [TeamController::class, 'store'])->middleware('role:admin')->name('teams.store');


    // Reports: admin, project manager and approver only
    Route::middleware('role:admin,project_manager,approver')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    });


    Route::get('/files', [FileController::class, 'index'])->name('files.index');
    Route::get('/files/projects/{project}/report.pdf', [FileController::class, 'projectPdf'])->name('files.projects.pdf');
    Route::post('/files', [FileController::class, 'store'])->name('files.store');
    Route::get('/files/{file}/preview', [FileController::class, 'preview'])->name('files.preview');
    Route::get('/files/{file}/download', [FileController::class, 'download'])->name('files.download');
    Route::delete('/files/{file}', [FileController::class, 'destroy'])->name('files.destroy');

   

        // Projects: only admin and project manager can create and edit
    Route::middleware('role:admin,project_manager')->group(function () {
        Route::resource('projects', ProjectController::class)->scoped()->only(['create', 'store', 'edit', 'update']);
    });

    // Projects: only admin can delete
    Route::middleware('role:admin')->group(function () {
        Route::get('/projects/{project}/delete', [ProjectController::class, 'confirmDelete'])->name('projects.confirm-delete');
        Route::resource('projects', ProjectController::class)->scoped()->only(['destroy']);
    });

    // Projects: every logged-in role can view
    Route::resource('projects', ProjectController::class)->scoped()->only(['index', 'show']);
    Route::get('/projects.timeline/{project}', [ProjectController::class, 'timeline'])->name('projects.timeline');
    

        // Project team: only admin and project manager can add and remove people
    Route::middleware('role:admin,project_manager')->group(function () {
        Route::post('/projects/{project}/team', [ProjectTeamController::class, 'store'])->name('projects.team.store');
        Route::delete('/projects/{project}/team/{user}', [ProjectTeamController::class, 'destroy'])->name('projects.team.destroy');
    });

    // Project team: everyone with access to the project can view it
    Route::get('/projects/{project}/team', [ProjectTeamController::class, 'index'])->name('projects.team.index');




        // Phases: only admin and project manager can add, edit and delete
    Route::middleware('role:admin,project_manager')->group(function () {
        Route::post('/projects/{project}/phases', [PhaseController::class, 'store'])->name('projects.phases.store');
        Route::put('/projects/{project}/phases/{phase}', [PhaseController::class, 'update'])->name('projects.phases.update');
        Route::delete('/projects/{project}/phases/{phase}', [PhaseController::class, 'destroy'])->name('projects.phases.destroy');
    });

    // Phases: everyone with access to the project can view
    Route::get('/projects/{project}/phases', [PhaseController::class, 'index'])->name('projects.phases.index');


    // Tasks: only admin and project manager can create or delete
    Route::middleware('role:admin,project_manager')->group(function () {
        Route::get('/tasks/create', [TaskController::class, 'createAll'])->name('tasks.create');
        Route::post('/tasks', [TaskController::class, 'storeAll'])->name('tasks.store');
        Route::delete('/tasks/{task}', [TaskController::class, 'destroyAll'])->name('tasks.destroy');
        Route::resource('projects.tasks', TaskController::class)->scoped()->only(['create', 'store', 'destroy']);
    });

    // Tasks: admin, project manager and user can view and edit (approver is blocked)
    Route::middleware('role:admin,project_manager,user')->group(function () {
        Route::get('/tasks.allTasks', [TaskController::class, 'allTasks'])->name('tasks.allTasks');
        Route::resource('projects.tasks', TaskController::class)->scoped()->only(['index', 'show', 'edit', 'update']);
    });

     
});
