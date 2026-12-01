@extends('admin.layouts.app')
@section('page-title', 'Dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Halo, {{ auth()->user()->name }}</h2>
        <div class="page-sub">Ringkasan kondisi Angkringan Sekota hari ini.</div>
    </div>
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-sm btn-white">Lihat website publik</a>
</div>

@include('partials.ringkasan-dashboard', ['ruteAntrian' => 'admin.pesanan.index'])

<div class="panel">
        <h2 class="panel-title">Aktivitas terbaru</h2>
        @forelse($logTerbaru as $log)
            <div style="padding:.55rem 0;border-bottom:1px solid var(--border)">
                <strong style="font-size:.83rem">{{ $log->aksi }}</strong>
                <div class="hint">{{ $log->user_nama }} • {{ $log->modul }} • {{ $log->created_at?->translatedFormat('d M Y, H:i') }}</div>
            </div>
        @empty
            <div class="hint">Belum ada aktivitas tercatat. Buka pesanan untuk melihat aktivitas.</div>
    @endforelse
</div>

<div class="panel" id="pengaturan-qris">
    <h2 class="panel-title">Pengaturan QRIS</h2>
    <p class="hint">Unggah gambar QRIS agar metode QRIS muncul di halaman menu. Tanpa gambar QRIS, pelanggan hanya bisa memilih cash.</p>

    <form method="POST" action="{{ route('admin.dashboard.qris') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="two-col">
            <div>
                <div class="form-group">
                    <label class="form-label" for="qris_nama_merchant">Nama merchant QRIS</label>
                    <input id="qris_nama_merchant" name="qris_nama_merchant" class="form-control" value="{{ old('qris_nama_merchant', $pengaturanTransaksi->qris_nama_merchant) }}" maxlength="100" placeholder="ANGKRINGAN SEKOTA">
                    @error('qris_nama_merchant') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="batas_bayar_menit">Batas waktu bayar QRIS (menit)</label>
                    <input id="batas_bayar_menit" name="batas_bayar_menit" type="number" min="1" max="10080" class="form-control" value="{{ old('batas_bayar_menit', $pengaturanTransaksi->batas_bayar_menit) }}" required>
                    @error('batas_bayar_menit') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div>
                @if($pengaturanTransaksi->qrisUrl())
                    <img src="{{ $pengaturanTransaksi->qrisUrl() }}" alt="QRIS {{ $pengaturanTransaksi->qris_nama_merchant ?: 'Angkringan Sekota' }}" class="qr-preview">
                    <div class="hint">Gambar QRIS saat ini. Unggah file baru untuk menggantinya.</div>
                @else
                    <div class="hint">Belum ada gambar QRIS. Metode QRIS belum tampil di halaman menu.</div>
                @endif
                <div class="form-group">
                    <label class="form-label" for="qris_gambar">Gambar kode QRIS</label>
                    <input id="qris_gambar" name="qris_gambar" type="file" accept="image/jpeg,image/png,image/webp" class="form-control">
                    <div class="hint">JPG, PNG, atau WebP, maksimal 2 MB.</div>
                    @error('qris_gambar') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="btn-row">
            <button type="submit" class="btn-sm btn-red">Simpan QRIS</button>
        </div>
    </form>
</div>
@endsection
