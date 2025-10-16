<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    /**
     * Tampilkan semua genre
     */
    public function index()
    {
        $genres = Genre::orderBy('id', 'asc')->get();
        return response()->json($genres, 200);
    }

    /**
     * Simpan genre baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:genres,name',
            'description' => 'nullable|string',
        ]);

        $genre = Genre::create($validated);
        return response()->json($genre, 201);
    }

    /**
     * Tampilkan detail genre
     */
    public function show(Genre $genre)
    {
        return response()->json($genre, 200);
    }

    /**
     * Update genre
     */
    public function update(Request $request, Genre $genre)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:genres,name,' . $genre->id,
            'description' => 'nullable|string',
        ]);

        $genre->update($validated);

        return response()->json($genre, 200);
    }

    /**
     * Hapus genre
     */
    public function destroy(Genre $genre)
    {
        $genre->delete();

        return response()->json([
            'message' => 'Genre deleted successfully'
        ], 200);
    }
}
