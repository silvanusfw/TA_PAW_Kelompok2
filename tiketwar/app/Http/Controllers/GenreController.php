<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index() {
        $daftarGenre = Genre::withCount('konsers')->orderBy('nama')->get();

        return view('genre', compact('daftarGenre'));
    }

    public function create() {
        return view('genre-create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255']
        ]);

        Genre::create($data);

        return redirect()->route('genre.index')->with('success', 'Genre berhasil ditambahkan.');
    }

    public function edit($id) {
        $genre = Genre::findOrFail($id);

        return view('genre-edit', compact('genre'));
    }

    public function update(Request $request, $id) {
        $genre = Genre::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255']
        ]);

        $genre->update($data);

        return redirect()->route('genre.index')->with('success', 'Genre berhasil diubah.');
    }

    public function destroy($id)
    {
        $genre = Genre::findOrFail($id);

        if($genre->konsers()->exists()) {
            return redirect()->route('genre.index')->with('error', 'Genre tidak dapat dihapus karena masih digunakan oleh konser.');
        }

        $genre->delete();

        return redirect()->route('genre.index')->with('success', 'Genre berhasil dihapus.');
    }
}
