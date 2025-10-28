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

        return response()->json([
            'success' => true,
            'data' => $authors
        ], 200);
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

        return response()->json([
            'success' => true,
            'message' => 'Author created successfully',
            'data' => $author
        ], 201);
    }

    /**
     * Tampilkan detail author
     */
    public function show($id)
    {

        $author = Author::with('books')->find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        if ($author->photo) {
            $author->photo = Storage::url($author->photo);
        }

        return response()->json([
            'success' => true,
            'message' => 'Author retrieved successfully',
            'data' => $author
        ], 200);
    }

    /**
     * Update author
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'name' => 'required|string|max:100',
            'biography' => 'nullable|string',
        ]);

        $author = Author::find($id);

        if ($request->hasFile('photo')) {
            if ($author->photo && Storage::disk('public')->exists($author->photo)) {
                Storage::disk('public')->delete($author->photo);
            }

            $path = $request->file('photo')->store('authors', 'public');
            $validated['photo'] = $path;
        }

        $author->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Author updated successfully',
            'data' => $author
        ], 200);
    }

    /**
     * Hapus author
     */
    public function destroy($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        if ($author->photo && Storage::disk('public')->exists($author->photo)) {
            Storage::disk('public')->delete($author->photo);
        }

        $author->delete();

        return response()->json([
            'message' => 'Author deleted successfully'
        ], 200);
    }
}
