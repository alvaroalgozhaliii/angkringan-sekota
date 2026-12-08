<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilUsaha;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    // Menampilkan.
    public function index()
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Hanya Super Admin yang dapat mengubah identitas usaha.');
        $profil = ProfilUsaha::getSingleton();

        return view('admin.profil.index', compact('profil'));
    }

    // Memperbarui.

    public function update(Request $request)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Hanya Super Admin yang dapat mengubah identitas usaha.');

        // Validate incoming data
        $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'whatsapp' => ['nullable', 'string', 'regex:/^[0-9]{10,13}$/'],
            'instagram' => 'nullable|string|max:100',
            'facebook' => 'nullable|string|max:100',
            'tiktok' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'teks_tentang_kami' => 'nullable|string',
            'jam_buka' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp harus terdiri dari 10 sampai 13 angka saja.',
        ]);

        $profil = ProfilUsaha::getSingleton();
        $profil->update($request->only([
            'nama_usaha', 'whatsapp', 'instagram', 'facebook', 'tiktok',
            'alamat', 'teks_tentang_kami', 'jam_buka', 'email',
        ]));

        return back()->with('success', 'Profil berhasil disimpan!');
    }
}
