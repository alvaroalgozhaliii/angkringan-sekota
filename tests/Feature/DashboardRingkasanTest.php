<?php

namespace Tests\Feature;

use App\Models\Transaksi;
use App\Models\User;
use App\Support\DashboardRingkasan;
use App\Support\OrderStatus;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardRingkasanTest extends TestCase
{
    use DatabaseTransactions;

    public function test_panel_ringkasan_menampilkan_angka_dari_transaksi(): void
    {
        $baseline = DashboardRingkasan::hitung();
        $superAdmin = $this->buatUser('super_admin');
        $pegawai = $this->buatUser('pegawai');

        $this->buatTransaksi('RINGKASAN-001', 50000, OrderStatus::DIPROSES, $superAdmin->id);
        $this->buatTransaksi('RINGKASAN-002', 25000, OrderStatus::SELESAI);
        $this->buatTransaksi('RINGKASAN-003', 10000, OrderStatus::MENUNGGU_VERIFIKASI);
        $this->buatTransaksi('RINGKASAN-004', 99999, OrderStatus::DIBATALKAN, $superAdmin->id);
        $kemarin = $this->buatTransaksi('RINGKASAN-005', 30000, OrderStatus::SELESAI, $superAdmin->id);
        Transaksi::whereKey($kemarin->id)->update(['created_at' => now()->subDay()]);

        $aktual = DashboardRingkasan::hitung();
        $this->assertSame((int) $baseline['uangMasukHariIni'] + 85000, (int) $aktual['uangMasukHariIni']);
        $this->assertSame($baseline['pengunjungHariIni'] + 2, $aktual['pengunjungHariIni']);
        $this->assertSame($baseline['pengunjungTotal'] + 3, $aktual['pengunjungTotal']);
        $this->assertSame((int) $baseline['pemasukanTotal'] + 115000, (int) $aktual['pemasukanTotal']);
        $this->assertSame($baseline['antrian']['menunggu'] + 1, $aktual['antrian']['menunggu']);
        $this->assertSame($baseline['antrian']['proses'] + 1, $aktual['antrian']['proses']);
        $this->assertSame($baseline['antrian']['selesai'] + 2, $aktual['antrian']['selesai']);

        $rupiahHariIni = 'Rp'.number_format($aktual['uangMasukHariIni'], 0, ',', '.');

        $this->actingAs($superAdmin)->get('/admin/dashboard')->assertOk()
            ->assertSee('Uang masuk hari ini')
            ->assertSee('Pengunjung hari ini')
            ->assertSee('Antrian saat ini')
            ->assertSee($rupiahHariIni)
            ->assertSee('grup=proses', false)
            ->assertSee('data-grafik="uang"', false)
            ->assertSee('data-grafik="pengunjung"', false)
            ->assertSee('ringkasan-grafik-kecil', false)
            ->assertSee('ringkasan-grafik-besar', false)
            ->assertSee('aria-label="Perbesar tren uang masuk 7 hari terakhir"', false)
            ->assertSee('aria-label="Perbesar tren pengunjung 7 hari terakhir"', false)
            ->assertDontSee('Lihat tren')
            ->assertSee('Tren uang masuk 7 hari terakhir')
            ->assertSee('Tren pengunjung 7 hari terakhir')
            ->assertDontSee('Pengunjung total')
            ->assertDontSee('Pemasukan total')
            ->assertDontSee('Aksi cepat');

        $this->actingAs($pegawai)->get('/pegawai/dashboard')->assertOk()
            ->assertSee('Uang masuk hari ini')
            ->assertSee('Antrian saat ini')
            ->assertSee($rupiahHariIni)
            ->assertSee('grup=menunggu', false)
            ->assertSee('data-grafik="uang"', false)
            ->assertSee('data-grafik="pengunjung"', false)
            ->assertSee('ringkasan-grafik-kecil', false)
            ->assertDontSee('Lihat tren')
            ->assertDontSee('Aksi Cepat Operasional')
            ->assertDontSee('Buka Kasir');
    }

    public function test_tren_tujuh_hari_terakhir_memakai_filter_yang_sama(): void
    {
        $sebelum = collect(DashboardRingkasan::trenHarian())->keyBy('tanggal');
        $superAdmin = $this->buatUser('super_admin');

        $selesai = $this->buatTransaksi('TREN-001', 10000, OrderStatus::SELESAI);
        $diproses = $this->buatTransaksi('TREN-002', 40000, OrderStatus::DIPROSES);
        $batal = $this->buatTransaksi('TREN-003', 99999, OrderStatus::DIBATALKAN, $superAdmin->id);
        Transaksi::whereKey($selesai->id)->update(['created_at' => now()->subDays(2)]);
        Transaksi::whereKey($diproses->id)->update(['created_at' => now()->subDays(5)]);
        Transaksi::whereKey($batal->id)->update(['created_at' => now()->subDays(3)]);

        $sesudah = collect(DashboardRingkasan::trenHarian())->keyBy('tanggal');
        $tanggalSelesai = now()->subDays(2)->toDateString();
        $tanggalDiproses = now()->subDays(5)->toDateString();
        $tanggalBatal = now()->subDays(3)->toDateString();

        $this->assertCount(7, $sesudah);
        $this->assertSame(today()->toDateString(), $sesudah->last()['tanggal']);
        $this->assertSame((float) $sebelum->get($tanggalSelesai)['uang'] + 10000, (float) $sesudah->get($tanggalSelesai)['uang']);
        $this->assertSame($sebelum->get($tanggalSelesai)['pengunjung'] + 1, $sesudah->get($tanggalSelesai)['pengunjung']);
        $this->assertSame((float) $sebelum->get($tanggalDiproses)['uang'] + 40000, (float) $sesudah->get($tanggalDiproses)['uang']);
        $this->assertSame($sebelum->get($tanggalDiproses)['pengunjung'], $sesudah->get($tanggalDiproses)['pengunjung']);
        $this->assertSame((float) $sebelum->get($tanggalBatal)['uang'], (float) $sesudah->get($tanggalBatal)['uang']);

        $tigaHari = DashboardRingkasan::trenHarian(3);
        $this->assertCount(3, $tigaHari);
        $this->assertSame(now()->subDays(2)->toDateString(), $tigaHari[0]['tanggal']);
    }

    public function test_tautan_antrian_membuka_daftar_pesanan_tersaring(): void
    {
        $superAdmin = $this->buatUser('super_admin');
        $pegawai = $this->buatUser('pegawai');

        $diproses = $this->buatTransaksi('RINGKASAN-FILTER-001', 50000, OrderStatus::DIPROSES, $superAdmin->id);
        $menunggu = $this->buatTransaksi('RINGKASAN-FILTER-002', 10000, OrderStatus::MENUNGGU_VERIFIKASI);

        $this->actingAs($superAdmin)->get('/admin/pesanan?grup=proses')->assertOk()
            ->assertSee('Menampilkan antrian')
            ->assertSee('Proses')
            ->assertSee($diproses->nomor_transaksi)
            ->assertDontSee($menunggu->nomor_transaksi);

        $this->actingAs($pegawai)->get('/pegawai/pesanan?grup=menunggu')->assertOk()
            ->assertSee('Menampilkan antrian')
            ->assertSee('Menunggu')
            ->assertSee($menunggu->nomor_transaksi)
            ->assertDontSee($diproses->nomor_transaksi);
    }

    public function test_tautan_data_pelanggan_memiliki_halaman(): void
    {
        $superAdmin = $this->buatUser('super_admin');

        $this->actingAs($superAdmin)->get('/admin/pelanggan')->assertOk()
            ->assertSee('Data pelanggan')
            ->assertSee('Jumlah pesanan');
    }

    public function test_label_status_hanya_tiga_kategori_dan_pengecualiannya(): void
    {
        $this->assertSame('Menunggu', OrderStatus::label(OrderStatus::MENUNGGU_VERIFIKASI));
        $this->assertSame('Menunggu', OrderStatus::label(OrderStatus::MENUNGGU_PEMBAYARAN));
        $this->assertSame('Proses', OrderStatus::label(OrderStatus::DIBAYAR));
        $this->assertSame('Proses', OrderStatus::label(OrderStatus::DITERIMA));
        $this->assertSame('Proses', OrderStatus::label(OrderStatus::DIPROSES));
        $this->assertSame('Selesai', OrderStatus::label(OrderStatus::DIKIRIM));
        $this->assertSame('Selesai', OrderStatus::label(OrderStatus::SIAP_DIAMBIL));
        $this->assertSame('Selesai', OrderStatus::label(OrderStatus::SELESAI));
        $this->assertSame('Dibatalkan', OrderStatus::label(OrderStatus::DIBATALKAN));
        $this->assertSame('Dibatalkan', OrderStatus::label('batal'));
        $this->assertSame('Kedaluwarsa', OrderStatus::label(OrderStatus::KEDALUWARSA));
    }

    private function buatTransaksi(string $nomor, int $total, string $status, ?int $verifiedBy = null): Transaksi
    {
        return Transaksi::create([
            'nomor_transaksi' => $nomor,
            'nama_kasir' => 'Kasir Uji',
            'sumber' => 'kasir',
            'total_harga' => $total,
            'status' => $status,
            'verified_by' => $verifiedBy,
            'verified_at' => $verifiedBy ? now() : null,
        ]);
    }

    private function buatUser(string $role): User
    {
        return User::create([
            'name' => 'User '.$role.' Ringkasan',
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
