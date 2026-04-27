<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $teachers = User::where('role', 'admin')->get();
        return view('admin.users', compact('users','teachers'));
    }


public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
        'role' => 'required|in:admin,user',
        'grade_level' => 'nullable|string|max:50',
        'section' => 'nullable|string|max:50',
        'teacher_id' => 'nullable|exists:users,id',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'grade_level' => $request->grade_level,
        'section' => $request->section,
        'teacher_id' => $request->teacher_id,
    ]);

    return redirect()->route('users')->with('success', 'User created successfully.');
}


  public function update(Request $request, User $user)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        'password' => 'nullable|string|min:8|confirmed',
        'role' => 'required|in:admin,user',
        'grade_level' => 'nullable|in:1,2,3,4,5,6',
        'section' => 'nullable|in:A,B,C,D,E,F',
        'teacher_id' => 'nullable|exists:users,id',
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->password ? Hash::make($request->password) : $user->password,
        'role' => $request->role,
        'grade_level' => $request->grade_level,
        'section' => $request->section,
        'teacher_id' => $request->role === 'admin' ? null : $request->teacher_id,
    ]);

    return redirect()->route('users')->with('success', 'User updated successfully.');
}


    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users')->with('success', 'User deleted successfully.');
    }
}
