<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class AdminTeamController extends Controller
{
    public function index()
    {
        $team = TeamMember::orderBy('member_id', 'desc')->paginate(12);
        return view('admin.team.index', compact('team'));
    }

    public function create()
    {
        return view('admin.team.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'profile_image' => 'nullable|image|max:10240',
        ]);

        $imageData = null;
        if ($request->hasFile('profile_image')) {
            $imageData = file_get_contents($request->file('profile_image')->getRealPath());
        }

        TeamMember::create([
            'full_name' => $request->full_name,
            'designation' => $request->designation,
            'biography' => $request->biography,
            'profile_image' => $imageData,
            'email' => $request->email,
            'phone' => $request->phone,
            'experience_years' => $request->experience_years,
            'skill_project_management' => $request->skill_project_management ?? 0,
            'skill_structural_engineering' => $request->skill_structural_engineering ?? 0,
            'skill_green_building' => $request->skill_green_building ?? 0,
            'skill_budget_analysis' => $request->skill_budget_analysis ?? 0,
            'education_degree' => $request->education_degree,
            'education_institution' => $request->education_institution,
            'social_linkedin' => $request->social_linkedin,
            'social_twitter' => $request->social_twitter,
        ]);

        return redirect()->route('admin.team.index')
            ->with('success', 'Team Member Added Successfully!');
    }

    public function edit($id)
    {
        $member = TeamMember::findOrFail($id);
        return view('admin.team.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $member = TeamMember::findOrFail($id);

        $data = [
            'full_name' => $request->full_name,
            'designation' => $request->designation,
            'biography' => $request->biography,
            'email' => $request->email,
            'phone' => $request->phone,
            'experience_years' => $request->experience_years,
            'skill_project_management' => $request->skill_project_management ?? 0,
            'skill_structural_engineering' => $request->skill_structural_engineering ?? 0,
            'skill_green_building' => $request->skill_green_building ?? 0,
            'skill_budget_analysis' => $request->skill_budget_analysis ?? 0,
            'education_degree' => $request->education_degree,
            'education_institution' => $request->education_institution,
            'social_linkedin' => $request->social_linkedin,
            'social_twitter' => $request->social_twitter,
        ];

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = file_get_contents($request->file('profile_image')->getRealPath());
        }

        $member->update($data);

        return redirect()->route('admin.team.index')
            ->with('success', 'Team Member Updated Successfully!');
    }

    public function destroy($id)
    {
        TeamMember::destroy($id);
        return redirect()->route('admin.team.index')
            ->with('success', 'Team member deleted successfully!');
    }
}
