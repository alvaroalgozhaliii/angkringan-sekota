<?php

namespace App\Support;

use App\Models\Transaksi;

final class DashboardRingkasan
{
    // Menangani hitung.
    public static function hitung(): array
    {
        $tidakAktif = [OrderStatus::DIBATALKAN, OrderStatus::KEDALUWARSA];
        $aktif = Transaksi::query()->whereNotIn('status', $tidakAktif);

        $uangMasukHariIni = (float) (clone $aktif)
            ->whereDate('created_at', today())
            ->sum('total_harga');

        $pemasukanTotal = (float) (clone $aktif)->sum('total_harga');

        $pengunjung = function ($query) {
            $query->whereNotNull('verified_by')
                ->orWhere('status', OrderStatus::SELESAI);
        };

        $pengunjungHariIni = (clone $aktif)
            ->whereDate('created_at', today())
            ->where($pengunjung)
            ->count();

        $pengunjungTotal = (clone $aktif)->where($pengunjung)->count();

        $antrian = [];
        foreach (OrderStatus::grupAntrean() as $kunci => $statuses) {
            $antrian[$kunci] = (clone $aktif)->whereIn('status', $statuses)->count();
        }

        return [
            'uangMasukHariIni' => $uangMasukHariIni,
            'pengunjungHariIni' => $pengunjungHariIni,
            'antrian' => $antrian,
            'pengunjungTotal' => $pengunjungTotal,
            'pemasukanTotal' => $pemasukanTotal,
            'tren' => self::trenHarian(),
        ];
    }

    // Menangani tren Harian.

    public static function trenHarian(int $hari = 7): array
    {
        $hari = max(1, min(30, $hari));
        $awal = today()->subDays($hari - 1)->startOfDay();

        $data = Transaksi::query()
            ->whereNotIn('status', [OrderStatus::DIBATALKAN, OrderStatus::KEDALUWARSA])
            ->where('created_at', '>=', $awal)
            ->selectRaw(
                'DATE(created_at) as tanggal, SUM(total_harga) as uang, SUM(CASE WHEN verified_by IS NOT NULL OR status = ? THEN 1 ELSE 0 END) as pengunjung',
                [OrderStatus::SELESAI]
            )
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('tanggal');

        $tren = [];
        for ($i = $hari - 1; $i >= 0; $i--) {
            $tanggal = today()->subDays($i);
            $kunci = $tanggal->toDateString();
            $baris = $data->get($kunci);

            $tren[] = [
                'tanggal' => $kunci,
                'label' => $tanggal->locale('id')->translatedFormat('d M'),
                'uang' => (float) ($baris->uang ?? 0),
                'pengunjung' => (int) ($baris->pengunjung ?? 0),
            ];
        }

        return $tren;
    }
}
