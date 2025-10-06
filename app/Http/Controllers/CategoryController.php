<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * CategoryController - CRUD con búsqueda (scope)
 */
class CategoryController extends Controller
{
    // index: trae con relación status y permite q de búsqueda (?q=)
    public function index(Request $r)
    {
        $q = Category::with('status')->search($r->q);
        return response()->json($q->get());
    }

    public function show(Category $category) { return response()->json($category->load('status')); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombre' => 'required|string|max:100',
            'abreviat' => 'nullable|string|max:10',
            'descripcion' => 'nullable|string',
            'grupo' => 'nullable|string|max:40',
            'estados_id' => 'nullable|exists:statuses,id'
        ]);
        $c = Category::create($data);
        return response()->json($c, 201);
    }

    public function update(Request $r, Category $category)
    {
        $data = $r->validate(['nombre' => 'sometimes|required|string|max:100', 'descripcion' => 'nullable|string']);
        $category->update($data);
        return response()->json($category);
    }

    public function destroy(Category $category) { $category->delete(); return response()->json(null,204); }
}
