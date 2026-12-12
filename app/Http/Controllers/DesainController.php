<?php

namespace App\Http\Controllers;

use App\Models\PengajuanDesain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DesainController extends Controller
{
    public function index()
    {
        $daftar = PengajuanDesain::where('id_pengguna', Auth::id())
            ->latest()
            ->get();

        return view('desain.index', compact('daftar'));
    }

    public function create()
    {
        return view('desain.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_desain'   => 'required|string|max:100',
            'deskripsi'     => 'required|string|max:1000',
            'gambar_desain' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_desain.required'   => 'Nama desain wajib diisi.',
            'nama_desain.max'        => 'Nama desain maksimal 100 karakter.',
            'deskripsi.required'     => 'Deskripsi wajib diisi.',
            'gambar_desain.required' => 'Gambar desain wajib diunggah.',
            'gambar_desain.image'    => 'File harus berupa gambar.',
            'gambar_desain.mimes'    => 'Format gambar harus JPG, JPEG, atau PNG.',
            'gambar_desain.max'      => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $path = $request->file('gambar_desain')->store('desain', 'public');

        PengajuanDesain::create([
            'id_pengguna'   => Auth::id(),
            'nama_desain'   => $request->nama_desain,
            'deskripsi'     => $request->deskripsi,
            'gambar_desain' => $path,
        ]);

        return redirect()->route('desain.index')->with('sukses', 'Pengajuan desain berhasil dikirim.');
    }

    public function show(PengajuanDesain $desain)
    {
        $this->cekPemilik($desain);

        return view('desain.show', compact('desain'));
    }

    public function edit(PengajuanDesain $desain)
    {
        $this->cekPemilik($desain);
        $this->cekMasihMenunggu($desain);

        return view('desain.edit', compact('desain'));
    }

    public function update(Request $request, PengajuanDesain $desain)
    {
        $this->cekPemilik($desain);
        $this->cekMasihMenunggu($desain);

        $request->validate([
            'nama_desain'   => 'required|string|max:100',
            'deskripsi'     => 'required|string|max:1000',
            'gambar_desain' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_desain.required' => 'Nama desain wajib diisi.',
            'deskripsi.required'   => 'Deskripsi wajib diisi.',
            'gambar_desain.image'  => 'File harus berupa gambar.',
            'gambar_desain.mimes'  => 'Format gambar harus JPG, JPEG, atau PNG.',
            'gambar_desain.max'    => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data = $request->only('nama_desain', 'deskripsi');

        if ($request->hasFile('gambar_desain')) {
            if ($desain->gambar_desain) {
                Storage::disk('public')->delete($desain->gambar_desain);
            }
            $data['gambar_desain'] = $request->file('gambar_desain')->store('desain', 'public');
        }

        $desain->update($data);

        return redirect()->route('desain.show', $desain)->with('sukses', 'Pengajuan desain berhasil diubah.');
    }

    public function destroy(PengajuanDesain $desain)
    {
        $this->cekPemilik($desain);

        if ($desain->gambar_desain) {
            Storage::disk('public')->delete($desain->gambar_desain);
        }
        $desain->delete();

        return redirect()->route('desain.index')->with('sukses', 'Pengajuan desain berhasil dihapus.');
    }

    private function cekPemilik(PengajuanDesain $desain)
    {
        abort_if($desain->id_pengguna != Auth::id(), 403, 'Ini bukan pengajuan milik Anda.');
    }

    private function cekMasihMenunggu(PengajuanDesain $desain)
    {
        abort_if($desain->status != 'menunggu', 403, 'Pengajuan yang sudah diproses tidak bisa diubah.');
    }
}