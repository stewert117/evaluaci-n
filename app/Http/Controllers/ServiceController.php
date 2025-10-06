<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

/**
 * ServiceController - CRUD servicios con filtros
 */
class ServiceController extends Controller
{
    public function index(Request $r)
    {
        $q = Service::with(['business','category'])
            ->search($r->q)
            ->when($r->business_id, fn($q) => $q->byBusiness($r->business_id))
            ->when($r->active, fn($q) => $q->active());

        return response()->json($q->paginate($r->get('per_page', 15)));
    }

    public function show(Service $service) { return response()->json($service->load(['business','category'])); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombre'=>'required|string|max:150',
            'descripcion'=>'nullable|string',
            'precio'=>'nullable|numeric',
            'negocios_id'=>'nullable|exists:businesses,id',
            'tipos_id'=>'nullable|exists:categories,id',
            'estados_id'=>'nullable|exists:statuses,id',
            'tiempo_estimado'=>'nullable|integer'
        ]);
        $s = Service::create($data);
        return response()->json($s, 201);
    }

    public function update(Request $r, Service $service)
    {
        $data = $r->validate(['nombre'=>'sometimes|required|string|max:150','descripcion'=>'nullable|string','precio'=>'nullable|numeric']);
        $service->update($data);
        return response()->json($service);
    }

    public function destroy(Service $service) { $service->delete(); return response()->json(null,204); }
}
