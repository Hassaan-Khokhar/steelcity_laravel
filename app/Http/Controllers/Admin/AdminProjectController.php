<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('project_id', 'desc')->paginate(12);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_title' => 'required|string|max:255',
            'project_subtitle' => 'required|string|max:255',
            'overview' => 'required|string',
            'main_image' => 'required|image|max:10240',
        ]);

        $mainImage = file_get_contents($request->file('main_image')->getRealPath());

        $gallery = ['', '', ''];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $i => $file) {
                if ($i < 3) {
                    $gallery[$i] = file_get_contents($file->getRealPath());
                }
            }
        }

        Project::create([
            'title' => $request->project_title,
            'subtitle_category' => $request->project_subtitle,
            'overview' => $request->overview,
            'challenges_solutions' => $request->challenges,
            'main_image' => $mainImage,
            'gallery_image_1' => $gallery[0] ?: null,
            'gallery_image_2' => $gallery[1] ?: null,
            'gallery_image_3' => $gallery[2] ?: null,
            'client_name' => $request->client_name,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'completion_date' => $request->completion_date,
            'project_value' => $request->project_value,
            'lead_architect' => $request->architect,
        ]);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project Published Successfully!');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $data = [
            'title' => $request->project_title,
            'subtitle_category' => $request->project_subtitle,
            'overview' => $request->overview,
            'challenges_solutions' => $request->challenges,
            'client_name' => $request->client_name,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'completion_date' => $request->completion_date,
            'project_value' => $request->project_value,
            'lead_architect' => $request->architect,
        ];

        if ($request->hasFile('main_image')) {
            $data['main_image'] = file_get_contents($request->file('main_image')->getRealPath());
        }

        if ($request->hasFile('gallery_images')) {
            $gallery = $request->file('gallery_images');
            if (isset($gallery[0])) $data['gallery_image_1'] = file_get_contents($gallery[0]->getRealPath());
            if (isset($gallery[1])) $data['gallery_image_2'] = file_get_contents($gallery[1]->getRealPath());
            if (isset($gallery[2])) $data['gallery_image_3'] = file_get_contents($gallery[2]->getRealPath());
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project Updated Successfully!');
    }

    public function destroy($id)
    {
        Project::destroy($id);
        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully!');
    }
}
