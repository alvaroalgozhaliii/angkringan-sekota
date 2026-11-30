@extends('admin.layouts.app')
@section('page-title', 'Pesanan & Pembayaran')
@section('title', 'Pesanan & Pembayaran')

@section('content')
@php
    $bulanOptions = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

<div class="page-header">
    <div>
        <div class="page-title">Pesanan &amp; Pembayaran</div>
        <div class="page-sub">Verifikasi pembayaran, ubah status, dan pantau pesanan pelanggan.</div>
    </div>
</div>

@if(is_string(request('grup')) && \App\Support\OrderStatus::labelGrupAntrean(request('grup')))
    <div class="filter-notice">
        Menampilkan antrian: <strong>{{ \App\Support\OrderStatus::labelGrupAntrean(request('grup')) }}</strong>.
        <a href="{{ route('pegawai.pesanan.index') }}" class="action-link">Hapus filter</a>
    </div>
@endif

<div class="panel">
    <form method="GET" action="{{ route('pegawai.pesanan.index') }}" class="filter-bar" id="filterFormPesanan">
        <div class="filter-field filter-field-search">
            <label class="form-label" for="q">Cari</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nomor / nama / WhatsApp">
        </div>
        <div class="filter-field">
            <label class="form-label" for="bulan">Bulan</label>
            <select id="bulan" name="bulan" class="form-control">
                <option value="">Semua bulan</option>
                @foreach($bulanOptions as $value => $label)
                    <option value="{{ $value }}" {{ (string) request('bulan') === (string) $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label class="form-label" for="tahun">Tahun</label>
            <select id="tahun" name="tahun" class="form-control">
                <option value="">Semua tahun</option>
                @foreach($tahun as $item)
                    <option value="{{ $item }}" {{ (string) request('tahun') === (string) $item ? 'selected' : '' }}>{{ $item }}</option>
                @endforeach
            </select>
        </div>
        @if(is_string(request('grup')) && request('grup') !== '')
            <input type="hidden" name="grup" value="{{ request('grup') }}">
        @endif
        <div class="filter-bar-actions">
            <button type="button" class="btn-sm btn-red" data-filter-modal-open="filterModalPesanan" aria-expanded="false">Filter</button>
        </div>
    </form>
</div>

<div class="filter-modal" id="filterModalPesanan" role="dialog" aria-modal="true" aria-labelledby="filterModalPesananTitle" hidden>
    <div class="filter-modal-box">
        <div class="filter-modal-head">
            <h2 class="filter-modal-title" id="filterModalPesananTitle">Filter lanjutan</h2>
            <button type="button" class="btn-sm btn-white" data-filter-modal-close aria-label="Tutup filter">Tutup</button>
        </div>
        <div class="filter-modal-fields">
            <div class="filter-field">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" form="filterFormPesanan" class="form-control">
                    <option value="">Semua status</option>
                    @foreach(\App\Support\OrderStatus::grupStatus() as $kunci => $statuses)
                        <option value="{{ $kunci }}" {{ request('status') === $kunci ? 'selected' : '' }}>{{ \App\Support\OrderStatus::labelGrupAntrean($kunci) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label class="form-label" for="metode">Metode bayar</label>
                <select id="metode" name="metode" form="filterFormPesanan" class="form-control">
                    <option value="">Semua metode</option>
                    <option value="tunai" {{ request('metode') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="qris" {{ request('metode') === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
            <div class="filter-field">
                <label class="form-label" for="sumber">Sumber</label>
                <select id="sumber" name="sumber" form="filterFormPesanan" class="form-control">
                    <option value="">Semua sumber</option>
                    <option value="website" {{ request('sumber') === 'website' ? 'selected' : '' }}>Online (website)</option>
                    <option value="kasir" {{ request('sumber') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
            </div>
        </div>
        <div class="filter-modal-actions">
            <button type="submit" form="filterFormPesanan" class="btn-sm btn-red">Terapkan</button>
            <a href="{{ route('pegawai.pesanan.index') }}" class="btn-sm btn-white">Reset</a>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-title">Daftar Pesanan ({{ $pesanan->total() }})</div>
    <div class="table-wrap">
        <table class="data-stack">
            <thead>
                <tr><th>Nomor</th><th>Sumber</th><th>Pelanggan</th><th>Waktu</th><th>Metode</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($pesanan as $item)
                    <tr>
                        <td data-label="Nomor"><strong>{{ $item->nomor_transaksi }}</strong></td>
                        <td data-label="Sumber"><span class="badge badge-{{ $item->sumber === 'website' ? 'purple' : 'gray' }}">{{ $item->sumber_label }}</span></td>
                        <td data-label="Pelanggan">
                            {{ $item->nama_pelanggan ?: '-' }}
                            @if($item->no_telepon_pelanggan)<div class="hint">{{ $item->no_telepon_pelanggan }}</div>@endif
                        </td>
                        <td data-label="Waktu">{{ $item->formatted_tanggal_waktu }}</td>
                        <td data-label="Metode">{{ strtoupper($item->metode_pembayaran) }}<div class="hint">{{ $item->metode_pengambilan === 'pengiriman' ? 'Dikirim' : 'Ambil di toko' }}</div></td>
                        <td data-label="Total">{{ $item->formatted_total }}</td>
                        <td data-label="Status"><span class="badge badge-{{ \App\Support\OrderStatus::badge($item->status) }}">{{ $item->status_label }}</span></td>
                        <td data-label="Aksi">
                            <a href="{{ route('pegawai.pesanan.show', $item) }}" class="btn-sm btn-outline-red">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center;color:var(--muted)">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:1rem">{{ $pesanan->links() }}</div>
</div>
@endsection
