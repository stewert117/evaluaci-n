<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * UserController - CRUD usuarios con hashing de clave
 */
class UserController extends Controller
{
    public function index(Request $r)
    {
        // with para relaciones, scopes, paginación
        $q = User::with(['role','status'])->search($r->q)->byRole($r->role_id);
        return response()->json($q->paginate($r->get('per_page', 15)));
    }

    public function show(User $user)
    {
        return response()->json($user->load(['role','status','business']));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombres'=>'required|string',
            'apellidos'=>'nullable|string',
            'email'=>'required|email|unique:users,email',
            'clave'=>'nullable|string|min:6',
            'roles_id'=>'nullable|exists:roles,id',
            'estados_id'=>'nullable|exists:statuses,id',
            'negocios_id'=>'nullable|exists:businesses,id'
        ]);

        // si envían clave, la hasheamos
        if (! empty($data['clave'])) $data['clave'] = Hash::make($data['clave']);

        $user = User::create($data);
        return response()->json($user, 201);
    }

    public function update(Request $r, User $user)
    {
        $data = $r->validate([
            'nombres'=>'sometimes|required|string',
            'apellidos'=>'nullable|string',
            'email'=>"sometimes|required|email|unique:users,email,{$user->id}",
            'clave'=>'nullable|string|min:6'
        ]);

        if (! empty($data['clave'])) $data['clave'] = Hash::make($data['clave']);

        $user->update($data);
        return response()->json($user);
    }

    public function destroy(User $user) { $user->delete(); return response()->json(null,204); }
}
