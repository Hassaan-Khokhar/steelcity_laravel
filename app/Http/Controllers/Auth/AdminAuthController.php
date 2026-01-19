<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        // If already logged in, redirect to dashboard
        if (session('admin_loggedin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return back()->with('error', 'No account found with that email.');
        }

        if (!Hash::check($request->password, $admin->password_hash)) {
            return back()->with('error', 'Invalid password.');
        }

        // Set session variables (matching original PHP)
        session([
            'admin_loggedin' => true,
            'admin_id' => $admin->admin_id,
            'admin_name' => $admin->full_name,
            'admin_role' => $admin->role,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        session()->forget(['admin_loggedin', 'admin_id', 'admin_name', 'admin_role']);
        return redirect()->route('admin.login');
    }
}
