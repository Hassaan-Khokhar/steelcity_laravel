<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        // Pagination with 9 results per page (matching original PHP)
        $team = TeamMember::orderBy('member_id', 'asc')
            ->paginate(9);

        return view('team.index', compact('team'));
    }

    public function show($id)
    {
        $member = TeamMember::find($id);

        if (!$member) {
            return redirect()->route('team')
                ->with('error', 'Team member not found!');
        }

        return view('team.show', compact('member'));
    }

    public function leadership()
    {
        // For about page - get first 4 members
        $leaders = TeamMember::orderBy('member_id', 'asc')
            ->limit(4)
            ->get();

        return view('about', compact('leaders'));
    }
}
