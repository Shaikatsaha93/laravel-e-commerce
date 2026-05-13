<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // User list dekhano
    public function index() {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // Role update kora
    public function updateRole(Request $request, User $user) {
        $user->update([
            'role' => $request->role
        ]);

        return back()->with('success', 'User role updated successfully!');
    }
}
