<?php

namespace App\Http\Controllers\Pegawai;

use App\Models\Banner;
use App\Models\ProfilUsaha;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KontenController extends PegawaiController
{
    // Menampilkan.
    public function index()
    {
        return view('pegawai.konten.index', [
            'profil' => ProfilUsaha::getSingleton(),
            'profilBanners' => Banner::orderBy('urutan')->orderByDesc('id')->get(),
        ]);
    }

    // Memperbarui.

    public function update(Request $request)
    {
        $data = $request->validate([
            'judul_beranda' => 'nullable|string|max:255',
            'deskripsi_beranda' => 'nullable|string|max:1000',
            'warna_tema' => 'required|string|regex:/^#[0-9a-fA-F]{6}$/',
            'tampilkan_banner' => 'nullable|boolean',
            'jam_buka' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:500',
            'maps_link' => 'nullable|url|max:1000',
            'instagram' => 'nullable|string|max:100',
            'facebook' => 'nullable|string|max:100',
            'tiktok' => 'nullable|string|max:100',
        ], [
            'judul_beranda.max' => 'Judul beranda maksimal 255 karakter.',
            'deskripsi_beranda.max' => 'Deskripsi beranda maksimal 1000 karakter.',
            'warna_tema.required' => 'Warna tema wajib dipilih.',
            'warna_tema.regex' => 'Warna tema harus berupa kode hex, misalnya #C8102E.',
            'maps_link.url' => 'Tautan peta harus berupa URL yang valid.',
        ]);
        $data['tampilkan_banner'] = $request->boolean('tampilkan_banner');

        $this->simpan($data, 'Ubah tampilan website', [
            'judul_beranda', 'deskripsi_beranda', 'warna_tema', 'tampilkan_banner',
            'jam_buka', 'alamat', 'maps_link', 'instagram', 'facebook', 'tiktok',
        ]);

        return back()->with('success', 'Konten website berhasil diperbarui. Perubahan langsung tampil di website publik.');
    }

    // Menangani simpan.

    private function simpan(array $data, string $aksi, array $field): void
    {
        $profil = ProfilUsaha::getSingleton();
        $sebelum = [];
        $sesudah = [];
        foreach ($field as $key) {
            $sebelum[$key] = $profil->{$key} ?: '-';
            $sesudah[$key] = $data[$key] ?? '-';
        }

        DB::transaction(function () use ($profil, $data, $aksi, $sebelum, $sesudah) {
            $profil->update($data);
            ActivityLogger::log('Tampilan Web', $aksi, $sebelum, $sesudah, 'profil_usaha', $profil->id);
        });
    }
}
