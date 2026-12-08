<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PengaturanTransaksi;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Support\ActivityLogger;
use App\Support\DashboardRingkasan;
use App\Support\OrderStatus;
use App\Support\UploadGambar;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Menampilkan.
    public function index()
    {
        $statusAktif = [
            OrderStatus::MENUNGGU_PERSETUJUAN,
            OrderStatus::MENUNGGU_PEMBAYARAN,
            OrderStatus::MENUNGGU_VERIFIKASI,
            OrderStatus::DIBAYAR,
            OrderStatus::DITERIMA,
            OrderStatus::DIPROSES,
            OrderStatus::DIKIRIM,
            OrderStatus::SIAP_DIAMBIL,
        ];

        $pesananAktif = Transaksi::whereIn('status', $statusAktif)->count();
        $menungguVerifikasi = Transaksi::where('status', OrderStatus::MENUNGGU_VERIFIKASI)->count();
        $omzetHariIni = Transaksi::whereDate('created_at', today())
            ->whereNotIn('status', [OrderStatus::DIBATALKAN, OrderStatus::KEDALUWARSA])
            ->sum('total_harga');
        $stokMenipis = Produk::where('stok', '<=', 5)->count();
        $logTerbaru = ActivityLog::with('user')->latest('created_at')->take(6)->get();
        $ringkasan = DashboardRingkasan::hitung();
        $pengaturanTransaksi = PengaturanTransaksi::current();

        return view('admin.dashboard', compact(
            'pesananAktif',
            'menungguVerifikasi',
            'omzetHariIni',
            'stokMenipis',
            'logTerbaru',
            'ringkasan',
            'pengaturanTransaksi'
        ));
    }

    // Memperbarui Qris.

    public function updateQris(Request $request)
    {
        $data = $request->validate([
            'qris_nama_merchant' => 'nullable|string|max:100',
            'qris_gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:'.UploadGambar::UKURAN_MAKSIMAL,
            'batas_bayar_menit' => 'required|integer|min:1|max:10080',
        ], [
            'qris_gambar.image' => 'Gambar QRIS harus berupa gambar.',
            'qris_gambar.mimes' => 'Format gambar QRIS harus JPG, PNG, atau WebP.',
            'qris_gambar.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
            'batas_bayar_menit.required' => 'Batas waktu bayar wajib diisi.',
            'batas_bayar_menit.integer' => 'Batas waktu bayar harus bilangan bulat.',
            'batas_bayar_menit.min' => 'Batas waktu bayar minimal 1 menit.',
        ]);

        $pengaturan = PengaturanTransaksi::current();
        $sebelum = $this->ringkasQris($pengaturan);
        $perubahan = [
            'qris_nama_merchant' => ($data['qris_nama_merchant'] ?? null) ?: null,
            'batas_bayar_menit' => $data['batas_bayar_menit'],
        ];

        if ($request->hasFile('qris_gambar')) {
            $perubahan['qris_gambar'] = UploadGambar::simpan($request->file('qris_gambar'), 'pengaturan/qris');
        }

        $perubahan['qris_aktif'] = (bool) ($perubahan['qris_gambar'] ?? $pengaturan->qris_gambar);

        $pengaturan->update($perubahan);
        ActivityLogger::log(
            'QRIS',
            'Ubah pengaturan QRIS',
            $sebelum,
            $this->ringkasQris($pengaturan->fresh()),
            'pengaturan_transaksi',
            $pengaturan->id
        );

        return back()->with('success', 'Pengaturan QRIS disimpan.');
    }

    // Menangani ringkas Qris.

    private function ringkasQris(PengaturanTransaksi $pengaturan): array
    {
        return [
            'merchant_qris' => $pengaturan->qris_nama_merchant ?: '-',
            'gambar_qris' => $pengaturan->qris_gambar ?: '-',
            'batas_bayar_menit' => $pengaturan->batas_bayar_menit,
        ];
    }
}
