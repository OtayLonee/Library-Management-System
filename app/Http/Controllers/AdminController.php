<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Display the Admin Dashboard
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->get();

        return view('admin.dashboard', compact('users'));
    }

    // Display the form to create new staff
    public function showCreateStaffForm()
    {
        return view('admin.create_staff');
    }

    // Handle the creation of a staff user
    public function storeStaff(Request $request)
    {
        // 1. Validate inputs
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        // 2. Create the user with 'staff' role
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
        ]);

        // 3. Redirect with success message
        return redirect()->route('admin.dashboard')->with('success', 'Staff account created successfully!');
    }

    public function showUser($id)
    {
        $user = User::findOrFail($id); // This will 404 if the user doesn't exist
        return view('admin.user_details', compact('user'));
    }
}
