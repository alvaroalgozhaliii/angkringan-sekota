<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesan';
    protected $fillable = [
        'nama_pengirim', 'nomor_wa', 'email', 'isi_pesan', 'status',
    ];

    // Menyaring Belum Dibaca.

    public function scopeBelumDibaca($query)
    {
        return $query->where('status', 'belum_dibaca');
    }

    // Menangani mark As Read.

    public function markAsRead(): void
    {
        $this->update(['status' => 'sudah_dibaca']);
    }
}
