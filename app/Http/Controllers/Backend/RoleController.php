<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
   public function index()
{
    $roles = Role::with('permissions')->get();
    return view('backend.roles.index', compact('roles'));
}

public function create()
{
    $permissions = Permission::all();
    return view('backend.roles.create', compact('permissions'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:roles,name',
        'permissions' => 'array'
    ]);

    $role = Role::create(['name' => $request->name]);
    $role->syncPermissions($request->permissions);

    return redirect()->route('admin.roles.index')->with('success', 'تم إنشاء الدور بنجاح');
}
}
