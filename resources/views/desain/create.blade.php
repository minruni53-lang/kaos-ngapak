@extends('desain.layout')

@section('judul', 'Unggah Desain')

@section('isi')
<div class="judul-halaman">
    <a href="{{ route('desain.index') }}">&larr;</a>
    <h1>Unggah Desain</h1>
</div>

<form action="{{ route('desain.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label class="kotak-unggah">
        <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 16l-4-4-4 4"/><path d="M12 12v9"/><path d="M20.4 18.4A5 5 0 0 0 18 9h-1.3A8 8 0 1 0 3 16.3"/></svg>
        <p>Pilih file gambar desain kamu</p>
        <span class="pilih-file">Pilih file</span>
        <p class="nama-file" id="nama-file"></p>
        <p class="format">Format: JPG, JPEG, PNG (maks. 2 MB)</p>
        <input type="file" name="gambar_desain" accept="image/png, image/jpeg" onchange="document.getElementById('nama-file').textContent = this.files[0] ? this.files[0].name : ''">
    </label>
    @error('gambar_desain') <div class="error">{{ $message }}</div> @enderror

    <label>Nama desain</label>
    <input type="text" name="nama_desain" value="{{ old('nama_desain') }}" placeholder="Contoh: Ngapak Purwokerto" required>
    @error('nama_desain') <div class="error">{{ $message }}</div> @enderror

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4" placeholder="Contoh: kaos hitam ukuran L, sablon di bagian depan" required>{{ old('deskripsi') }}</textarea>
    @error('deskripsi') <div class="error">{{ $message }}</div> @enderror

    <button type="submit" class="tombol-penuh">Kirim Pengajuan</button>
</form>
@endsection