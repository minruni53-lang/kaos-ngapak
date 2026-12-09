<?php

namespace App\Http\Controllers;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
    $pesanan = Pesanan::where('id_pengguna', Auth::id())
        ->latest('tanggal_pesanan')
        ->paginate(10);

    return view('pesanan.index', compact('pesanan'));
    }

    public function show($id)
    {
        $pesanan = Pesanan::with('detailPesanan.produk')
            ->where('id_pengguna', Auth::id())
            ->where('id_pesanan', $id)
            ->firstOrFail();

        return view('pesanan.detail', compact('pesanan'));
    }
}
