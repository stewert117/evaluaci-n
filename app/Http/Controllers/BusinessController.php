<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;

/**
 * BusinessController - CRUD con paginación y búsqueda
 */
class BusinessController extends Controller
{
    public function index(Request $r)
    {
        // with para evitar N+1, scope search, paginación
        $q = Business::with(['status','plan'])->search($r->q);
        return response()->json($q->paginate($r->get('per_page', 15)));
    }

    public function show(Business $business)
    {
        // carga relaciones útiles al mostrar
        return response()->json($business->load(['status','plan','customization']));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nit'=>'nullable|string|max:20',
            'nombre'=>'required|string|max:150',
            'direccion'=>'nullable|string',
            'telefono'=>'nullable|string',
            'estados_id'=>'nullable|exists:statuses,id',
            'planes_id'=>'nullable|exists:plans,id'
        ]);
        $b = Business::create($data);
        return response()->json($b, 201);
    }

    public function update(Request $r, Business $business)
    {
        $data = $r->validate(['nombre'=>'sometimes|required|string|max:150','direccion'=>'nullable|string']);
        $business->update($data);
        return response()->json($business);
    }

    public function destroy(Business $business) { $business->delete(); return response()->json(null,204); }
}
