<?php

namespace App\Http\Controllers;

use App\Models\Musica;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MusicaController extends Controller
{
    public function index()
    {
        return response()->json(Musica::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'artista' => 'required|string|max:255',
            'album' => 'nullable|string|max:255',
            'duracao' => 'required|integer',
            'genero' => 'nullable|string|max:100',
            'ano' => 'nullable|integer|min:1900|max:' . date('Y')
        ]);

        $musica = Musica::create($request->all());

        return response()->json($musica, 201);
    }

    public function show($id)
    {
        $musica = Musica::find($id);
        
        if (!$musica) {
            return response()->json(['message' => 'Música não encontrada'], Response::HTTP_NOT_FOUND);
        }

        return response()->json($musica);
    }

    public function update(Request $request, $id)
    {
        $musica = Musica::find($id);
        
        if (!$musica) {
            return response()->json(['message' => 'Música não encontrada'], Response::HTTP_NOT_FOUND);
        }

        $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'artista' => 'sometimes|required|string|max:255',
            'album' => 'nullable|string|max:255',
            'duracao' => 'sometimes|required|integer',
            'genero' => 'nullable|string|max:100',
            'ano' => 'nullable|integer|min:1900|max:' . date('Y')
        ]);

        $musica->update($request->all());

        return response()->json($musica);
    }

    public function destroy($id)
    {
        $musica = Musica::find($id);
        
        if (!$musica) {
            return response()->json(['message' => 'Música não encontrada'], Response::HTTP_NOT_FOUND);
        }

        $musica->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}