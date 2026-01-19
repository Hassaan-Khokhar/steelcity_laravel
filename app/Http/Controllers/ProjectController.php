<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        // Pagination with 6 results per page (matching original PHP)
        $projects = Project::orderBy('created_at', 'desc')
            ->paginate(6);

        return view('projects.index', compact('projects'));
    }

    public function show($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return redirect()->route('projects')
                ->with('error', 'Project not found!');
        }

        return view('projects.show', compact('project'));
    }
}
