<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

/**
 * RoleController - CRUD para roles
 */
class RoleController extends Controller
{
    public function index() { return response()->json(Role::all()); }

    public function show(Role $role) { return response()->json($role); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombre' => 'required|string|max:40',
            'descripcion' => 'nullable|string',
            'estados_id' => 'nullable|exists:statuses,id'
        ]);
        $role = Role::create($data);
        return response()->json($role, 201);
    }

    public function update(Request $r, Role $role)
    {
        $data = $r->validate([
            'nombre' => 'sometimes|required|string|max:40',
            'descripcion' => 'nullable|string'
        ]);
        $role->update($data);
        return response()->json($role);
    }

    public function destroy(Role $role) { $role->delete(); return response()->json(null,204); }
}
