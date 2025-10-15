<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return response()->json([
            "success" => true,
            "message" => "Get All Resources",
            "data" => $authors
        ], 200);
    }

    public function store(Request $request)
    {
        $author = Author::create([
            'name' => $request->name,
            'photo' => $request->photo,
            'bio' => $request->bio,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author added successfully!',
            'data' => $author
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $author = Author::findOrFail($id);

        $author->update([
            'name' => $request->name,
            'photo' => $request->photo,
            'bio' => $request->bio,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author updated successfully!',
            'data' => $author
        ], 200);
    }

    public function destroy($id)
    {
        $author = Author::findOrFail($id);
        $author->delete();

        return response()->json([
            'success' => true,
            'message' => 'Author deleted successfully!'
        ], 200);
    }
}
