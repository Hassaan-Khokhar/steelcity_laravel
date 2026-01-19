<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.user-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->route('register')
                ->with('error', 'Email not registered. Please create an account.');
        }

        if (!Hash::check($request->password, $user->password_hash)) {
            return back()->with('error', 'Invalid Password');
        }

        // Set session variables (matching original PHP)
        session([
            'user_loggedin' => true,
            'user_id' => $user->user_id,
            'user_name' => $user->full_name,
            'user_email' => $user->email,
        ]);

        return redirect()->route('contact');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6',
        ]);

        // Check duplicate email
        if (User::where('email', $request->email)->exists()) {
            return back()->with('error', 'Email already registered! Please login.');
        }

        User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
        ]);

        return redirect()->route('user.login')
            ->with('success', 'Registration Successful! Please Login.');
    }

    public function logout()
    {
        session()->forget(['user_loggedin', 'user_id', 'user_name', 'user_email']);
        return redirect()->route('home');
    }
}
