<?php

namespace Tests\Feature;

use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestBookTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_menampilkan_form_buku_tamu(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Buku Tamu Pameran');
    }

    public function test_pengunjung_dapat_mengisi_buku_tamu_dan_diarahkan_ke_ekatalog(): void
    {
        config(['services.ekatalog_url' => 'https://katalog.contoh.id']);

        $response = $this->post('/guests', [
            'nama' => 'Budi Santoso',
            'telp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 10, Surabaya',
        ]);

        $response->assertRedirect('https://katalog.contoh.id');

        $this->assertDatabaseHas('guests', [
            'nama' => 'Budi Santoso',
            'telp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 10, Surabaya',
        ]);
    }

    public function test_validasi_gagal_jika_data_kosong(): void
    {
        $response = $this->post('/guests', []);

        $response->assertSessionHasErrors(['nama', 'telp', 'alamat']);
        $this->assertDatabaseCount('guests', 0);
    }

    public function test_halaman_daftar_tamu_menampilkan_data_tamu(): void
    {
        Guest::create([
            'nama' => 'Siti Aminah',
            'telp' => '089876543210',
            'alamat' => 'Jl. Sudirman No. 5',
        ]);

        $response = $this->get('/guests');

        $response->assertStatus(200);
        $response->assertSee('Siti Aminah');
        $response->assertSee('089876543210');
    }
}
