<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;

class PesanPublikController extends Controller
{
    // Menyimpan.
    public function store(Request $request)
    {
        $request->validate([
            'nama_pengirim' => 'required|string|max:255',
            'nomor_wa'      => ['nullable', 'string', 'regex:/^[0-9]{10,13}$/'],
            'email'         => 'nullable|email|max:255',
            'isi_pesan'     => 'required|string|max:2000',
        ], [
            'nomor_wa.regex' => 'Nomor WhatsApp harus terdiri dari 10 sampai 13 angka saja.',
        ]);

        Pesan::create($request->only(['nama_pengirim','nomor_wa','email','isi_pesan']));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pesanan Anda berhasil dikirim ke sistem admin!'
            ]);
        }

        return back()->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.');
    }
}
