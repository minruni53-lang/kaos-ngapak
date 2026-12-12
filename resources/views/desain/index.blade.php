@extends('desain.layout')

@section('judul', 'Pengajuan Desain Saya')

@section('isi')
<div class="baris">
    <h1>Pengajuan desain saya</h1>
    <a href="{{ route('desain.create') }}" class="tombol tombol-merah">Ajukan desain</a>
</div>

<div class="kartu">
    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama desain</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @forelse ($daftar as $item)
        <tr>
            <td><img src="{{ asset('storage/' . $item->gambar_desain) }}" class="gambar-kecil"></td>
            <td>{{ $item->nama_desain }}</td>
            <td>{{ $item->created_at->format('d/m/Y') }}</td>
            <td><span class="status status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
            <td>
                <div class="aksi">
                    <a href="{{ route('desain.show', $item) }}" class="tombol">Detail</a>
                    @if ($item->status == 'menunggu')
                        <a href="{{ route('desain.edit', $item) }}" class="tombol">Ubah</a>
                    @endif
                    <form action="{{ route('desain.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus pengajuan ini?')">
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