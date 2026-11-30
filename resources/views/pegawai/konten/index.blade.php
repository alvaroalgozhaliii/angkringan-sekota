@extends('admin.layouts.app')
@section('page-title', 'Tampilan Website')
@section('title', 'Tampilan Website')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Tampilan Website</div>
        <div class="page-sub">Perubahan langsung tampil di website publik.</div>
    </div>
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-sm btn-white">Lihat website</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="panel konten-panel">
    <form id="formKonten" method="POST" action="{{ route('pegawai.konten.update') }}">
        @csrf @method('PUT')
    </form>

    <div class="konten-kartu">
        <section class="konten-kartu-item">
            <h2 class="konten-kartu-judul">Beranda</h2>

            <div class="konten-field">
                <label class="form-label" for="judul_beranda">Judul beranda</label>
                <input id="judul_beranda" name="judul_beranda" form="formKonten" class="form-control" value="{{ old('judul_beranda', $profil->judul_beranda) }}" maxlength="255">
                @error('judul_beranda') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="konten-field">
                <label class="form-label" for="deskripsi_beranda">Deskripsi singkat</label>
                <input id="deskripsi_beranda" name="deskripsi_beranda" form="formKonten" class="form-control" value="{{ old('deskripsi_beranda', $profil->deskripsi_beranda) }}" maxlength="1000">
                @error('deskripsi_beranda') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="konten-field">
                <label class="form-label" for="warna_tema">Warna tema</label>
                <input id="warna_tema" name="warna_tema" form="formKonten" type="color" class="form-control" style="width:88px;padding:.25rem" value="{{ old('warna_tema', $profil->warnaTema()) }}">
                @error('warna_tema') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="konten-field">
                <label class="checkbox-row" for="tampilkan_banner">
                    <input id="tampilkan_banner" name="tampilkan_banner" form="formKonten" type="checkbox" value="1" {{ old('tampilkan_banner', $profil->tampilkan_banner) ? 'checked' : '' }}>
                    Tampilkan banner di beranda
                </label>
            </div>

            <div class="konten-field">
                <div class="konten-sub">Banner beranda</div>
                <div class="konten-banner-list">
                    @forelse($profilBanners as $banner)
                        <div class="konten-banner-row">
                            <img src="{{ $banner->gambar_url }}" alt="" class="konten-banner-thumb" width="28" height="28">
                            <div class="konten-banner-meta">
                                <span class="konten-banner-num">#{{ $banner->urutan }}</span>
                                <span class="badge {{ $banner->is_aktif ? 'badge-green' : 'badge-gray' }}">{{ $banner->is_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                            <form method="POST" action="{{ route('pegawai.banner.destroy', $banner) }}" onsubmit="return confirm('Hapus banner ini?')" class="konten-banner-hapus">
                                @csrf @method('DELETE')
                                <button class="action-link del">Hapus</button>
                            </form>
                            <form method="POST" action="{{ route('pegawai.banner.update', $banner) }}" enctype="multipart/form-data" class="konten-banner-form konten-banner-form-mini">
                                @csrf @method('PUT')
                                <div class="form-group">
                                    <label class="form-label" for="gambar-{{ $banner->id }}">Ganti gambar</label>
                                    <input id="gambar-{{ $banner->id }}" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="form-control">
                                    @error('gambar') <div class="field-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="urutan-{{ $banner->id }}">Urutan</label>
                                    <input id="urutan-{{ $banner->id }}" name="urutan" type="number" min="0" max="999" class="form-control" value="{{ old('urutan', $banner->urutan) }}">
                                </div>
                                <label class="checkbox-row" for="is-aktif-{{ $banner->id }}">
                                    <input id="is-aktif-{{ $banner->id }}" type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', $banner->is_aktif) ? 'checked' : '' }}>
                                    Aktif
                                </label>
                                <div class="konten-banner-aksi"><button class="btn-sm btn-red">Simpan</button></div>
                            </form>
                        </div>
                    @empty
                        <p class="hint">Belum ada banner.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('pegawai.banner.store') }}" enctype="multipart/form-data" class="konten-banner-form konten-banner-form-tambah">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="banner-gambar">Gambar banner baru</label>
                        <input id="banner-gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="form-control" required>
                        @error('gambar') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="banner-urutan">Urutan</label>
                        <input id="banner-urutan" name="urutan" type="number" min="0" max="999" class="form-control" value="{{ old('urutan', 0) }}">
                    </div>
                    <label class="checkbox-row" for="banner-aktif">
                        <input id="banner-aktif" type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', true) ? 'checked' : '' }}>
                        Aktif
                    </label>
                    <div class="konten-banner-aksi"><button class="btn-sm btn-red">Tambah banner</button></div>
                </form>
            </div>
        </section>

        <section class="konten-kartu-item">
            <h2 class="konten-kartu-judul">Lokasi &amp; Kontak</h2>

            <div class="konten-field">
                <label class="form-label" for="jam_buka">Jam operasional</label>
                <input id="jam_buka" name="jam_buka" form="formKonten" class="form-control" value="{{ old('jam_buka', $profil->jam_buka) }}" placeholder="17.00 - 23.00 WIB">
                @error('jam_buka') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="konten-field">
                <label class="form-label" for="alamat">Alamat</label>
                <input id="alamat" name="alamat" form="formKonten" class="form-control" value="{{ old('alamat', $profil->alamat) }}">
                @error('alamat') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="konten-field">
                <label class="form-label" for="maps_link">Tautan Google Maps</label>
                <input id="maps_link" name="maps_link" form="formKonten" type="url" class="form-control" value="{{ old('maps_link', $profil->maps_link) }}" placeholder="https://maps.app.goo.gl/...">
                @error('maps_link') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="konten-field">
                <label class="form-label" for="instagram">Instagram</label>
                <input id="instagram" name="instagram" form="formKonten" class="form-control" value="{{ old('instagram', $profil->instagram) }}">
            </div>

            <div class="konten-field">
                <label class="form-label" for="facebook">Facebook</label>
                <input id="facebook" name="facebook" form="formKonten" class="form-control" value="{{ old('facebook', $profil->facebook) }}">
            </div>

            <div class="konten-field">
                <label class="form-label" for="tiktok">TikTok</label>
                <input id="tiktok" name="tiktok" form="formKonten" class="form-control" value="{{ old('tiktok', $profil->tiktok) }}">
            </div>
        </section>
    </div>

    <div class="konten-aksi">
        <button type="submit" form="formKonten" class="btn-sm btn-lg btn-red">Simpan perubahan</button>
    </div>
</div>
@endsection
