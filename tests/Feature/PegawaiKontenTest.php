<?php

namespace Tests\Feature;

use App\Models\ProfilUsaha;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PegawaiKontenTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_tampilan_website_memakai_dua_kartu_tanpa_akordeon(): void
    {
        $pegawai = $this->buatUser();

        $this->actingAs($pegawai)->get('/pegawai/konten')->assertOk()
            ->assertSee('Tampilan Website')
            ->assertSee('>Beranda</h2>', false)
            ->assertSee('Lokasi &amp; Kontak', false)
            ->assertSee('konten-kartu', false)
            ->assertSee('konten-banner-list', false)
            ->assertDontSee('konten-table')
            ->assertDontSee('<table', false)
            ->assertSee('id="formKonten"', false)
            ->assertSee('form="formKonten"', false)
            ->assertSee('Simpan perubahan')
            ->assertDontSee('Tentang Kami')
            ->assertDontSee('konten-akordeon')
            ->assertDontSee('<summary', false)
            ->assertDontSee('teks_tentang_kami')
            ->assertDontSee('name="visi"', false)
            ->assertDontSee('name="misi"', false)
            ->assertDontSee('Lihat website ↗')
            ->assertDontSee('/pegawai/konten/halaman', false)
            ->assertDontSee('/pegawai/konten/info', false)
            ->assertDontSee('/pegawai/konten/tampilan', false);
    }

    public function test_simpan_konten_website_tidak_mengubah_field_tentang_kami(): void
    {
        $pegawai = $this->buatUser();
        $profil = ProfilUsaha::getSingleton();
        $profil->update([
            'teks_tentang_kami' => 'Profil lama',
            'visi' => 'Visi lama',
            'misi' => 'Misi lama',
        ]);

        $this->actingAs($pegawai)->put('/pegawai/konten', [
            'judul_beranda' => 'Angkringan Sekota',
            'deskripsi_beranda' => 'Ngopi dan makan di Sekota.',
            'warna_tema' => '#123456',
            'jam_buka' => '17.00 - 23.00 WIB',
            'alamat' => 'Tulungagung',
            'maps_link' => 'https://maps.app.goo.gl/contoh',
            'instagram' => '@angkringan.sekota',
            'facebook' => 'Angkringan Sekota',
            'tiktok' => '@angkringan.sekota',
        ])->assertRedirect();

        $this->assertDatabaseHas('profil_usaha', [
            'id' => $profil->id,
            'judul_beranda' => 'Angkringan Sekota',
            'deskripsi_beranda' => 'Ngopi dan makan di Sekota.',
            'warna_tema' => '#123456',
            'tampilkan_banner' => 0,
            'jam_buka' => '17.00 - 23.00 WIB',
            'alamat' => 'Tulungagung',
            'maps_link' => 'https://maps.app.goo.gl/contoh',
            'teks_tentang_kami' => 'Profil lama',
            'visi' => 'Visi lama',
            'misi' => 'Misi lama',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'modul' => 'Tampilan Web',
            'aksi' => 'Ubah tampilan website',
            'user_nama' => $pegawai->name,
        ]);
    }

    public function test_validasi_konten_website_menolak_maps_dan_warna_tidak_valid(): void
    {
        $pegawai = $this->buatUser();

        $this->actingAs($pegawai)->put('/pegawai/konten', [
            'maps_link' => 'bukan-url',
            'warna_tema' => 'merah',
        ])->assertSessionHasErrors(['maps_link', 'warna_tema']);
    }

    private function buatUser(): User
    {
        return User::create([
            'name' => 'Pegawai Konten',
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'role' => 'pegawai',
        ]);
    }
}
