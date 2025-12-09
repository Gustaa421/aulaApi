<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::with('musicas')->get();
        return response()->json($playlists);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string'
        ]);

        $playlist = Playlist::create($request->all());

        return response()->json($playlist, Response::HTTP_CREATED);
    }

    public function show($id)
    {
        $playlist = Playlist::with('musicas')->find($id);
        
        if (!$playlist) {
            return response()->json(['message' => 'Playlist não encontrada'], Response::HTTP_NOT_FOUND);
        }

        return response()->json($playlist);
    }

    public function update(Request $request, $id)
    {
        $playlist = Playlist::find($id);
        
        if (!$playlist) {
            return response()->json(['message' => 'Playlist não encontrada'], Response::HTTP_NOT_FOUND);
        }

        $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'descricao' => 'nullable|string'
        ]);

        $playlist->update($request->all());

        return response()->json($playlist);
    }

    public function destroy($id)
    {
        $playlist = Playlist::find($id);
        
        if (!$playlist) {
            return response()->json(['message' => 'Playlist não encontrada'], Response::HTTP_NOT_FOUND);
        }

        $playlist->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function addMusica(Request $request, $playlistId)
    {
        $request->validate([
            'musica_id' => 'required|exists:musicas,id',
            'ordem' => 'nullable|integer'
        ]);

        $playlist = Playlist::find($playlistId);
        
        if (!$playlist) {
            return response()->json(['message' => 'Playlist não encontrada'], Response::HTTP_NOT_FOUND);
        }

        $playlist->musicas()->attach($request->musica_id, ['ordem' => $request->ordem ?? 0]);

        return response()->json(['message' => 'Música adicionada à playlist']);
    }

    public function removeMusica($playlistId, $musicaId)
    {
        $playlist = Playlist::find($playlistId);
        
        if (!$playlist) {
            return response()->json(['message' => 'Playlist não encontrada'], Response::HTTP_NOT_FOUND);
        }

        $playlist->musicas()->detach($musicaId);

        return response()->json(['message' => 'Música removida da playlist']);
    }
}