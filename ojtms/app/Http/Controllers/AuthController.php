<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password) && $user->status) {
            session(['user' => $user]);

            return match ($user->role) {
                'admin' => redirect('/admin/dashboard'),
                'faculty' => redirect('/faculty/dashboard'),
                'student' => redirect('/student/dashboard'),
                default => redirect('/login'),
            };
        }

        return back()->withErrors(['username' => 'Invalid credentials or inactive account.']);
    }

    public function logout(Request $request)
    {
        session()->flush();
        return redirect('/login')->with('success', 'Logged out successfully.');
    }

    public function showRecover()
    {
        return view('auth.recover');
    }

    public function recover(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        // TODO: Implement password recovery email logic
        return back()->with('success', 'Reset link sent if email exists.');
    }
}
