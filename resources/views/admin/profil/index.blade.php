@extends('admin.layouts.app')

@section('page-title', 'Profil Usaha')
@section('title', 'Profil UMKM')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Profil Usaha</div>
        <div class="page-sub">Perbarui identitas dan kontak yang tampil di web Profil UMKM.</div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="panel">
    <form action="{{ route('admin.profil.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="two-col">
            <div class="form-group">
                <label class="form-label" for="nama_usaha">Nama Usaha</label>
                <input type="text" class="form-control" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha', $profil->nama_usaha) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $profil->email) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="whatsapp">WhatsApp</label>
                <input type="tel" inputmode="numeric" class="form-control" id="whatsapp" name="whatsapp" minlength="10" maxlength="13" pattern="[0-9]{10,13}" placeholder="081234567890" oninput="this.value=this.value.replace(/\D/g,'').slice(0,13)" value="{{ old('whatsapp', $profil->whatsapp) }}">
                @error('whatsapp') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="instagram">Instagram</label>
                <input type="text" class="form-control" id="instagram" name="instagram" value="{{ old('instagram', $profil->instagram) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="facebook">Facebook</label>
                <input type="text" class="form-control" id="facebook" name="facebook" value="{{ old('facebook', $profil->facebook) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="tiktok">TikTok</label>
                <input type="text" class="form-control" id="tiktok" name="tiktok" value="{{ old('tiktok', $profil->tiktok) }}" placeholder="@angkringan.sekota">
            </div>
        </div>

        <div class="divider"></div>

        <div class="form-group">
            <label class="form-label" for="alamat">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="2">{{ old('alamat', $profil->alamat) }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label" for="teks_tentang_kami">Tentang Kami</label>
            <textarea class="form-control" id="teks_tentang_kami" name="teks_tentang_kami" rows="4">{{ old('teks_tentang_kami', $profil->teks_tentang_kami) }}</textarea>
        </div>

        <div class="divider"></div>

        <div class="form-group">
            <label class="form-label" for="jam_buka">Jam Buka</label>
            <input type="text" class="form-control" id="jam_buka" name="jam_buka" value="{{ old('jam_buka', $profil->jam_buka) }}">
        </div>

        <button type="submit" class="btn-sm btn-lg btn-red">Simpan Perubahan</button>
    </form>
</div>
@endsection
