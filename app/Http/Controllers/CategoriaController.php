<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        return response()->json(Categoria::all(), 200);
    }

    public function store(Request $request)
    {
        if (!$request->user()->tokenCan('crear')) {
            return response()->json([
             'mensaje' => 'No autorizado'
             ],403);
        }

        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:categorias'
        ]);

        $categoria = Categoria::create($data);

        return response()->json($categoria, 201);
    }

    public function show(Categoria $categoria)
    {
        return response()->json($categoria, 200);
    }

    public function update(Request $request, Categoria $categoria)
    {
        if (!$request->user()->tokenCan('editar')) {
            return response()->json([
                'mensaje' => 'No autorizado'
            ],403);
        }    

        $categoria->update($request->all());

        return response()->json($categoria, 200);
    }

    public function destroy(Categoria $categoria)
    {
        if (!$request->user()->tokenCan('eliminar')) {
            return response()->json([
                'mensaje' => 'No autorizado'
            ],403);
        }

        $categoria->delete();

        return response()->json([
            'mensaje' => 'Categoria eliminada'
        ], 200);
    }
}