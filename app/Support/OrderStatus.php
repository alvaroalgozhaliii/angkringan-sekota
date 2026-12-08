<?php

namespace App\Support;

final class OrderStatus
{
    public const MENUNGGU_PERSETUJUAN = 'menunggu_persetujuan';

    public const MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';

    public const MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const DIBAYAR = 'dibayar';

    public const DITERIMA = 'diterima';

    public const DIPROSES = 'diproses';

    public const DIKIRIM = 'dikirim';

    public const SIAP_DIAMBIL = 'siap_diambil';

    public const SELESAI = 'selesai';

    public const DIBATALKAN = 'dibatalkan';

    public const KEDALUWARSA = 'kedaluwarsa';

    // Menangani labels.

    public static function labels(): array
    {
        return [
            self::MENUNGGU_PERSETUJUAN => 'Menunggu Persetujuan',
            self::MENUNGGU_PEMBAYARAN => 'Menunggu Pembayaran',
            self::MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::DIBAYAR => 'Dibayar',
            self::DITERIMA => 'Diterima',
            self::DIPROSES => 'Diproses',
            self::DIKIRIM => 'Dikirim',
            self::SIAP_DIAMBIL => 'Siap Diambil',
            self::SELESAI => 'Selesai',
            self::DIBATALKAN => 'Dibatalkan',
            self::KEDALUWARSA => 'Kedaluwarsa',
        ];
    }

    // Menangani grup Status.

    public static function grupStatus(): array
    {
        return [
            'menunggu' => [
                self::MENUNGGU_PERSETUJUAN,
                self::MENUNGGU_PEMBAYARAN,
                self::MENUNGGU_VERIFIKASI,
            ],
            'proses' => [
                self::DIBAYAR,
                self::DITERIMA,
                self::DIPROSES,
            ],
            'selesai' => [
                self::DIKIRIM,
                self::SIAP_DIAMBIL,
                self::SELESAI,
            ],
        ];
    }

    // Menangani grup Dari Status.

    public static function grupDariStatus(string $status): ?string
    {
        foreach (self::grupStatus() as $grup => $statuses) {
            if (in_array($status, $statuses, true)) {
                return $grup;
            }
        }

        return null;
    }

    // Menangani label.

    public static function label(string $status): string
    {
        $grup = self::grupDariStatus($status);

        if ($grup !== null) {
            return ucfirst($grup);
        }

        return match ($status) {
            self::DIBATALKAN, 'batal' => 'Dibatalkan',
            self::KEDALUWARSA => 'Kedaluwarsa',
            default => self::labels()[$status] ?? ucfirst(str_replace('_', ' ', $status)),
        };
    }

    // Menangani badge.

    public static function badge(string $status): string
    {
        return match ($status) {
            self::DIBATALKAN, 'batal', self::KEDALUWARSA => 'danger',
            default => match (self::grupDariStatus($status)) {
                'menunggu' => 'warning',
                'proses' => 'primary',
                'selesai' => 'success',
                default => 'gray',
            },
        };
    }

    // Menangani grup Antrean.

    public static function grupAntrean(): array
    {
        return self::grupStatus();
    }

    // Menangani label Grup Antrean.

    public static function labelGrupAntrean(string $grup): ?string
    {
        return [
            'menunggu' => 'Menunggu',
            'proses' => 'Proses',
            'selesai' => 'Selesai',
        ][$grup] ?? null;
    }

    // Menangani transisi.

    public static function transisi(): array
    {
        return [
            self::MENUNGGU_PERSETUJUAN => [self::MENUNGGU_PEMBAYARAN, self::DIBATALKAN],
            self::MENUNGGU_PEMBAYARAN => [self::MENUNGGU_VERIFIKASI, self::DIPROSES, self::DIBATALKAN, self::KEDALUWARSA],
            self::MENUNGGU_VERIFIKASI => [self::DIPROSES, self::MENUNGGU_PEMBAYARAN, self::DIBATALKAN, self::KEDALUWARSA],
            self::DIBAYAR => [self::SELESAI, self::DIBATALKAN],
            self::DITERIMA => [self::SELESAI, self::DIBATALKAN],
            self::DIPROSES => [self::SELESAI, self::DIBATALKAN],
            self::DIKIRIM => [self::SELESAI],
            self::SIAP_DIAMBIL => [self::SELESAI],
            self::SELESAI => [],
            self::DIBATALKAN => [],
            self::KEDALUWARSA => [],
        ];
    }

    // Menangani boleh.

    public static function boleh(string $dari, string $ke): bool
    {
        return in_array($ke, self::transisi()[$dari] ?? [], true);
    }

    // Menangani tahapan Pegawai.

    public static function tahapanPegawai(string $status): ?string
    {
        return match ($status) {
            self::DIBAYAR, self::DITERIMA, self::DIPROSES, self::DIKIRIM, self::SIAP_DIAMBIL => self::SELESAI,
            default => null,
        };
    }

    // Menangani tahap Publik.

    public static function tahapPublik(string $status): int
    {
        return match (true) {
            $status === self::SELESAI => 2,
            in_array($status, [
                self::MENUNGGU_PERSETUJUAN, self::MENUNGGU_PEMBAYARAN, self::MENUNGGU_VERIFIKASI,
                self::DIBAYAR, self::DITERIMA, self::DIPROSES, self::DIKIRIM, self::SIAP_DIAMBIL,
            ], true) => 0,
            default => -1,
        };
    }

    // Menangani pesan Status.

    public static function pesanStatus(string $status, string $nomor): array
    {
        $judul = 'Update Pesanan '.$nomor;

        return match ($status) {
            self::MENUNGGU_PERSETUJUAN => [$judul, 'Pesanan online Anda sudah masuk dan sedang menunggu persetujuan pegawai. Mohon tunda pembayaran sampai pesanan disetujui.'],
            self::MENUNGGU_PEMBAYARAN => [$judul, 'Pesanan Anda sudah masuk. Silakan unggah bukti bayar QRIS atau lunasi tunai di kasir.'],
            self::MENUNGGU_VERIFIKASI => [$judul, 'Bukti pembayaran Anda sudah diterima dan sedang diverifikasi pegawai.'],
            self::DIBAYAR => [$judul, 'Pembayaran Anda sudah valid. Pesanan langsung kami proses.'],
            self::DITERIMA => [$judul, 'Pesanan sudah diterima dan sedang diproses.'],
            self::DIPROSES => [$judul, 'Pembayaran valid. Pesanan Anda sedang disiapkan.'],
            self::DIKIRIM => [$judul, 'Pesanan Anda sedang dalam perjalanan.'],
            self::SIAP_DIAMBIL => [$judul, 'Pesanan Anda sudah siap diambil di toko.'],
            self::SELESAI => [$judul, 'Pesanan selesai diserahkan. Terima kasih sudah berbelanja di Angkringan Sekota.'],
            self::DIBATALKAN => [$judul, 'Pesanan Anda dibatalkan. Silakan hubungi kami jika ada pertanyaan.'],
            self::KEDALUWARSA => [$judul, 'Batas waktu pembayaran habis, pesanan Anda otomatis ditandai kedaluwarsa.'],
            default => [$judul, 'Status pesanan Anda berubah menjadi '.self::label($status).'.'],
        };
    }
}
