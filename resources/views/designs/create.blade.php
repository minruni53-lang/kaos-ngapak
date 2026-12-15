@extends('layouts.shop')

@section('title', 'Upload Desain — Ngapak')

@section('content')
    <div class="wrap" style="padding-top: 12px;">
        <h1 class="serif" style="font-size: 24px; margin-bottom: 6px;">Upload Desain Custom</h1>
        <p style="color: var(--muted); font-size: 14px; margin-bottom: 18px;">
            Unggah file desain kamu untuk pesanan kaos/konveksi.
        </p>

        <form method="POST" action="{{ route('designs.store') }}" enctype="multipart/form-data" style="display: grid; gap: 14px; max-width: 560px;">
            @csrf

            <div>
                <label for="product_id" style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px;">
                    Produk (opsional)
                </label>
                <select name="product_id" id="product_id" style="width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #d6d0cd; background: #fff;">
                    <option value="">-- Pilih produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="design_file" style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px;">
                    File Desain (JPG, PNG, WEBP, PDF — maks 5 MB)
                </label>
                <input type="file" name="design_file" id="design_file" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                       style="width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #d6d0cd; background: #fff;">
                @error('design_file')
                    <p style="color: #D7121F; font-size: 13px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px;">
                    Catatan
                </label>
                <textarea name="notes" id="notes" rows="3" style="width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #d6d0cd; background: #fff;">{{ old('notes') }}</textarea>
            </div>

            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="submit" style="background: #D7121F; color: #fff; border: 0; padding: 11px 20px; border-radius: 10px; font-weight: 600; cursor: pointer;">
                    Unggah Desain
                </button>
                <a href="{{ route('catalog.index') }}" style="font-size: 14px; color: var(--muted); text-decoration: underline;">
                    Kembali ke Katalog
                </a>
            </div>
        </form>

        @if ($designs->isNotEmpty())
            <div style="margin-top: 28px; max-width: 560px;">
                <h2 style="font-size: 16px; margin-bottom: 10px;">Riwayat Desain Kamu</h2>
                <ul style="display: grid; gap: 8px; list-style: none;">
                    @foreach ($designs as $item)
                        <li style="padding: 10px 14px; border-radius: 10px; background: var(--field);">
                            <a href="{{ route('designs.show', $item) }}" style="text-decoration: underline;">
                                Desain #{{ $item->id }} — {{ $item->status }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection