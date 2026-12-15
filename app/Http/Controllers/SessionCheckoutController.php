<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SessionCheckoutController extends Controller
{
    public function index()
    {
        $produkSession = session('checkout_produk', []);
        $checkoutProduk = [];

        foreach ($produkSession as $key => $item) {
            $idProduk = $item['id'] ?? $item['id_produk'] ?? $key;

            $produk = Product::find($idProduk);

            if (!$produk) {
                continue;
            }

            $checkoutProduk[] = [
                'produk' => $produk,
                'jumlah' => (int) ($item['jumlah'] ?? 1),
                'warna' => $item['warna'] ?? null,
                'ukuran' => $item['ukuran'] ?? null,
            ];
        }

        return view('checkout.session', compact('checkoutProduk'));
    }

    public function tambah(Request $request, $id)
    {
        $produk = Product::findOrFail($id);

        if ($produk->stock < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        $jumlah = (int) $request->input('qty', 1);

        if ($jumlah < 1 || $jumlah > $produk->stock) {
            return back()->with('error', 'Jumlah melebihi stok.');
        }

        $checkout = session()->get('checkout_produk', []);

        $checkout[$id] = [
            'id' => $produk->id,
            'jumlah' => $jumlah,
            'warna' => $request->input('color'),
            'ukuran' => $request->input('size'),
        ];

        session()->put('checkout_produk', $checkout);

        return redirect()->route('checkout.session')
            ->with('success', 'Produk berhasil dipilih.');
    }

    public function ubahJumlah(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Product::findOrFail($id);
        $checkout = session()->get('checkout_produk', []);

        if (!isset($checkout[$id])) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        if ($request->jumlah > $produk->stock) {
            return back()->with('error', 'Jumlah melebihi stok.');
        }

        $checkout[$id]['id'] = $produk->id;
        $checkout[$id]['jumlah'] = (int) $request->jumlah;

        session()->put('checkout_produk', $checkout);

        return back()->with('success', 'Jumlah berhasil diubah.');
    }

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