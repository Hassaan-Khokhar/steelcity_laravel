<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user_role = session('admin_role', 'Moderator');
        $user_name = session('admin_name', 'Admin');

        return view('admin.dashboard', compact('user_role', 'user_name'));
    }
}
