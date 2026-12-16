<?php

namespace App\Http\Controllers;

use App\Models\Konser;
use App\Models\Promotor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Models\Genre;
use App\Models\Venue;

class KonserController extends Controller
{
    public function index(Request $request): View
    {
        $daftarKonser = Konser::with(['promotor', 'venue', 'genre'])
            ->when(
                $request->query('kota'),
                fn ($query, $kota) => $query->where('kota', $kota)
            )
            ->when(
                $request->query('genre_id'),
                fn ($query, $genre_id) => $query->where('genre_id', $genre_id)
            )
            ->when(
                $request->query('venue_id'),
                fn ($query, $venue_id) => $query->where('venue_id', $venue_id)
            )
            ->when(
                $request->query('search'),
                fn ($query, $search) => $query->where('nama', 'like', "%{$search}%")
            )
            ->orderBy('tanggal')
            ->paginate(10)
            ->withQueryString();

        $daftarKota = Konser::select('kota')
            ->distinct()
            ->orderBy('kota')
            ->pluck('kota');

        $daftarGenre = Genre::orderBy('nama')->get();

        $daftarVenue = Venue::orderBy('nama')->get();

        return view('konser', compact(
            'daftarKonser',
            'daftarKota',
            'daftarGenre',
            'daftarVenue'
        ));
    }

    public function show($id): View
    {
        $konser = Konser::with(['promotor', 'venue', 'genre'])
            ->findOrFail($id);

        return view('konser-detail', compact('konser'));
    }

    public function create(): View
    {
        $daftarPromotor = Promotor::orderBy('nama')->get();
        $daftarVenue = Venue::orderBy('nama')->get();
        $daftarGenre = Genre::orderBy('nama')->get();

        return view('konser-create', compact(
            'daftarPromotor',
            'daftarVenue',
            'daftarGenre'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'promotor_id' => ['required', 'exists:promotors,id'],
            'venue_id' => ['required', 'exists:venues,id'],
            'genre_id' => ['required', 'exists:genres,id'],
            'nama' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'sisa' => ['required', 'integer', 'min:0'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'poster' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ], [
            'poster.required' => 'Foto Poster konser wajib diunggah.',
            'poster.image' => 'Berkas poster harus berupa gambar.',
            'poster.mimes' => 'Format poster harus berupa PNG, JPG, atau JPEG.',
            'poster.max' => 'Ukuran berkas poster maksimal 2 MB.',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('foto_poster', 'public');
        }

        Konser::create($data);

        return redirect()->route('konser.index')->with('success', 'Konser berhasil ditambahkan.');
    }

    public function edit($id): View
    {
        $konser = Konser::findOrFail($id);

        $daftarPromotor = Promotor::orderBy('nama')->get();
        $daftarVenue = Venue::orderBy('nama')->get();
        $daftarGenre = Genre::orderBy('nama')->get();

        return view('konser-edit', compact(
            'konser',
            'daftarPromotor',
            'daftarVenue',
            'daftarGenre'
        ));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $konser = Konser::findOrFail($id);
        $data = $request->validate([
            'promotor_id' => ['required', 'exists:promotors,id'],
            'venue_id' => ['required', 'exists:venues,id'],
            'genre_id' => ['required', 'exists:genres,id'],
            'nama' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'sisa' => ['required', 'integer', 'min:0'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'poster' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ], [
            'poster.image' => 'Berkas poster harus berupa gambar.',
            'poster.mimes' => 'Format poster harus berupa PNG, JPG, atau JPEG.',
            'poster.max' => 'Ukuran berkas poster maksimal 2 MB.',
        ]);

        if ($request->hasFile('poster')) {
            if ($konser->poster && Storage::disk('public')->exists($konser->poster)) {
                Storage::disk('public')->delete($konser->poster);
            }

            $data['poster'] = $request->file('poster')->store('foto_poster', 'public');
        }

        $konser->update($data);

        return redirect()->route('konser.index')->with('success', 'Konser berhasil diubah.');
    }

    public function destroy($id): RedirectResponse
    {
        $konser = Konser::findOrFail($id);

        if ($konser->poster && Storage::disk('public')->exists($konser->poster)) {
            Storage::disk('public')->delete($konser->poster);
        }

        $konser->delete();

        return redirect()->route('konser.index')->with('success', 'Konser berhasil dihapus.');
    }
}