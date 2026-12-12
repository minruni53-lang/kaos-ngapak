@extends('desain.layout')

@section('judul', 'Kelola Pengajuan Desain')

@section('isi')
<h1>Kelola pengajuan desain</h1>

<div class="kartu">
    <form method="GET" class="baris" style="justify-content: flex-start;">
        <select name="status" style="max-width: 220px;">
            <option value="">Semua status</option>
            @foreach (['menunggu', 'diterima', 'ditolak'] as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="tombol">Filter</button>
    </form>
</div>

<div class="kartu">
    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama desain</th>
            <th>Pelanggan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @forelse ($daftar as $item)
        <tr>
            <td><img src="{{ asset('storage/' . $item->gambar_desain) }}" class="gambar-kecil"></td>
            <td>{{ $item->nama_desain }}</td>
            <td>{{ $item->pengguna->name }}</td>
            <td><span class="status status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
            <td>
                <div class="aksi">
                    <a href="{{ route('admin.desain.show', $item) }}" class="tombol">Detail</a>
                    <a href="{{ route('admin.desain.edit', $item) }}" class="tombol">Ubah status</a>
                    <form action="{{ route('admin.desain.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus pengajuan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="tombol tombol-hapus">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum ada pengajuan desain.</td>
        </tr>
        @endforelse
    </table>
</div>
@endsection