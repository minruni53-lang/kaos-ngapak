<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeamananPesananTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_tidak_bisa_melihat_pesanan_milik_user_lain(): void
    {
        $pemilik = User::factory()->create();
        $pengunjung = User::factory()->create();

        $pesanan = Pesanan::create([
            'id_pengguna' => $pemilik->id,
            'tanggal_pesanan' => now(),
            'alamat' => 'Purwokerto',
            'status_pesanan' => 'menunggu',
            'total_harga' => 100000,
        ]);

        $response = $this->actingAs($pengunjung)
            ->get(route('pesanan.detail', $pesanan->id_pesanan));

        $response->assertNotFound();
    }

    public function test_pelanggan_bisa_melihat_pesanan_miliknya_sendiri(): void
    {
        $user = User::factory()->create();

        $pesanan = Pesanan::create([
            'id_pengguna' => $user->id,
            'tanggal_pesanan' => now(),
            'alamat' => 'Purwokerto',
            'status_pesanan' => 'menunggu',
            'total_harga' => 100000,
        ]);

        $response = $this->actingAs($user)
            ->get(route('pesanan.detail', $pesanan->id_pesanan));

        $response->assertStatus(200);
    }

    public function test_daftar_pesanan_hanya_menampilkan_pesanan_user_yang_login(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $pesananA = Pesanan::create([
            'id_pengguna' => $userA->id,
            'tanggal_pesanan' => now(),
            'alamat' => 'Purwokerto',
            'status_pesanan' => 'menunggu',
            'total_harga' => 100000,
        ]);

        $pesananB = Pesanan::create([
            'id_pengguna' => $userB->id,
            'tanggal_pesanan' => now(),
            'alamat' => 'Tegal',
            'status_pesanan' => 'menunggu',
            'total_harga' => 150000,
        ]);

        $response = $this->actingAs($userA)
            ->get(route('pesanan.index'));

        $response->assertStatus(200);

        $response->assertViewHas('pesanan', function ($pesanan) use ($pesananA, $pesananB) {
            return $pesanan->contains('id_pesanan', $pesananA->id_pesanan)
                && !$pesanan->contains('id_pesanan', $pesananB->id_pesanan);
        });
    }
}
