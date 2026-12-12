@extends('desain.layout')

@section('judul', 'Ubah Status Pengajuan')

@section('isi')
<h1>Ubah status pengajuan</h1>

<div class="kartu">
    <img src="{{ asset('storage/' . $desain->gambar_desain) }}" width="160" style="border-radius: 8px;">
    <p><strong>{{ $desain->nama_desain }}</strong> oleh {{ $desain->pengguna->name }}</p>

    <form action="{{ route('admin.desain.update', $desain) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Status</label>
        <select name="status" required>
            @foreach (['menunggu', 'diterima', 'ditolak'] as $s)
                <option value="{{ $s }}" @selected(old('status', $desain->status) == $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror

        <div style="margin-top: 24px;">
            <button type="submit" class="tombol tombol-merah">Simpan</button>
            <a href="{{ route('admin.desain.show', $desain) }}" class="tombol">Batal</a>
        </div>
    </form>
</div>
@endsection