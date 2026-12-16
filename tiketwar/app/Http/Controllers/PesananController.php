<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Konser;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Http\Resources\PesananResource;

class PesananController extends Controller
{
    public function index(): View
    {
        $daftarPesanan = Pesanan::with('konser')->latest()->get(); 
        return view('pesanan', compact('daftarPesanan')); 
    } 

    public function create(Konser $konser): View
    {
        return view('pesanan-create', compact('konser'));
    }

    public function store(Request $request, Konser $konser): RedirectResponse // BARU
    { // BARU
        $data = $request->validate([ // BARU
            'nama_pemesan' => ['required', 'string', 'max:100'], // BARU
            'email' => ['required', 'email', 'max:100'], // BARU
            'jumlah' => ['required', 'integer', 'min:1'], // BARU
        ]); // BARU
        
          
        $pesanan = DB::transaction(function () use ($konser, $data) {

            // Baca ulang konser sambil mengunci barisnya.
            $terkunci = Konser::lockForUpdate()->findOrFail($konser->id);

            if ($data['jumlah'] > $terkunci->sisa) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Sisa tiket hanya ' . $terkunci->sisa . '.',
                ]);
            }

            // Harga dan total selalu dihitung server.
           
            $pesanan = Pesanan::create([
                'konser_id' => $terkunci->id,
                'nama_pemesan' => $data['nama_pemesan'],
                'email' => $data['email'],
                'jumlah' => $data['jumlah'],
                'harga_satuan' => $terkunci->harga,
                'total' => $terkunci->harga * $data['jumlah'],
                'status' => Pesanan::MENUNGGU_BAYAR,
            ]);

            $terkunci->decrement('sisa', $data['jumlah']);

            
            return $pesanan;
        });

        // FITUR G 4: Redirect dan mengirim kode pesanan.
        return redirect()->route('pesanan.create', [
            'konser' => $konser->id,
        ])
            ->with('kode_pesanan', $pesanan->kode_pesanan);
    }

    // public function bayar(Pesanan $pesanan): RedirectResponse
    // { 
    //     $berhasil = DB::transaction(function () use ($pesanan) { 
    //         $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);
            
    //         if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
    //             return false;
    //         }

    //         $terkunci->update(['status' => Pesanan::LUNAS]);
    //         return true;
    //     });
        
    //     if (! $berhasil) {
    //         return redirect()->route('pesanan.index')->with('error', 'Hanya pesanan menunggu bayar yang bisa dibayar.');
    //     }
        
    //     return redirect()->route('pesanan.index')->with('success', 'Pesanan ditandai lunas.');
    // }
 
    public function bayar(Pesanan $pesanan)
    {
        return DB::transaction(function () use ($pesanan) {
            $terkunci = Pesanan::lockForUpdate()
                ->findOrFail($pesanan->id);

            if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return response()->json([
                    'message' => 'Hanya pesanan menunggu bayar yang bisa dibayar.'
                ], 409);
            }

            $terkunci->update([
                'status' => Pesanan::LUNAS
            ]);

            return new PesananResource($terkunci);
        });
    }

    // public function batal(Pesanan $pesanan): RedirectResponse
    // {
    //     $berhasil = DB::transaction(function () use ($pesanan) {
    //     $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);
        
    //     if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
    //         return false;
    //     }
        
    //     // Stok dikembalikan dan status diubah dalam satu transaksi.
    //     Konser::lockForUpdate()->findOrFail($terkunci->konser_id)->increment('sisa', $terkunci->jumlah);
        
    //     $terkunci->update(['status' => Pesanan::BATAL]);
    //         return true;
    //     });
        
    //     if (! $berhasil) {
    //         return redirect()->route('pesanan.index')->with('error', 'Hanya pesanan menunggu bayar yang bisa dibatalkan.');
    //     }
        
    //     return redirect()->route('pesanan.index')->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    // }

    public function batal(Pesanan $pesanan)
    {
        return DB::transaction(function () use ($pesanan) {
            $terkunci = Pesanan::lockForUpdate()
                ->findOrFail($pesanan->id);

            if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return response()->json([
                    'message' => 'Hanya pesanan menunggu bayar yang bisa dibatalkan.'
                ], 409);
            }

            Konser::lockForUpdate()
                ->findOrFail($terkunci->konser_id)
                ->increment('sisa', $terkunci->jumlah);

            $terkunci->update([
                'status' => Pesanan::BATAL
            ]);

            return new PesananResource($terkunci);
        });
    }
    
}
