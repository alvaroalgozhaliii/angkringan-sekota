<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use App\Support\OrderStatus;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PegawaiAksesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pegawai_bisa_membuka_panel_pegawai(): void
    {
        $pegawai = $this->buatUser('pegawai');

        $this->actingAs($pegawai)->get('/pegawai/dashboard')->assertOk();
        $this->actingAs($pegawai)->get('/pegawai/kasir')->assertOk()
            ->assertDontSee('Dashboard Pegawai')
            ->assertDontSee('Pesan Masuk')
            ->assertDontSee('Profil Saya');
        $this->actingAs($pegawai)->get('/pegawai')->assertNotFound();
        $this->actingAs($pegawai)->get('/pegawai/profil')->assertNotFound();
        $this->actingAs($pegawai)->get('/admin/pesan')->assertNotFound();
        $this->actingAs($pegawai)->get('/owner/dashboard')->assertForbidden();
    }

    public function test_panel_admin_memakai_aset_statis_tanpa_vite(): void
    {
        $pegawai = $this->buatUser('pegawai');

        $this->assertFileExists(public_path('css/admin.css'));
        $this->assertFileExists(public_path('js/admin.js'));

        $this->actingAs($pegawai)->get('/pegawai/dashboard')->assertOk()
            ->assertSee('href="'.asset('css/admin.css').'"', false)
            ->assertSee('src="'.asset('js/admin.js').'" defer', false)
            ->assertDontSee('@vite', false)
            ->assertDontSee('ViteManifestNotFoundException', false);
    }

    public function test_filter_pesanan_pegawai_memakai_bar_atas_dan_modal(): void
    {
        $pegawai = $this->buatUser('pegawai');

        $this->actingAs($pegawai)->get('/pegawai/pesanan')->assertOk()
            ->assertSee('id="filterFormPesanan"', false)
            ->assertSee('data-filter-modal-open="filterModalPesanan"', false)
            ->assertSee('id="filterModalPesanan"', false)
            ->assertSee('>Menunggu</option>', false)
            ->assertSee('>Proses</option>', false)
            ->assertSee('>Selesai</option>', false)
            ->assertDontSee('name="tanggal_mulai"', false)
            ->assertDontSee('name="tanggal_akhir"', false)
            ->assertDontSee('Menunggu Verifikasi');

        $menunggu = Transaksi::create([
            'nomor_transaksi' => 'FILTER-MENUNGGU',
            'nama_kasir' => 'Kasir Uji',
            'sumber' => 'kasir',
            'total_harga' => 10000,
            'status' => OrderStatus::MENUNGGU_VERIFIKASI,
        ]);
        $proses = Transaksi::create([
            'nomor_transaksi' => 'FILTER-PROSES',
            'nama_kasir' => 'Kasir Uji',
            'sumber' => 'kasir',
            'total_harga' => 20000,
            'status' => OrderStatus::DIBAYAR,
        ]);
        $lama = Transaksi::create([
            'nomor_transaksi' => 'FILTER-LAMA',
            'nama_kasir' => 'Kasir Uji',
            'sumber' => 'kasir',
            'total_harga' => 30000,
            'status' => OrderStatus::DIPROSES,
        ]);

        Transaksi::whereKey($menunggu->id)->update(['created_at' => '2026-11-10 10:00:00']);
        Transaksi::whereKey($proses->id)->update(['created_at' => '2026-11-11 10:00:00']);
        Transaksi::whereKey($lama->id)->update(['created_at' => '2026-10-11 10:00:00']);

        $this->actingAs($pegawai)->get('/pegawai/pesanan?bulan=11&tahun=2026&status=menunggu')->assertOk()
            ->assertSee($menunggu->nomor_transaksi)
            ->assertDontSee($proses->nomor_transaksi)
            ->assertDontSee($lama->nomor_transaksi);

        $this->actingAs($pegawai)->get('/pegawai/pesanan?bulan=11&tahun=2026&status=proses')->assertOk()
            ->assertSee($proses->nomor_transaksi)
            ->assertDontSee($menunggu->nomor_transaksi)
            ->assertDontSee($lama->nomor_transaksi);
    }

    public function test_halaman_login_memakai_belah_krem_dan_foto_desktop(): void
    {
        $this->get('/admin/login')->assertOk()
            ->assertSee('<title>Login Admin - Angkringan Sekota</title>', false)
            ->assertSee("background-image:url('".asset('images/hero/slide1.jpg')."')", false)
            ->assertSee("background-image:url('".asset('images/hero/slide2.jpg')."')", false)
            ->assertSee("background-image:url('".asset('images/hero/slide3.jpg')."')", false)
            ->assertSee('@media(min-width:901px)', false)
            ->assertSee('.login-shell{width:25%;', false)
            ->assertSee('.login-bg{left:25%;right:0', false)
            ->assertSee('background:#FDF5F0', false)
            ->assertSee('background:#fff;border-color:#9A9182;color:#1A1A1A', false)
            ->assertDontSee('id="slidePause"', false)
            ->assertDontSee('Jeda foto')
            ->assertDontSee('Lanjutkan foto')
            ->assertSee('prefers-reduced-motion:reduce', false)
            ->assertSee('@media(max-width:380px)', false)
            ->assertDontSee('id="slideCaption"', false)
            ->assertDontSee('id="slideDots"', false)
            ->assertDontSee('class="panel-right"', false)
            ->assertDontSee('Suasana malam di Sekota')
            ->assertDontSee('Hidangan khas angkringan')
            ->assertDontSee('Wedangan & camilan');
    }

    public function test_halaman_kasir_memakai_grid_kartu_dan_cart_pesanan(): void
    {
        $pegawai = $this->buatUser('pegawai');

        Produk::create([
            'nama' => 'Nasi Kucing',
            'kategori' => 'Makanan',
            'harga' => 12000,
            'stok' => 8,
            'is_best_seller' => true,
            'status' => 'tayang',
            'urutan' => 1,
        ]);

        Produk::create([
            'nama' => 'Es Teh',
            'kategori' => 'Minuman',
            'harga' => 5000,
            'stok' => 0,
            'status' => 'tayang',
            'urutan' => 2,
        ]);

        $response = $this->actingAs($pegawai)->get('/pegawai/kasir')->assertOk()
            ->assertSee('id="kasir-grid"', false)
            ->assertSee('id="cari-menu"', false)
            ->assertSee('id="kasir-cat-tabs"', false)
            ->assertSee('data-kategori="makanan"', false)
            ->assertSee('data-kategori="minuman"', false)
            ->assertSee('aria-pressed="true"', false)
            ->assertSee('id="cartBar"', false)
            ->assertSee('Lihat Pesanan')
            ->assertSee('id="orderModal"', false)
            ->assertSee('id="orderItemsContainer"', false)
            ->assertSee('badge.dataset.kurang', false)
            ->assertDontSee('Periksa pesanan')
            ->assertDontSee('id="buka-checkout"', false)
            ->assertDontSee('id="checkout-modal"', false)
            ->assertSee('data-nama="nasi kucing"', false)
            ->assertSee('data-nama="es teh"', false)
            ->assertSee('Terlaris')
            ->assertSee('Stok habis')
            ->assertSee('Menampilkan');

        $isi = $response->getContent();
        $this->assertLessThan(
            strpos($isi, 'data-nama="es teh"'),
            strpos($isi, 'data-nama="nasi kucing"')
        );
        $this->assertMatchesRegularExpression(
            '/data-nama="es teh"[\s\S]{0,700}?aria-disabled="true"/',
            $isi
        );
        $this->assertMatchesRegularExpression('/id="nama_pelanggan"[^>]*\brequired\b/', $isi);
        $this->assertMatchesRegularExpression('/id="nomor_wa"[^>]*\brequired\b/', $isi);
    }

    public function test_panel_produk_memakai_daftar_dulu_dan_form_ubah_popup(): void
    {
        $pegawai = $this->buatUser('pegawai');
        $produk = Produk::create([
            'nama' => 'Nasi Kucing Uji',
            'kategori' => 'Makanan',
            'harga' => 12000,
            'stok' => 8,
            'status' => 'tayang',
            'urutan' => 7,
        ]);

        $response = $this->actingAs($pegawai)->get('/pegawai/produk')->assertOk()
            ->assertSee('id="filterProduk"', false)
            ->assertSee('id="daftarProduk"', false)
            ->assertSee('id="panelTambahProduk"', false)
            ->assertSee('id="produkEditModal"', false)
            ->assertSee('id="tambah_nama"', false)
            ->assertSee('id="edit_nama"', false)
            ->assertSee('data-produk-edit=', false)
            ->assertSee('class="produk-form-grid"', false)
            ->assertDontSee('name="urutan"', false)
            ->assertDontSee('id="urutan"', false)
            ->assertDontSee('?edit=', false)
            ->assertDontSee('Ubah produk:', false);

        $isi = $response->getContent();
        $this->assertLessThan(strpos($isi, 'id="panelTambahProduk"'), strpos($isi, 'id="daftarProduk"'));
        $this->assertLessThan(strpos($isi, 'id="daftarProduk"'), strpos($isi, 'id="filterProduk"'));

        $this->actingAs($pegawai)->put('/pegawai/produk/'.$produk->id, [
            'nama' => 'Nasi Kucing Diubah',
            'kategori' => 'Makanan',
            'harga' => 13000,
            'stok' => 9,
            'status' => 'tayang',
            'urutan' => 99,
        ])->assertRedirect();
        $this->assertSame(7, (int) $produk->fresh()->urutan);

        $this->actingAs($pegawai)->post('/pegawai/produk', [
            'nama' => 'Produk Baru Uji',
            'kategori' => 'Minuman',
            'harga' => 5000,
            'stok' => 4,
            'status' => 'tayang',
            'urutan' => 88,
        ])->assertRedirect();
        $this->assertSame(0, (int) Produk::where('nama', 'Produk Baru Uji')->value('urutan'));
    }

    public function test_owner_bisa_membuka_dashboard_owner(): void
    {
        $owner = $this->buatUser('owner');

        $this->actingAs($owner)->get('/owner/dashboard')->assertOk()
            ->assertSee('Ringkasan kondisi Angkringan Sekota hari ini.')
            ->assertSee('Pantau pesanan');
        $this->actingAs($owner)->get('/pegawai/kasir')->assertForbidden();
    }

    public function test_pegawai_tidak_bisa_mengubah_profil_usaha(): void
    {
        $pegawai = $this->buatUser('pegawai');

        $this->actingAs($pegawai)->get('/admin/profil')->assertForbidden();
        $this->actingAs($pegawai)->put('/admin/profil/update', [])->assertForbidden();
    }

    public function test_log_aktivitas_memakai_box_dan_pagination_sendiri(): void
    {
        $pegawai = $this->buatUser('pegawai');

        ActivityLog::create([
            'user_nama' => $pegawai->name,
            'role' => 'pegawai',
            'modul' => 'Pesanan',
            'aksi' => 'Menyelesaikan pesanan',
            'data_sebelum' => ['status' => 'diproses'],
            'data_sesudah' => ['status' => 'selesai'],
            'created_at' => now(),
        ]);

        for ($i = 0; $i < 20; $i++) {
            ActivityLog::create([
                'user_nama' => $pegawai->name,
                'role' => 'pegawai',
                'modul' => 'Produk',
                'aksi' => 'Memperbarui stok '.$i,
                'created_at' => now()->subMinutes($i + 1),
            ]);
        }

        $this->actingAs($pegawai)->get('/pegawai/log')->assertOk()
            ->assertSee('class="filter-bar"', false)
            ->assertSee('data-filter-modal-open="filterModalLog"', false)
            ->assertSee('Cari log')
            ->assertSee('Bulan')
            ->assertSee('Tahun')
            ->assertSee('class="log-role"', false)
            ->assertSee('(Pegawai)')
            ->assertSee('>Keterangan</th>', false)
            ->assertSee('data-log-detail-trigger', false)
            ->assertSee('id="logDetailModal"', false)
            ->assertSee('status: Proses menjadi Selesai')
            ->assertSee('>Detail</button>', false)
            ->assertSee('class="pagination-bar"', false)
            ->assertSee('Menampilkan')
            ->assertDontSee('Data ringkas')
            ->assertDontSee('class="log-summary"', false)
            ->assertDontSee('class="log-detail"', false)
            ->assertDontSee('<summary', false)
            ->assertDontSee('« Previous')
            ->assertDontSee('Showing');
    }

    public function test_log_aktivitas_bisa_difilter_role_modul_bulan_tahun_dan_pencarian(): void
    {
        $pegawai = $this->buatUser('pegawai');
        $owner = $this->buatUser('owner');

        ActivityLog::create([
            'user_nama' => $owner->name,
            'role' => 'owner',
            'modul' => 'Pesanan',
            'aksi' => 'Menyetujui pesanan',
            'data_sebelum' => ['status' => 'menunggu_persetujuan'],
            'data_sesudah' => ['status' => 'menunggu_pembayaran'],
            'created_at' => now()->setDate(2026, 11, 5),
        ]);

        ActivityLog::create([
            'user_nama' => $pegawai->name,
            'role' => 'pegawai',
            'modul' => 'Produk & Stok',
            'aksi' => 'Memperbarui stok',
            'created_at' => now()->setDate(2026, 10, 5),
        ]);

        $this->actingAs($pegawai)->get('/pegawai/log?role=owner&modul=Pesanan&bulan=11&tahun=2026&q=Menyetujui')->assertOk()
            ->assertSee('id="filterFormLog"', false)
            ->assertSee('data-filter-modal-open="filterModalLog"', false)
            ->assertSee('id="filterModalLog"', false)
            ->assertDontSee('class="log-filters"', false)
            ->assertSee('Menyetujui pesanan')
            ->assertSee('(Owner)')
            ->assertDontSee('Memperbarui stok');
    }

    public function test_helper_log_memetakan_role_dan_memadatkan_ringkasan(): void
    {
        $this->assertSame('Admin', (new ActivityLog(['role' => 'super_admin']))->roleLabel());
        $this->assertSame('Pegawai', (new ActivityLog(['role' => 'pegawai']))->roleLabel());
        $this->assertSame('Sistem', (new ActivityLog(['role' => 'sistem']))->roleLabel());
        $this->assertSame('Owner', (new ActivityLog(['role' => 'owner']))->roleLabel());

        $log = new ActivityLog([
            'data_sebelum' => ['status' => 'diproses', 'stok' => 10, 'catatan' => 'lama'],
            'data_sesudah' => ['status' => 'selesai', 'stok' => 9, 'catatan' => 'baru'],
        ]);

        $this->assertSame('status: Proses menjadi Selesai, stok: 10 menjadi 9, +1', $log->ringkasanPerubahan(2, 120));
    }

    public function test_super_admin_bisa_membuka_dashboard_owner_dan_panel_pegawai(): void
    {
        $superAdmin = $this->buatUser('super_admin');

        $this->actingAs($superAdmin)->get('/owner/dashboard')->assertOk();
        $this->actingAs($superAdmin)->get('/pegawai/kasir')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/profil')->assertOk();
    }

    private function buatUser(string $role): User
    {
        return User::create([
            'name' => 'User '.$role,
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
