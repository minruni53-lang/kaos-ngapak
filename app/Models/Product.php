<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Daftar kategori: kunci disimpan di database, nilai ditampilkan ke pengguna
    public const CATEGORIES = [
        'konveksi'  => 'Konveksi',
        'oleh-oleh' => 'Oleh-oleh',
    ];

    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'stock',
        'image',
    ];

    // Nama kategori untuk ditampilkan
    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? self::CATEGORIES['konveksi'];
    }

    // Hanya produk konveksi yang punya pilihan warna dan ukuran
    public function getHasVariantsAttribute(): bool
    {
        return $this->category === 'konveksi';
    }

    // Harga dalam format rupiah, contoh: Rp 85.000
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    // URL gambar produk (pakai gambar default kalau belum diupload)
    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/no-image.png');
    }
}