<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    /**
     * Menambahkan produk ke keranjang belanja pelanggan (KF-05).
     */
    public function store(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()
                ->route('login')
                ->with('status', 'Silakan masuk terlebih dahulu untuk menambahkan produk ke keranjang belanja Anda.');
        }

        $validated = $request->validate([
            'id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
        ], [
            'id_produk.required' => 'Produk tidak ditemukan.',
            'id_produk.exists' => 'Produk tidak tersedia di katalog.',
            'jumlah.min' => 'Jumlah minimal pembelian adalah 1 unit.',
        ]);

        $produk = Produk::findOrFail($validated['id_produk']);
        $jumlahTambah = (int) ($validated['jumlah'] ?? 1);

        if ($produk->stok <= 0) {
            return back()->with('error', "Maaf, stok produk \"{$produk->nama_produk}\" saat ini sedang habis.");
        }

        $existing = Keranjang::where('id_pengguna', Auth::id())
            ->where('id_produk', $produk->id_produk)
            ->first();

        $jumlahTotal = ($existing?->jumlah ?? 0) + $jumlahTambah;

        if ($jumlahTotal > $produk->stok) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$produk->stok} pcs) untuk produk \"{$produk->nama_produk}\".");
        }

        if ($existing) {
            $existing->update([
                'jumlah' => $jumlahTotal,
                'diubah_pada' => now(),
            ]);
        } else {
            Keranjang::create([
                'id_pengguna' => Auth::id(),
                'id_produk' => $produk->id_produk,
                'jumlah' => $jumlahTambah,
                'dibuat_pada' => now(),
                'diubah_pada' => now(),
            ]);
        }

        return back();
    }
}
