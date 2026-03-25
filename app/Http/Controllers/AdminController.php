<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function assignRoleToUser()
    {
        $users = \App\Models\User::all();
        $roles = \App\Models\Role::all();
        return view('AssignRole', compact('users', 'roles'));
    }

    public function assignRole(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = \App\Models\User::find($request->user_id);
        $role = \App\Models\Role::find($request->role_id);

        $user->role_id = $role->id;
        $user->save();

        return redirect()->back()->with('success', 'Role and permissions assigned successfully!');
    }
    public function assignPermissionToUser()
    {
        $users = \App\Models\User::all();
        $permissions = \App\Models\Permission::all();
        return view('AssignPermission', compact('users', 'permissions'));
    }
    
    public function assignPermission(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permission_id' => 'required|exists:permissions,id',
        ]);

        $user = \App\Models\User::find($request->user_id);

        // Attach permission via role
        // Option 1: Directly attach to user's role (pivot table role_permission)
        $role = $user->role;
        if ($role) {
            $role->permissions()->syncWithoutDetaching([$request->permission_id]);
        }

        return redirect()->back()->with('success', 'Permission assigned successfully!');
    }
}
