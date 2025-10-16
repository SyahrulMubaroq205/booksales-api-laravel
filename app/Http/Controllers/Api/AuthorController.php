<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{
    /**
     * Tampilkan semua author
     */
    public function index()
    {
        $authors = Author::orderBy('id', 'asc')->get();

        return response()->json($authors, 200);
    }

    /**
     * Simpan author baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'name' => 'required|string|max:100',
            'biography' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('authors', 'public');
            $validated['photo'] = $path;
        }

        $author = Author::create($validated);
        $author->refresh();

        return response()->json($author, 201);
    }

    /**
     * Tampilkan detail author
     */
    public function show(Author $author)
    {
        return response()->json($author, 200);
    }

    /**
     * Update author
     */
    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'name' => 'required|string|max:100',
            'biography' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            if ($author->photo && Storage::disk('public')->exists($author->photo)) {
                Storage::disk('public')->delete($author->photo);
            }

            $path = $request->file('photo')->store('authors', 'public');
            $validated['photo'] = $path;
        }

        $author->update($validated);
        $author->refresh();

        return response()->json($author, 200);
    }

    /**
     * Hapus author
     */
    public function destroy(Author $author)
    {
        if ($author->photo && Storage::disk('public')->exists($author->photo)) {
            Storage::disk('public')->delete($author->photo);
        }

        $author->delete();

        return response()->json([
            'message' => 'Author deleted successfully'
        ], 200);
    }
}
