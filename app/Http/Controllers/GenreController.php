<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    public function index(Request $request)
    {
        $genre = Genre::all();
        return response()->json([
            "success" => true,
            "message" => "Get All Resources",
            "data" => $genre
        ], 200);
    }

    public function store(Request $request)
    {
        // Optional: validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $genre = Genre::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Genre added successfully!',
            'data' => $genre
        ], 201);
    }

    // PUT update existing genre
    public function update(Request $request, $id)
    {
        $genre = Genre::findOrFail($id);

        $genre->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Genre updated successfully!',
            'data' => $genre
        ], 200);
    }

    // DELETE a genre
    public function destroy($id)
    {
        $genre = Genre::findOrFail($id);
        $genre->delete();

        return response()->json([
            'success' => true,
            'message' => 'Genre deleted successfully!'
        ], 200);
    }
}
