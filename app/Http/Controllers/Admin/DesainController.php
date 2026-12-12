<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanDesain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DesainController extends Controller
{
    public function index(Request $request)
    {
        $this->cekAdmin();

        $daftar = PengajuanDesain::with('pengguna')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        return view('admin.desain.index', compact('daftar'));
    }

    public function show(PengajuanDesain $desain)
    {
        $this->cekAdmin();

        return view('admin.desain.show', compact('desain'));
    }

    public function edit(PengajuanDesain $desain)
    {
        $this->cekAdmin();

        return view('admin.desain.edit', compact('desain'));
    }

    public function update(Request $request, PengajuanDesain $desain)
    {
        $this->cekAdmin();

        $request->validate([
            'status' => 'required|in:menunggu,diterima,ditolak',
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status tidak valid.',
        ]);

        $desain->update(['status' => $request->status]);

        return redirect()->route('admin.desain.show', $desain)->with('sukses', 'Status pengajuan berhasil diubah.');
    }

    public function destroy(PengajuanDesain $desain)
    {
        $this->cekAdmin();

        if ($desain->gambar_desain) {
            Storage::disk('public')->delete($desain->gambar_desain);
        }
        $desain->delete();

        return redirect()->route('admin.desain.index')->with('sukses', 'Pengajuan desain berhasil dihapus.');
    }

    private function cekAdmin()
    {
        abort_if(Auth::user()->role != 'admin', 403, 'Halaman ini khusus admin.');
    }
}