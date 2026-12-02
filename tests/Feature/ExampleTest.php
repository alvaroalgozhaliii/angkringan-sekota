<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Support\OrderStatus;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_ulasan_beranda_tanpa_kontrol_panah_dan_arrow_key(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Kata pengunjung')
            ->assertDontSee('id="rcPrev"', false)
            ->assertDontSee('id="rcNext"', false)
            ->assertDontSee('id="rcDots"', false)
            ->assertDontSee('id="rcTrack" tabindex="0"', false)
            ->assertDontSee('ArrowLeft', false)
            ->assertDontSee('ArrowRight', false);
    }

    public function test_beranda_memiliki_tiga_state_responsive_dan_tidak_ada_tautan_kosong(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('@media (min-width: 601px) and (max-width: 1024px)', false)
            ->assertSee('@media (max-width: 600px)', false)
            ->assertSee('@media (min-width: 1025px)', false)
            ->assertSee('href="#page-menu" data-page="menu"', false)
            ->assertSee('class="hamburger-bars"', false)
            ->assertSee('<span class="hamburger-label">Menu</span>', false)
            ->assertSee('reviews-swipe-hint', false)
            ->assertDontSee('href="#"', false);
    }

    public function test_filter_menu_hanya_makanan_minuman_dan_camilan(): void
    {
        Produk::create([
            'nama' => 'Camilan Uji',
            'kategori' => 'Camilan',
            'harga' => 5000,
            'stok' => 10,
            'status' => 'tayang',
            'urutan' => 99,
        ]);

        $this->get('/')->assertOk()
            ->assertSeeInOrder([
                "pilihKategori(this,'makanan')",
                "pilihKategori(this,'minuman')",
                "pilihKategori(this,'camilan')",
            ], false)
            ->assertDontSee("pilihKategori(this,'semua')", false)
            ->assertDontSee("pilihKategori(this,'lainnya')", false)
            ->assertSee("let currentCategoryFilter = 'makanan';", false)
            ->assertSee('data-kat="camilan"', false)
            ->assertDontSee('data-kat="lainnya"', false)
            ->assertDontSee('Tampilkan Semua Menu', false);
    }

    public function test_cek_pesanan_memiliki_tiga_state_responsive_dan_tabel_reflow(): void
    {
        $transaksi = Transaksi::create([
            'nomor_transaksi' => 'TRX-TEST-001',
            'nama_kasir' => 'Website',
            'sumber' => 'website',
            'nama_pelanggan' => 'Pelanggan Test',
            'no_telepon_pelanggan' => '081234567890',
            'total_harga' => 12000,
            'metode_pembayaran' => 'tunai',
            'metode_pengambilan' => 'ambil_di_toko',
            'status' => OrderStatus::DITERIMA,
            'status_updated_at' => now(),
        ]);
        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'nama_produk' => 'Nasi Goreng',
            'kategori' => 'Makanan',
            'harga_satuan' => 12000,
            'jumlah' => 1,
            'subtotal' => 12000,
        ]);

        $this->get('/cek-pesanan?nomor='.$transaksi->nomor_transaksi)->assertOk()
            ->assertSee('<title>Cek Status Pesanan -', false)
            ->assertSee('@media (min-width: 601px) and (max-width: 1024px)', false)
            ->assertSee('@media (max-width: 600px)', false)
            ->assertSee('@media (min-width: 1025px)', false)
            ->assertSee('content: attr(data-label)', false)
            ->assertSee('data-label="Menu"', false)
            ->assertSee('data-label="Subtotal"', false)
            ->assertSee('Informasi pesanan')
            ->assertSee('Nama Pengunjung')
            ->assertSee('Pelanggan Test')
            ->assertSee('readonly', false)
            ->assertDontSee('Lacak pesanan Anda')
            ->assertDontSee('Cek Pesanan →')
            ->assertDontSee('Masukkan nomor pesanan dan nomor WhatsApp yang dipakai saat memesan.')
            ->assertSee('Lihat nota 58mm')
            ->assertDontSee('*PESANAN ANGKRINGAN SEKOTA*');
    }

    public function test_nota_pesanan_memakai_ukuran_58mm_tanpa_catatan_mentah(): void
    {
        $transaksi = Transaksi::create([
            'nomor_transaksi' => 'TRX-TEST-NOTA',
            'nama_kasir' => 'Website',
            'sumber' => 'website',
            'nama_pelanggan' => 'Pelanggan Test',
            'no_telepon_pelanggan' => '081234567890',
            'total_harga' => 12000,
            'metode_pembayaran' => 'tunai',
            'metode_pengambilan' => 'ambil_di_toko',
            'status' => OrderStatus::DITERIMA,
            'status_updated_at' => now(),
        ]);
        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'nama_produk' => 'Nasi Goreng',
            'kategori' => 'Makanan',
            'harga_satuan' => 12000,
            'jumlah' => 1,
            'subtotal' => 12000,
        ]);

        $this->get('/nota-pesanan?nomor='.$transaksi->nomor_transaksi)->assertOk()
            ->assertSee('@page { size: 58mm auto; margin: 0; }', false)
            ->assertSee('width: 58mm', false)
            ->assertSee($transaksi->nomor_transaksi)
            ->assertSee('Pelanggan Test')
            ->assertSee('Nasi Goreng')
            ->assertSee('window.print()', false)
            ->assertSee('Cetak / Simpan PDF')
            ->assertDontSee('*PESANAN ANGKRINGAN SEKOTA*');
    }
}
