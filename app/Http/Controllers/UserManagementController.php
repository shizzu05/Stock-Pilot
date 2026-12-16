<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')->orderBy('name')->paginate(20);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:director,officer,member,adviser',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
            'is_active'=> true,
        ]);

        AuditLog::record('user.created', $user, [], $user->toArray());

        return redirect()->route('users.index')
                         ->with('success', "Account for {$user->name} created.");
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role'  => 'required|in:director,officer,member,adviser',
        ]);

        $old = $user->toArray();
        $user->update($data);
        AuditLog::record('user.updated', $user, $old, $user->fresh()->toArray());

        return redirect()->route('users.index')->with('success', 'User updated.');
    }

    public function toggleActive(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot deactivate your own account.');
        $old = ['is_active' => $user->is_active];
        $user->update(['is_active' => ! $user->is_active]);
        AuditLog::record('user.toggle_active', $user, $old, ['is_active' => $user->is_active]);

        $msg = $user->is_active ? 'Account activated.' : 'Account deactivated.';
        return back()->with('success', $msg);
    }
}
