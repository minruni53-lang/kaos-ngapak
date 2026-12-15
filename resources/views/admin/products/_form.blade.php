@if ($errors->any())
    <div class="alert err">
        Produk belum tersimpan. Periksa isian berikut:
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel form">
    <div class="field">
        <label for="name">Nama produk</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}"
               class="{{ $errors->has('name') ? 'invalid' : '' }}" placeholder="Contoh: Kaos Cotton Soft 24s">
        @error('name') <div class="bad">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="category">Kategori</label>
        <select id="category" name="category" class="{{ $errors->has('category') ? 'invalid' : '' }}"
                style="width:100%;padding:11px 14px;border-radius:12px;border:1px solid #E3DCD9;background:#ECE8E6;font:inherit;font-size:14px">
            @foreach (\App\Models\Product::CATEGORIES as $key => $label)
                <option value="{{ $key }}" @selected(old('category', $product->category ?? 'konveksi') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="help">Produk konveksi punya pilihan warna dan ukuran. Produk oleh-oleh tidak.</div>
        @error('category') <div class="bad">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" class="{{ $errors->has('description') ? 'invalid' : '' }}"
                  placeholder="Bahan, ukuran, dan keterangan lain">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description') <div class="bad">{{ $message }}</div> @enderror
    </div>

    <div class="row2">
        <div class="field">
            <label for="price">Harga (Rp)</label>
            <input type="number" id="price" name="price" min="0" value="{{ old('price', $product->price ?? '') }}"
                   class="{{ $errors->has('price') ? 'invalid' : '' }}" placeholder="112000">
            @error('price') <div class="bad">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="stock">Stok</label>
            <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}"
                   class="{{ $errors->has('stock') ? 'invalid' : '' }}">
            @error('stock') <div class="bad">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="field">
        <label for="image">Foto produk</label>
        @if (isset($product) && $product->image)
            <img class="preview" id="preview" src="{{ $product->image_url }}" alt="Foto saat ini">
        @else
            <img class="preview" id="preview" alt="" style="visibility:hidden">
        @endif
        <input type="file" id="image" name="image" accept="image/*">
        <div class="help">
            @if (isset($product) && $product->image)
                Pilih file baru hanya jika ingin mengganti foto. Format JPG atau PNG, maksimal 2 MB.
            @else
                Format JPG atau PNG, maksimal 2 MB.
            @endif
        </div>
        @error('image') <div class="bad">{{ $message }}</div> @enderror
    </div>

    <div class="buttons">
        <button type="submit" class="btn">Simpan produk</button>
        <a href="{{ route('admin.products.index') }}" class="btn ghost">Batal</a>
    </div>
</div>

<script>
    document.getElementById('image').addEventListener('change', function () {
        const file = this.files[0];
        const img = document.getElementById('preview');
        if (file) {
            img.src = URL.createObjectURL(file);
            img.style.visibility = 'visible';
        }
    });
</script>