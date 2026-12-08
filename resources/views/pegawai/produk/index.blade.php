@extends('admin.layouts.app')
@section('page-title', 'Produk & Stok')
@section('title', 'Produk & Stok')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Produk &amp; Stok</div>
        <div class="page-sub">Kelola menu, gambar, stok, status menu, dan tanda Best Seller.</div>
    </div>
</div>

<div class="panel" id="filterProduk">
    <form method="GET" action="{{ route('pegawai.produk.index') }}" class="filter-grid">
        <div class="form-group">
            <label class="form-label">Cari</label>
            <input name="q" class="form-control" value="{{ request('q') }}" placeholder="Nama atau kategori">
        </div>
        <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-control">
                <option value="">Semua kategori</option>
                @foreach(['Makanan', 'Minuman', 'Camilan'] as $kat)
                    <option value="{{ $kat }}" {{ strcasecmp((string) request('kategori'), $kat) === 0 ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="">Semua status</option>
                @foreach(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $status => $label)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Stok</label>
            <label class="produk-check">
                <input type="checkbox" name="stok_menipis" value="1" {{ request('stok_menipis') ? 'checked' : '' }}>
                <span>Stok ≤ 5</span>
            </label>
        </div>
        <div class="filter-grid-actions">
            <button class="btn-sm btn-red">Filter</button>
            <a href="{{ route('pegawai.produk.index') }}" class="btn-sm btn-white">Reset</a>
        </div>
    </form>
</div>

<div class="panel" id="daftarProduk">
    <div class="panel-title">Daftar Produk ({{ $produk->total() }})</div>
    <div class="table-wrap">
        <table class="data-stack produk-table">
            <thead>
                <tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($produk as $item)
                    <tr>
                        <td data-label="Gambar"><img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="thumb"></td>
                        <td data-label="Nama">
                            <strong>{{ $item->nama }}</strong>
                            @if($item->is_best_seller)<div class="hint">Best Seller</div>@endif
                        </td>
                        <td data-label="Kategori">{{ $item->kategori }}</td>
                        <td data-label="Harga">{{ $item->harga_format }}</td>
                        <td data-label="Stok">
                            <form method="POST" action="{{ route('pegawai.produk.stok', $item) }}" class="produk-stok-form">
                                @csrf @method('PATCH')
                                <input type="number" name="stok" min="0" value="{{ $item->stok }}" class="form-control produk-stok-input" aria-label="Stok {{ $item->nama }}">
                                <button class="btn-sm">Set</button>
                            </form>
                        </td>
                        <td data-label="Status"><span class="badge {{ $item->status === 'aktif' ? 'badge-green' : 'badge-gray' }}">{{ $item->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td data-label="Aksi">
                            @php
                                $dataEdit = [
                                    'id' => $item->id,
                                    'action' => route('pegawai.produk.update', $item),
                                    'nama' => $item->nama,
                                    'kategori' => $item->kategori,
                                    'harga' => $item->harga,
                                    'stok' => $item->stok,
                                    'status' => $item->status === 'nonaktif' ? 'nonaktif' : 'aktif',
                                    'best_seller' => (bool) $item->is_best_seller,
                                    'deskripsi' => $item->deskripsi,
                                    'gambar' => $item->gambar_url,
                                ];
                            @endphp
                            <div class="produk-row-actions">
                                <button type="button" class="action-link" data-produk-edit='{{ json_encode($dataEdit, JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_TAG | JSON_HEX_QUOT) }}' aria-controls="produkEditModal" aria-expanded="false" aria-label="Ubah {{ $item->nama }}">Ubah</button>
                                <form method="POST" action="{{ route('pegawai.produk.destroy', $item) }}" data-produk-hapus-form>
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-link del" data-produk-hapus='{{ json_encode(['nama' => $item->nama, 'kategori' => $item->kategori, 'harga' => $item->harga_format, 'gambar' => $item->gambar_url], JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_TAG | JSON_HEX_QUOT) }}' aria-haspopup="dialog" aria-controls="produkHapusModal" aria-expanded="false" aria-label="Hapus {{ $item->nama }}">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted)">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:1rem">{{ $produk->links() }}</div>
</div>

<div class="panel" id="panelTambahProduk">
    <div class="panel-title">Tambah Produk Baru</div>
    <form method="POST" action="{{ route('pegawai.produk.store') }}" enctype="multipart/form-data" id="formTambahProduk">
        @csrf
        <input type="hidden" name="form_sumber" value="tambah">
        @include('pegawai.produk._form', ['produk' => null, 'prefix' => 'tambah_', 'editMode' => false])
        <div class="produk-form-actions">
            <button type="submit" class="btn-sm btn-lg btn-red">Simpan produk</button>
        </div>
    </form>
</div>

<div id="produkEditModal" class="filter-modal produk-edit-modal" hidden role="dialog" aria-modal="true" aria-labelledby="produkEditTitle" data-buka-error="{{ old('form_sumber') === 'edit' && $errors->any() ? '1' : '0' }}">
    <div class="filter-modal-box">
        <div class="filter-modal-head">
            <h2 class="filter-modal-title" id="produkEditTitle">Ubah produk</h2>
            <button type="button" class="btn-sm btn-white" data-produk-edit-close aria-label="Tutup panel ubah produk">Tutup</button>
        </div>
        <form method="POST" action="{{ old('edit_produk_id') ? route('pegawai.produk.update', old('edit_produk_id')) : '#' }}" enctype="multipart/form-data" id="produkEditForm">
            @csrf @method('PUT')
            <input type="hidden" name="form_sumber" value="edit">
            <input type="hidden" name="edit_produk_id" value="{{ old('edit_produk_id') }}">
            <div class="filter-modal-fields">
                @include('pegawai.produk._form', ['produk' => null, 'prefix' => 'edit_', 'editMode' => true])
            </div>
            <div class="filter-modal-actions">
                <button type="submit" class="btn-sm btn-red">Simpan perubahan</button>
                <button type="button" class="btn-sm btn-white" data-produk-edit-close>Batal</button>
            </div>
        </form>
    </div>
</div>

<div id="produkHapusModal" class="filter-modal produk-hapus-modal" hidden role="dialog" aria-modal="true" aria-labelledby="produkHapusTitle" aria-describedby="produkHapusDesc">
    <div class="filter-modal-box">
        <div class="produk-hapus-head">
            <div class="produk-hapus-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18"/>
                    <path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6"/>
                    <path d="M14 11v6"/>
                </svg>
            </div>
            <div class="produk-hapus-heading">
                <h2 class="filter-modal-title" id="produkHapusTitle">Hapus produk</h2>
                <p class="produk-hapus-desc" id="produkHapusDesc">Produk yang dihapus tidak lagi tampil di daftar menu.</p>
            </div>
            <button type="button" class="btn-sm btn-white produk-hapus-close" data-produk-hapus-close aria-label="Tutup konfirmasi hapus">Tutup</button>
        </div>

        <div class="produk-hapus-preview">
            <img id="produkHapusGambar" class="produk-hapus-thumb" src="" alt="" width="48" height="48" hidden>
            <div class="produk-hapus-info">
                <strong class="produk-hapus-nama" id="produkHapusNama"></strong>
                <span class="produk-hapus-meta" id="produkHapusMeta"></span>
            </div>
        </div>

        <div class="filter-modal-actions produk-hapus-actions">
            <button type="button" class="btn-sm btn-white" data-produk-hapus-close>Batal</button>
            <button type="button" class="btn-sm btn-red" id="produkHapusConfirm">Hapus produk</button>
        </div>
    </div>
</div>
@endsection
