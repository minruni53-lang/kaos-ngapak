@extends('desain.layout')

@section('judul', 'Ubah Desain')

@section('isi')
<div class="judul-halaman">
    <a href="{{ route('desain.show', $desain) }}">&larr;</a>
    <h1>Ubah Desain</h1>
</div>

<form action="{{ route('desain.update', $desain) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label class="kotak-unggah">
        <img src="{{ asset('storage/' . $desain->gambar_desain) }}" width="140" style="border-radius: 8px;">
        <p>Ganti gambar (kosongkan jika tidak diganti)</p>
        <span class="pilih-file">Pilih file</span>
        <p class="nama-file" id="nama-file"></p>
        <p class="format">Format: JPG, JPEG, PNG (maks. 2 MB)</p>
        <input type="file" name="gambar_desain" accept="image/png, image/jpeg" onchange="document.getElementById('nama-file').textContent = this.files[0] ? this.files[0].name : ''">
    </label>
    @error('gambar_desain') <div class="error">{{ $message }}</div> @enderror

    <label>Nama desain</label>
    <input type="text" name="nama_desain" value="{{ old('nama_desain', $desain->nama_desain) }}" required>
    @error('nama_desain') <div class="error">{{ $message }}</div> @enderror

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4" required>{{ old('deskripsi', $desain->deskripsi) }}</textarea>
    @error('deskripsi') <div class="error">{{ $message }}</div> @enderror

    <button type="submit" class="tombol-penuh">Simpan Perubahan</button>
</form>
@endsection