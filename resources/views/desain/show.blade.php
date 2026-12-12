@extends('desain.layout')

@section('judul', 'Detail Pengajuan Desain')

@section('isi')
<h1>Detail pengajuan desain</h1>

<div class="kartu">
    <img src="{{ asset('storage/' . $desain->gambar_desain) }}" width="300" style="border-radius: 12px;">

    <table style="margin-top: 16px;">
        <tr><th>Nama desain</th><td>{{ $desain->nama_desain }}</td></tr>
        <tr><th>Deskripsi</th><td>{{ $desain->deskripsi }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $desain->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Status</th><td><span class="status status-{{ $desain->status }}">{{ ucfirst($desain->status) }}</span></td></tr>
    </table>

    <div class="aksi" style="margin-top: 20px;">
        <a href="{{ route('desain.index') }}" class="tombol">Kembali</a>
        @if ($desain->status == 'menunggu')
            <a href="{{ route('desain.edit', $desain) }}" class="tombol tombol-merah">Ubah</a>
        @endif
    </div>
</div>
@endsection