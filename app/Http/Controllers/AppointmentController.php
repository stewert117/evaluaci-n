<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

/**
 * AppointmentController - CRUD para citas
 */
class AppointmentController extends Controller
{
    public function index(Request $r)
    {
        $q = Appointment::with(['user','service','business','status'])
            ->when($r->user_id, fn($q) => $q->byUser($r->user_id))
            ->when($r->business_id, fn($q) => $q->byBusiness($r->business_id));
        return response()->json($q->paginate($r->get('per_page', 15)));
    }

    public function show(Appointment $appointment)
    {
        return response()->json($appointment->load(['user','service','business','status']));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'usuarios_id'=>'nullable|exists:users,id',
            'negocios_id'=>'nullable|exists:businesses,id',
            'servicios_id'=>'nullable|exists:services,id',
            'fecha'=>'required|date',
            'nota'=>'nullable|string',
            'estados_id'=>'nullable|exists:statuses,id',
            'agendas_id'=>'nullable|exists:agendas,id'
        ]);
        $a = Appointment::create($data);
        return response()->json($a, 201);
    }

    public function update(Request $r, Appointment $appointment)
    {
        $data = $r->validate(['fecha'=>'sometimes|required|date','nota'=>'nullable|string','estados_id'=>'nullable|exists:statuses,id']);
        $appointment->update($data);
        return response()->json($appointment);
    }

    public function destroy(Appointment $appointment) { $appointment->delete(); return response()->json(null,204); }
}
