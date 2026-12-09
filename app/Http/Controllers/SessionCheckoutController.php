<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class SessionCheckoutController extends Controller
{
    // Menampilkan produk dalam session
    public function index()
    {
        $produkSession = session('checkout_produk', []);

        $checkoutProduk = [];

        foreach ($produkSession as $item) {
            $produk = Produk::find($item['id_produk']);

            if (!$produk) {
                continue;
            }

            $checkoutProduk[] = [
                'produk' => $produk,
                'jumlah' => (int) $item['jumlah'],
            ];
        }

        return view('checkout.session', compact('checkoutProduk'));
    }

    // Menambahkan produk ke session
    public function tambah(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->stok < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        $checkout = session()->get('checkout_produk', []);

        if (isset($checkout[$id])) {
            if ($checkout[$id]['jumlah'] >= $produk->stok) {
                return back()->with('error', 'Jumlah melebihi stok.');
            }

            $checkout[$id]['jumlah']++;
        } else {
            $checkout[$id] = [
                'id_produk' => $produk->id_produk,
                'jumlah' => 1,
            ];
        }

        session()->put('checkout_produk', $checkout);

        return back()->with('success', 'Produk berhasil dipilih.');
    }

    // Mengubah jumlah produk
    public function ubahJumlah(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($id);

        $checkout = session()->get('checkout_produk', []);

        if (!isset($checkout[$id])) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        if ($request->jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok.');
        }

        $checkout[$id]['jumlah'] = (int) $request->jumlah;

        session()->put('checkout_produk', $checkout);

        return back()->with('success', 'Jumlah produk berhasil diubah.');
    }

    // Menghapus produk dari session
    public function hapus($id)
    {
        $checkout = session()->get('checkout_produk', []);

        if (!isset($checkout[$id])) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        unset($checkout[$id]);

        session()->put('checkout_produk', $checkout);

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
