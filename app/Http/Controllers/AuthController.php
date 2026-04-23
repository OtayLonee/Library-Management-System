<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // --- LOGIN VIEWS ---
    public function showStudentLogin() {
        return view('auth.login_student');
    }

    public function showStaffLogin() {
        return view('auth.login_staff');
    }


    public function login(Request $request)
    {
        // 1. Attempt login
        $credentials = $request->only('email', 'password');
        $expectedRole = $request->input('expected_role');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $userRole = strtolower($user->role);

            // 2. Validate Access: Staff/Admin Portal
            if ($expectedRole === 'staff') {
                if ($userRole === 'admin') {
                    return redirect()->intended('/admin/dashboard');
                }
                if ($userRole === 'staff') {
                    return redirect()->intended('/staff/requests');
                }
            }

            // 3. Validate Access: Student Portal
            if ($expectedRole === 'student' && $userRole === 'student') {
                return redirect()->intended('/dashboard');
            }

            // 4. Access Denied: Role mismatch
            Auth::logout();
            return back()->withErrors(['email' => 'Access Denied: You do not have the correct role for this portal.']);
        }

        // 5. Failed authentication
        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    // --- REGISTRATION LOGIC ---
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        // 1. Validate the input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(6)->letters()->mixedCase()->numbers(),
            ],
        ]);

        // 2. Create the user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student', // Assign the student role
        ]);

        // 3. Log the user in immediately
        Auth::login($user);

        // 4. Redirect to dashboard
        return redirect('/dashboard');
    }

    // --- LOGOUT ---
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to the root (the role selection page)
        return redirect('/');
    }
}
