<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_berhasil_membuat_pesanan_dan_mengurangi_stok(): void
    {
        $user = User::factory()->create();

        $kategori = Kategori::create([
            'nama_kategori' => 'Kaos',
            'deskripsi' => 'Kategori kaos khas Ngapak',
        ]);

        $produk = Produk::create([
            'id_kategori' => $kategori->id_kategori,
            'nama_produk' => 'Kaos Ngapak',
            'deskripsi' => 'Kaos khas Ngapak',
            'harga' => 50000,
            'stok' => 10,
            'status' => 'tersedia',
        ]);

        $response = $this->actingAs($user)
            ->withSession([
                'checkout_produk' => [
                    $produk->id_produk => [
                        'id_produk' => $produk->id_produk,
                        'jumlah' => 2,
                    ],
                ],
            ])
            ->post('/checkout', [
                'alamat' => 'Purwokerto',
            ]);

        $pesanan = Pesanan::first();

        $response->assertRedirect(
            route('pesanan.detail', $pesanan->id_pesanan)
        );

        $this->assertDatabaseHas('pesanan', [
            'id_pengguna' => $user->id,
            'alamat' => 'Purwokerto',
            'status_pesanan' => 'menunggu',
            'total_harga' => 100000,
        ]);

        $this->assertDatabaseHas('detail_pesanan', [
            'id_pesanan' => $pesanan->id_pesanan,
            'id_produk' => $produk->id_produk,
            'jumlah' => 2,
            'subtotal' => 100000,
        ]);

        $this->assertDatabaseHas('produk', [
            'id_produk' => $produk->id_produk,
            'stok' => 8,
        ]);

        $this->assertFalse(
            session()->has('checkout_produk')
        );
    }
}
