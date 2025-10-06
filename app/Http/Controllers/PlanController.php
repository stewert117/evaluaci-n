<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

/**
 * PlanController - CRUD para Plan
 */
class PlanController extends Controller
{
    public function index() { return response()->json(Plan::all()); }

    public function show(Plan $plan) { return response()->json($plan); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombre' => 'required|string|max:100',
            'caracteristicas' => 'nullable|json',
            'descuentos' => 'nullable|integer',
            'estados_id' => 'nullable|exists:statuses,id'
        ]);
        $plan = Plan::create($data);
        return response()->json($plan, 201);
    }

    public function update(Request $r, Plan $plan)
    {
        $data = $r->validate([
            'nombre' => 'sometimes|required|string|max:100',
            'caracteristicas' => 'nullable|json',
            'descuentos' => 'nullable|integer'
        ]);
        $plan->update($data);
        return response()->json($plan);
    }

    public function destroy(Plan $plan) { $plan->delete(); return response()->json(null,204); }
}
