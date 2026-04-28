<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    // READ ALL
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Genre::all()
        ]);
    }

    // CREATE
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3'
        ]);

        $genre = Genre::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Genre berhasil ditambahkan',
            'data' => $genre
        ], 201);
    }

    // SHOW (BY ID)
    public function show($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status' => 'error',
                'message' => 'Genre tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $genre
        ]);
    }

    // UPDATE
  public function update(Request $request, $id)
{
    $genre = Genre::find($id);

    if (!$genre) {
        return response()->json([
            'status' => 'error',
            'message' => 'Genre tidak ditemukan'
        ], 404);
    }

    $validated = $request->validate([
        'name' => 'required|min:3'
    ]);

    $genre->name = $validated['name'];
    $genre->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Genre berhasil diupdate',
        'data' => $genre
    ]);
}

    // DELETE
    public function destroy($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status' => 'error',
                'message' => 'Genre tidak ditemukan'
            ], 404);
        }

        $genre->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Genre berhasil dihapus'
        ]);
    }
}