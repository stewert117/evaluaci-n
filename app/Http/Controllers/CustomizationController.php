<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customization;
use Illuminate\Http\Request;

/**
 * CustomizationController - CRUD para personalizaciones
 */
class CustomizationController extends Controller
{
    public function index() { return response()->json(Customization::with('business')->get()); }

    public function show(Customization $customization) { return response()->json($customization->load('business')); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'negocios_id'=>'required|exists:businesses,id',
            'nombre'=>'nullable|string',
            'eslogan'=>'nullable|string',
            'descripcion_negocio'=>'nullable|string'
        ]);
        $c = Customization::create($data);
        return response()->json($c, 201);
    }

    public function update(Request $r, Customization $customization)
    {
        $data = $r->validate(['nombre'=>'sometimes|string','eslogan'=>'nullable|string','descripcion_negocio'=>'nullable|string']);
        $customization->update($data);
        return response()->json($customization);
    }

    public function destroy(Customization $customization) { $customization->delete(); return response()->json(null,204); }
}
