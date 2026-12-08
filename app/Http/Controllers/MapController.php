<?php

namespace App\Http\Controllers;

class MapController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->visibleProjects()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        return view('map.index', [
            'projects' => $projects
        ]);
    }
}