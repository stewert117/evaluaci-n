<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index(){ return response()->json(Status::all()); }
    public function show(Status $status){ return response()->json($status); }
    public function store(Request $r){
        $data = $r->validate(['nombre'=>'required|string|max:60','descripcion'=>'nullable|string','grupo'=>'nullable|string|max:30']);
        $s = Status::create($data); return response()->json($s,201);
    }
    public function update(Request $r, Status $status){
        $data = $r->validate(['nombre'=>'sometimes|required|string|max:60','descripcion'=>'nullable|string']);
        $status->update($data); return response()->json($status);
    }
    public function destroy(Status $status){ $status->delete(); return response()->json(null,204); }
}
