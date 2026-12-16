<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function index() {
        $daftarVenue = Venue::all();
        return view('venue', compact('daftarVenue'));
    }

    public function create() {
        return view('venue-create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);

        Venue::create($data);

        return redirect()->route('venue.index')->with('success', 'Venue baru berhasil ditambahkan.');
    }

    public function edit($id) {
        $venue = Venue::findOrFail($id);

        return view('venue-edit', compact('venue'));
    }

    public function update(Request $request, $id) {

        $venue = Venue::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);

        $venue->update($data);

        return redirect()->route('venue.index')->with('success', 'Venue berhasil diubah.');
    }

    public function destroy($id) {
        
        $venue = Venue::findOrFail($id);

        if($venue->konsers()->exists()) {
            return redirect()->route('venue.index')->with('error', 'Venue masih punya konser, tidak bisa dihapus');
        }

        $venue->delete();

        return redirect()->route('venue.index')->with('success', 'Venue berhasil dihapus.');
    }
}
