<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $projects = $user->visibleProjects()->withCount('tasks')->latest()->get();
        $tasks = $user->tasks()->with('project')->latest()->take(5)->get();

        return view('dashboard.index', compact('projects', 'tasks'));
    }
}
