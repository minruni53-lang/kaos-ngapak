<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $produkSession = session('checkout_produk', []);

        if (empty($produkSession)) {
            return redirect()->route('checkout.session')
                ->with('error', 'Belum ada produk yang dipilih.');
        }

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

        if (empty($checkoutProduk)) {
            return redirect()->route('checkout.session')
                ->with('error', 'Produk tidak ditemukan.');
        }

        return view('checkout.index', compact('checkoutProduk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat' => 'required|string',
        ]);

        $produkSession = session('checkout_produk', []);

        if (empty($produkSession)) {
            return redirect()->route('checkout.session')
                ->with('error', 'Produk checkout kosong.');
        }

        try {
            $pesanan = DB::transaction(function () use ($request, $produkSession) {
                $totalHarga = 0;
                $items = [];

                foreach ($produkSession as $item) {
                    $produk = Produk::findOrFail($item['id_produk']);
                    $jumlah = (int) $item['jumlah'];

                    if ($jumlah < 1) {
                        throw ValidationException::withMessages([
                            'jumlah' => 'Jumlah produk tidak valid.',
                        ]);
                    }

                    if ($produk->stok < $jumlah) {
                        throw ValidationException::withMessages([
                            'stok' => "Stok {$produk->nama_produk} tidak mencukupi.",
                        ]);
                    }

                    $subtotal = $produk->harga * $jumlah;
                    $totalHarga += $subtotal;

                    $items[] = [
                        'produk' => $produk,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal,
                    ];
                }

                $pesanan = Pesanan::create([
                    'id_pengguna' => Auth::id(),
                    'tanggal_pesanan' => now(),
                    'alamat' => $request->alamat,
                    'status_pesanan' => 'menunggu',
                    'total_harga' => $totalHarga,
                ]);

                foreach ($items as $item) {
                    DetailPesanan::create([
                        'id_pesanan' => $pesanan->id_pesanan,
                        'id_produk' => $item['produk']->id_produk,
                        'jumlah' => $item['jumlah'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $item['produk']->decrement(
                        'stok',
                        $item['jumlah']
                    );
                }

                return $pesanan;
            });

            session()->forget('checkout_produk');

            return redirect()
                ->route('pesanan.detail', $pesanan->id_pesanan)
                ->with('success', 'Pesanan berhasil dibuat.');

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Pesanan gagal dibuat. Silakan coba kembali.');
        }
    }
}
