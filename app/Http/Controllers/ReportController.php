<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index', [
            'projects' => Project::withCount('tasks')->latest()->get(),
            'totalTasks' => Task::count(),
            'completedTasks' => Task::where('status', 'Completed')->count(),
            'activeProjects' => Project::where('status', 'In Progress')->count(),
            'teamCount' => User::count(),
        ]);
    }

    public function export(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Project', 'Category', 'Status', 'Start Date', 'Due Date', 'Completion %', 'Tasks']);
            Project::withCount('tasks')->orderBy('name')->chunk(200, function ($projects) use ($out) {
                foreach ($projects as $project) {
                    fputcsv($out, [$project->name, $project->category, $project->status, $project->start_date, $project->due_date, $project->completion_percentage, $project->tasks_count]);
                }
            });
            fclose($out);
        }, 'project-report.csv', ['Content-Type' => 'text/csv']);
    }
}
