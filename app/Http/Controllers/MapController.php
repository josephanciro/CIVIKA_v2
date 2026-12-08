<?php

namespace App\Http\Controllers;

use App\Models\Project;

class MapController extends Controller
{
    public function index()
    {
        $projects = Project::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        return view('map.index', [
            'projects' => $projects
        ]);
    }
}