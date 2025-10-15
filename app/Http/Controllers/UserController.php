<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Display all users
    public function index()
    {
         // Get only users with user_type = 'user'
    $users = User::where('usertype', 'user')->get();
    return view('users.index', compact('users'));
    }

    // Show form to edit a user
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    // Update user details
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'service_no' => 'required|string|max:255|unique:users,service_no,' . $id,
        ]);

        $user->update([
            'name' => $request->name,
            'service_no' => $request->service_no,
            'username' => $request->service_no,
            'service_number' => $request->service_no,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    // Delete a user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function show($id)
{
    // If you don't want to show user details separately, just redirect to the list
    return redirect()->route('users.index');
}

 // Store a newly created user
 public function store(Request $request)
    {
        // Validate data
        $request->validate([
            'name' => 'required|string|max:255',
            'service_no' => 'required|string|max:255|unique:users,service_no',
            'password' => 'required|min:6',
        ]);

        // Create a new user
        User::create([
            'name' => $request->name,
            'service_no' => $request->service_no,
            'username' => $request->service_no,
            'service_number' => $request->service_no,
            'password' => Hash::make($request->password),
            'usertype' => 'user', // Set default user type
        ]);

        return redirect()->back()->with('success', 'User added successfully!');
    }

}
