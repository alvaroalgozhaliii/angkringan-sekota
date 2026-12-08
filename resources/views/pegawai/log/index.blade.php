@extends('admin.layouts.app')
@section('page-title', 'Log Aktivitas')
@section('title', 'Log Aktivitas')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Log Aktivitas</div>
        <div class="page-sub">Catatan siapa melakukan apa, data sebelum/sesudah, dan waktu kejadian.</div>
    </div>
</div>

@php
    $roleOptions = [
        'super_admin' => 'Super Admin',
        'pegawai' => 'Pegawai',
        'sistem' => 'Sistem',
        'owner' => 'Owner',
    ];
    $bulanOptions = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    // Menangani fungsi pembantu pada bagian ini.
    $formatLogValue = function ($value, $key = null) {
        if ($key === 'status' && is_string($value)) {
            return \App\Support\OrderStatus::label($value);
        }

        return is_scalar($value) || $value === null ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE);
    };
@endphp

<div class="panel">
    <form method="GET" action="{{ route($ruteLog) }}" class="filter-bar" id="filterFormLog">
        <div class="filter-field filter-field-search">
            <label class="form-label" for="q">Cari log</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Aksi, modul, nama, atau data">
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
        <div class="filter-bar-actions">
            <button type="button" class="btn-sm btn-red" data-filter-modal-open="filterModalLog" aria-expanded="false">Filter</button>
        </div>
    </form>
</div>

<div class="filter-modal" id="filterModalLog" role="dialog" aria-modal="true" aria-labelledby="filterModalLogTitle" hidden>
    <div class="filter-modal-box">
        <div class="filter-modal-head">
            <h2 class="filter-modal-title" id="filterModalLogTitle">Filter lanjutan</h2>
            <button type="button" class="btn-sm btn-white" data-filter-modal-close aria-label="Tutup filter">Tutup</button>
        </div>
        <div class="filter-modal-fields">
            <div class="filter-field">
                <label class="form-label" for="role">Role</label>
                <select id="role" name="role" form="filterFormLog" class="form-control">
                    <option value="">Semua role</option>
                    @foreach($roleOptions as $value => $label)
                        <option value="{{ $value }}" {{ request('role') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label class="form-label" for="modul">Modul</label>
                <select id="modul" name="modul" form="filterFormLog" class="form-control">
                    <option value="">Semua modul</option>
                    @foreach($modul as $item)
                        <option value="{{ $item }}" {{ request('modul') === $item ? 'selected' : '' }}>{{ $item }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="filter-modal-actions">
            <button type="submit" form="filterFormLog" class="btn-sm btn-red">Terapkan</button>
            @if(request()->hasAny(['q', 'role', 'modul', 'bulan', 'tahun']))
                <a href="{{ route($ruteLog) }}" class="btn-sm btn-white">Atur ulang</a>
            @endif
        </div>
    </div>
</div>

<div class="filter-modal log-detail-modal" id="logDetailModal" role="dialog" aria-modal="true" aria-labelledby="logDetailTitle" hidden>
    <div class="filter-modal-box">
        <div class="filter-modal-head">
            <h2 class="filter-modal-title" id="logDetailTitle">Detail aktivitas</h2>
            <button type="button" class="btn-sm btn-white" data-log-detail-close aria-label="Tutup detail">Tutup</button>
        </div>
        <div class="log-detail-body" id="logDetailBody"></div>
        <div class="filter-modal-actions">
            <button type="button" class="btn-sm btn-red" data-log-detail-close>Tutup</button>
        </div>
    </div>
</div>

<div class="panel">
    <div class="table-wrap">
        <table class="data-stack log-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Oleh</th>
                    <th>Modul</th>
                    <th>Aksi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    @php
                        $detailLog = [
                            'waktu' => $log->created_at?->translatedFormat('d M Y, H:i') ?? '-',
                            'oleh' => $log->user_nama.' ('.$log->roleLabel().')',
                            'modul' => $log->modul,
                            'aksi' => $log->aksi,
                            'keterangan' => $log->ringkasanPerubahan(),
                            'sebelum' => [],
                            'sesudah' => [],
                        ];
                        foreach (['sebelum' => $log->data_sebelum, 'sesudah' => $log->data_sesudah] as $label => $payload) {
                            if (is_array($payload)) {
                                foreach ($payload as $key => $value) {
                                    $detailLog[$label][] = ['label' => (string) $key, 'value' => $formatLogValue($value, $key)];
                                }
                            } elseif ($payload) {
                                $detailLog[$label][] = ['label' => ucfirst($label), 'value' => $formatLogValue($payload)];
                            }
                        }
                    @endphp
                    <tr>
                        <td data-label="Waktu" class="log-waktu">{{ $log->created_at?->translatedFormat('d M, H:i') }}</td>
                        <td data-label="Oleh">
                            <span class="log-actor">{{ $log->user_nama }}</span>
                            <span class="log-role">({{ $log->roleLabel() }})</span>
                        </td>
                        <td data-label="Modul">{{ $log->modul }}</td>
                        <td data-label="Aksi"><strong>{{ $log->aksi }}</strong></td>
                        <td data-label="Keterangan">
                            <button type="button" class="btn-sm btn-white log-detail-trigger" data-log-detail-trigger data-log-detail="{{ json_encode($detailLog, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}" aria-haspopup="dialog" aria-controls="logDetailModal" aria-expanded="false" aria-label="Lihat detail log {{ $log->id }}">Detail</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--muted)">Belum ada aktivitas yang cocok dengan filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:1rem">{{ $logs->links() }}</div>
</div>
@endsection
