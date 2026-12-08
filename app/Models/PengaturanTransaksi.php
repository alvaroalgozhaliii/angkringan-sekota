<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanTransaksi extends Model
{
    protected $table = 'pengaturan_transaksi';

    protected $fillable = [
        'tunai_aktif',
        'qris_aktif',
        'qris_gambar',
        'qris_nama_merchant',
        'tunai_syarat',
        'tunai_instruksi',
        'pengiriman_aktif',
        'ambil_di_toko_aktif',
        'area_pengiriman',
        'tarif_pengiriman',
        'alamat_toko',
        'batas_bayar_menit',
    ];

    protected $casts = [
        'tunai_aktif' => 'boolean',
        'qris_aktif' => 'boolean',
        'pengiriman_aktif' => 'boolean',
        'ambil_di_toko_aktif' => 'boolean',
        'tarif_pengiriman' => 'decimal:2',
        'batas_bayar_menit' => 'integer',
    ];

    // Menangani qris Url.

    public function qrisUrl(): ?string
    {
        return $this->qris_gambar
            ? (str_starts_with($this->qris_gambar, 'http')
                ? $this->qris_gambar
                : asset('storage/'.$this->qris_gambar))
            : null;
    }

    // Menangani current.

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'tunai_aktif' => true,
            'qris_aktif' => true,
        ]);
    }

    // Menangani qris Tersedia.

    public function qrisTersedia(): bool
    {
        return $this->qrisUrl() !== null;
    }

    // Menangani metode Diizinkan.

    public function metodeDiizinkan(): array
    {
        $metode = ['tunai'];
        if ($this->qrisTersedia()) {
            $metode[] = 'qris';
        }

        return $metode;
    }
}
