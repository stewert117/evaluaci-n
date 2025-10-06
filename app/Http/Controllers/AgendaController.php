<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;

/**
 * AgendaController - CRUD para agendas
 */
class AgendaController extends Controller
{
    public function index(Request $r)
    {
        $q = Agenda::with('business','user')
            ->when($r->business_id, fn($q) => $q->byBusiness($r->business_id))
            ->when($r->active, fn($q) => $q->active());
        return response()->json($q->paginate($r->get('per_page', 15)));
    }

    public function show(Agenda $agenda) { return response()->json($agenda->load(['business','user'])); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombre'=>'required|string|max:100',
            'horarios'=>'nullable|json',
            'activo'=>'nullable|boolean',
            'negocios_id'=>'nullable|exists:businesses,id',
            'usuarios_id'=>'nullable|exists:users,id'
        ]);
        $agenda = Agenda::create($data);
        return response()->json($agenda, 201);
    }

    public function update(Request $r, Agenda $agenda)
    {
        $data = $r->validate(['nombre'=>'sometimes|required|string|max:100','horarios'=>'nullable|json']);
        $agenda->update($data);
        return response()->json($agenda);
    }

    public function destroy(Agenda $agenda) { $agenda->delete(); return response()->json(null,204); }
}
