<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Project;
use App\Models\TeamMember;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch exactly as the original PHP: 3 of each, ordered properly
        $services = Service::orderBy('service_id', 'desc')->limit(3)->get();
        $projects = Project::orderBy('created_at', 'desc')->limit(3)->get();
        $team = TeamMember::limit(3)->get();

        return view('home', compact('services', 'projects', 'team'));
    }
}
