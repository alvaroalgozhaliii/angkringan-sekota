@extends('admin.layouts.app')
@section('page-title', 'Kasir')
@section('title', 'Kasir')

@section('content')
@php
    $itemsLama = [];
    if (old('items')) {
        $decoded = json_decode((string) old('items'), true);
        if (is_array($decoded)) {
            foreach ($decoded as $item) {
                $id = (int) ($item['id'] ?? 0);
                $qty = (int) ($item['qty'] ?? 0);
                if ($id > 0 && $qty > 0) {
                    $itemsLama[$id] = $qty;
                }
            }
        }
    }
@endphp

<div class="page-header">
    <div>
        <div class="page-title">Kasir</div>
        <div class="page-sub">Ketuk menu yang dipesan pengunjung, lalu simpan pesanan kasir.</div>
    </div>
    <a href="{{ route('pegawai.pesanan.index') }}" class="btn-sm btn-white">Lihat pesanan</a>
</div>

<form method="POST" action="{{ route('pegawai.kasir.store') }}" id="form-kasir" novalidate>
    @csrf
    <input type="hidden" name="items" id="items" value="{{ old('items') }}">

    <div class="panel kasir-panel">
        <div class="kasir-toolbar">
            <div class="kasir-search">
                <label class="form-label" for="cari-menu">Cari menu</label>
                <input id="cari-menu" type="search" class="form-control" placeholder="Nama menu..." autocomplete="off">
            </div>
            <div class="kasir-toolbar-meta">
                <span id="jumlah-menu" aria-live="polite" class="kasir-count">Menampilkan {{ $produk->count() }} menu</span>
                <button type="button" id="kosongkan-cari" class="btn-sm btn-white" hidden>Kosongkan</button>
            </div>
        </div>

        <div class="kasir-cat-tabs" id="kasir-cat-tabs" role="group" aria-label="Filter kategori menu">
            <button type="button" class="kasir-cat-btn active" data-kategori="semua" aria-pressed="true">Semua Menu</button>
            <button type="button" class="kasir-cat-btn" data-kategori="makanan" aria-pressed="false">Makanan</button>
            <button type="button" class="kasir-cat-btn" data-kategori="minuman" aria-pressed="false">Minuman</button>
            <button type="button" class="kasir-cat-btn" data-kategori="camilan" aria-pressed="false">Camilan</button>
        </div>

        @if($produk->isEmpty())
            <div class="kasir-empty">
                <strong>Belum ada menu aktif.</strong>
                <span>Tambahkan produk di halaman Produk agar bisa dipilih di kasir.</span>
            </div>
        @else
            <div class="kasir-grid" id="kasir-grid">
                @foreach($produk as $item)
                    @php
                        $habis = (int) $item->stok < 1;
                        $qtyAwal = $itemsLama[$item->id] ?? 0;
                        if ($qtyAwal > (int) $item->stok) {
                            $qtyAwal = (int) $item->stok;
                        }
                    @endphp
                    <div
                        class="menu-tile {{ $habis ? 'is-out' : '' }} {{ $item->is_best_seller && ! $habis ? 'is-best' : '' }}"
                        data-menu
                        data-id="{{ $item->id }}"
                        data-nama="{{ strtolower($item->nama) }}"
                        data-kategori="{{ strtolower(trim((string) ($item->kategori ?? 'makanan'))) }}"
                        data-harga="{{ (float) $item->harga }}"
                        data-stok="{{ (int) $item->stok }}"
                        data-qty-awal="{{ $qtyAwal }}"
                        role="button"
                        tabindex="{{ $habis ? '-1' : '0' }}"
                        aria-disabled="{{ $habis ? 'true' : 'false' }}"
                        aria-label="{{ $habis ? $item->nama.', stok habis' : 'Tambah '.$item->nama }}"
                    >
                        <div class="menu-tile-thumb">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" loading="lazy" onerror="this.onerror=null;this.classList.add('img-fallback');">
                            @if($item->is_best_seller)
                                <span class="menu-tile-best">Terlaris</span>
                            @endif
                        </div>
                        <div class="menu-tile-content">
                            <span class="menu-tile-nama">{{ $item->nama }}</span>
                            <div class="menu-tile-bawah">
                                <span class="menu-tile-harga">{{ $item->harga_format }}</span>
                                <span class="menu-tile-stok">{{ $habis ? 'Stok habis' : 'Stok '.$item->stok }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="kasir-no-result" id="kasir-no-result" hidden>
                <strong>Tidak ada menu yang cocok.</strong>
                <span>Hapus kata kunci pencarian untuk melihat semua menu.</span>
            </div>
        @endif
    </div>

    <div id="cartBar" class="cart-bar" hidden>
        <div class="cart-bar-content">
            <div class="cart-bar-info" data-buka-cart>
                <strong id="cartItemCount">0 Menu Dipilih</strong>
                <span id="cartTotalPrice" class="cart-total-price">Rp0</span>
            </div>
            <button type="button" class="btn-cart-view" data-buka-cart aria-controls="orderModal" aria-expanded="false">
                Lihat Pesanan (<span id="cartBadgeCount">0</span>)
            </button>
        </div>
    </div>

    <div id="orderModal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle" aria-hidden="true">
        <div class="modal-box">
            <div class="modal-header">
                <div class="modal-title" id="orderModalTitle">Pesanan Makanan &amp; Minuman</div>
                <button type="button" class="btn-close-modal" id="tutup-order" aria-label="Tutup pesanan">Tutup</button>
            </div>

            <div class="modal-body">
                <div id="orderItemsContainer" class="order-items-list"></div>
                <p id="orderKosong" class="order-empty-state" hidden>Belum ada menu dipilih. Ketuk menu di halaman kasir untuk menambah.</p>

                <div class="order-summary-box">
                    <div class="summary-row">
                        <span>Total Item:</span>
                        <strong id="modalTotalItems">0 porsi</strong>
                    </div>
                    <div class="summary-row total-highlight">
                        <span>Total Pembayaran:</span>
                        <strong id="modalTotalPrice">Rp0</strong>
                    </div>
                </div>

                <div class="order-form-box">
                    <h5 class="order-form-title">Data Pemesan</h5>
                    <div class="order-form-group">
                        <label for="nama_pelanggan">Nama pelanggan <span class="wajib">*</span></label>
                        <input id="nama_pelanggan" name="nama_pelanggan" class="order-input" value="{{ old('nama_pelanggan') }}" maxlength="100" placeholder="Nama pelanggan" autocomplete="name" required>
                        @error('nama_pelanggan') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="order-form-group">
                        <label for="nomor_wa">Nomor WhatsApp <span class="wajib">*</span></label>
                        <input id="nomor_wa" name="nomor_wa" type="tel" inputmode="numeric" class="order-input" value="{{ old('nomor_wa') }}" minlength="10" maxlength="13" pattern="[0-9]{10,13}" placeholder="081234567890" autocomplete="tel" required>
                        @error('nomor_wa') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="order-form-group">
                        <label for="metode_pembayaran">Metode pembayaran</label>
                        <select id="metode_pembayaran" name="metode_pembayaran" class="order-input" required>
                            <option value="tunai" {{ old('metode_pembayaran', 'tunai') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="qris" {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}>QRIS</option>
                        </select>
                        @error('metode_pembayaran') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="order-form-group">
                        <label for="uang_diterima">Uang diterima (Rp)</label>
                        <input id="uang_diterima" name="uang_diterima" type="number" min="0" step="1" class="order-input" value="{{ old('uang_diterima') }}" required>
                        <div class="hint">Untuk QRIS, nominal otomatis sama dengan total belanja.</div>
                        @error('uang_diterima') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="order-form-group">
                        <label for="catatan">Catatan (opsional)</label>
                        <textarea id="catatan" name="catatan" class="order-input" rows="2" maxlength="500">{{ old('catatan') }}</textarea>
                    </div>
                    <div id="orderStatusMsg" class="input-error-msg" role="alert" hidden></div>
                    @error('items') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-order-system" id="simpan-kasir">Simpan ke Kasir</button>
                <button type="button" class="btn-order-clear" id="kosongkan-pesanan">Kosongkan</button>
            </div>
        </div>
    </div>

    <div id="confirmDialog" class="confirm-overlay" role="dialog" aria-modal="true" aria-labelledby="confirmJudul" aria-hidden="true">
        <div class="confirm-box">
            <h4 class="confirm-title" id="confirmJudul">Kosongkan Pesanan?</h4>
            <p class="confirm-desc">Semua menu yang sudah dipilih akan dihapus dari daftar pesanan.</p>
            <div class="confirm-actions">
                <button type="button" class="btn-confirm-cancel" id="batal-kosongkan">Batal</button>
                <button type="button" class="btn-confirm-ok" id="yakinkan-kosongkan">Ya, Kosongkan</button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('styles')
<style>
    .kasir-panel{padding:1rem;margin-bottom:6rem}
    .page-header .btn-sm,.kasir-toolbar .btn-sm,.modal-header .btn-sm{min-height:44px}
    .kasir-toolbar{display:flex;align-items:end;justify-content:space-between;gap:1rem;margin-bottom:.75rem}
    .kasir-search{flex:1 1 320px;max-width:420px}
    .kasir-toolbar-meta{display:flex;align-items:center;gap:.75rem;padding-bottom:.15rem}
    .kasir-count{font-size:.78rem;color:var(--muted)}
    #kosongkan-cari[hidden]{display:none}

    .kasir-cat-tabs{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));align-items:center;gap:.5rem;padding-bottom:.5rem;margin-bottom:1.15rem}
    .kasir-cat-tabs::-webkit-scrollbar{display:none}
    .kasir-cat-btn{padding:.45rem .65rem;border-radius:999px;border:1.5px solid var(--border);background:var(--white);color:var(--text);font-size:.82rem;font-weight:600;cursor:pointer;white-space:normal;min-height:44px;display:inline-flex;align-items:center;justify-content:center;text-align:center}
    .kasir-cat-btn:hover{border-color:var(--red);color:var(--red);background:#FEF2F2}
    .kasir-cat-btn.active{background:var(--red);border-color:var(--red);color:#fff;box-shadow:0 2px 8px rgba(200,16,46,.25)}
    .kasir-cat-btn:focus-visible{outline:2px solid var(--red);outline-offset:2px}

    .kasir-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(165px,1fr));gap:.85rem}
    .menu-tile{display:flex;flex-direction:column;align-items:stretch;text-align:left;background:var(--white);border:1.5px solid var(--border);border-radius:12px;overflow:hidden;padding:0;color:var(--text);cursor:pointer;position:relative}
    .menu-tile[hidden]{display:none}
    .menu-tile:hover:not(.is-out){border-color:var(--red);background:#FEF2F2}
    .menu-tile:focus-visible{outline:2px solid var(--red);outline-offset:2px}
    .menu-tile.is-best{border-top:3.5px solid var(--red)}
    .menu-tile.is-selected{border-color:var(--red);box-shadow:0 0 0 2px var(--red);background:#FFF5F5}
    .menu-tile.is-out{background:#F9FAFB;border-color:var(--border);cursor:not-allowed}
    .menu-tile.is-out img{filter:grayscale(90%);opacity:.65}

    .menu-tile-thumb{position:relative;width:100%;aspect-ratio:4/3;background:#F3F4F6;overflow:hidden}
    .menu-tile-thumb img{width:100%;height:100%;object-fit:cover;display:block}
    .menu-tile-best{position:absolute;top:7px;left:7px;font-size:.65rem;font-weight:700;color:#fff;background:var(--red);border-radius:4px;padding:2px 6px;box-shadow:0 2px 4px rgba(0,0,0,.25);z-index:2}
    .menu-tile-badge{position:absolute;top:7px;right:7px;z-index:3;min-width:28px;min-height:28px;padding:3px 8px;border:1.5px solid #fff;border-radius:14px;background:var(--red);color:#fff;font-size:.78rem;font-weight:800;line-height:1;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,.3);touch-action:manipulation}
    .menu-tile-badge::after{content:"";position:absolute;inset:-8px;border-radius:999px}
    .menu-tile-badge:hover{background:var(--red-dark)}
    .menu-tile-badge:focus-visible{outline:2px solid var(--red-dark);outline-offset:2px}
    .menu-tile.is-out .menu-tile-best{background:#4B5563;color:#F9FAFB}

    .menu-tile-content{padding:.75rem;display:flex;flex-direction:column;flex:1;justify-content:space-between;gap:.4rem}
    .menu-tile-nama{font-size:.88rem;font-weight:700;line-height:1.35;color:var(--text);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .menu-tile-bawah{display:flex;align-items:baseline;justify-content:space-between;gap:.4rem;margin-top:auto}
    .menu-tile-harga{font-size:.84rem;font-weight:700;color:var(--red)}
    .menu-tile-stok{font-size:.72rem;color:var(--muted);white-space:nowrap}
    .menu-tile.is-out .menu-tile-stok{color:#DC2626;font-weight:600}

    .kasir-empty,.kasir-no-result{display:flex;flex-direction:column;gap:.3rem;padding:2rem 1rem;text-align:center;color:var(--muted);font-size:.85rem}
    .kasir-no-result[hidden]{display:none}
    .kasir-empty strong,.kasir-no-result strong{color:var(--text)}
    .content:has(.cart-bar){padding-bottom:6rem}

    .cart-bar{position:fixed;left:var(--sidebar-w,220px);right:0;bottom:calc(clamp(.6rem,2vw,1.25rem) + env(safe-area-inset-bottom));z-index:45;display:flex;justify-content:center;pointer-events:none}
    .cart-bar[hidden]{display:none}
    .cart-bar-content{pointer-events:auto;width:calc(100% - clamp(1rem,4vw,2.5rem));max-width:480px;display:flex;align-items:center;justify-content:space-between;gap:1rem;background:var(--red);color:var(--white);padding:clamp(.55rem,2vw,.75rem) clamp(.75rem,2.5vw,1.25rem);border-radius:50px;box-shadow:0 10px 32px rgba(0,0,0,.3)}
    .cart-bar-info{display:flex;flex-direction:column;gap:.1rem;min-width:0;flex:1 1 9rem;cursor:pointer}
    .cart-bar-info strong{font-size:.86rem;font-weight:700;line-height:1.2}
    .cart-total-price{font-size:.76rem;color:rgba(255,255,255,.85)}
    .btn-cart-view{background:var(--white);color:var(--red);border:none;padding:.5rem clamp(.8rem,2.5vw,1.1rem);min-height:44px;border-radius:30px;font-weight:700;font-size:.8rem;cursor:pointer;white-space:nowrap;box-shadow:0 3px 10px rgba(0,0,0,.15)}
    .btn-cart-view:hover{background:#FFF0F2}
    .btn-cart-view:focus-visible,.cart-bar-info:focus-visible{outline:2px solid #fff;outline-offset:2px}

    .modal-overlay{position:fixed;inset:0;background:rgba(31,41,55,.55);z-index:2000;display:flex;align-items:center;justify-content:center;padding:1rem;opacity:0;visibility:hidden;transition:opacity .2s,visibility .2s}
    .modal-overlay.open{opacity:1;visibility:visible}
    .modal-box{background:var(--white);border-radius:20px;width:100%;max-width:min(100%,560px);max-height:min(92dvh,780px);display:flex;flex-direction:column;overflow:hidden;box-shadow:0 25px 60px rgba(31,41,55,.3)}
    .modal-header{padding:1rem 1.25rem;background:#FFF5F6;border-bottom:1.5px solid #FEE2E2;display:flex;align-items:center;justify-content:space-between;gap:1rem}
    .modal-title{font-size:1rem;font-weight:800;color:var(--red)}
    .btn-close-modal{min-width:44px;min-height:44px;padding:0 .85rem;border:1.5px solid var(--border);border-radius:8px;background:var(--white);color:var(--text);font-size:.8rem;font-weight:700;cursor:pointer}
    .btn-close-modal:hover{border-color:var(--red);color:var(--red);background:#FEF2F2}
    .modal-body{padding:1rem 1.15rem;overflow-y:auto;flex:1}

    .order-items-list{display:flex;flex-direction:column;gap:.65rem;margin-bottom:1rem}
    .order-item-row{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;padding:.65rem .85rem;background:var(--gray-100);border:1px solid var(--border);border-radius:12px;gap:.75rem}
    .order-item-info{flex:1;min-width:0}
    .order-item-name{font-size:.86rem;font-weight:700;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .order-item-price{font-size:.75rem;color:var(--muted)}
    .order-qty-control{display:flex;align-items:center;gap:.4rem}
    .btn-qty{width:44px;height:44px;border-radius:8px;border:1px solid var(--border);background:var(--white);color:var(--text);font-weight:700;font-size:.95rem;cursor:pointer;display:inline-flex;align-items:center;justify-content:center}
    .btn-qty:hover:not(:disabled){background:var(--red);border-color:var(--red);color:#fff}
    .btn-qty:disabled{color:#9CA3AF;background:var(--gray-100);cursor:not-allowed}
    .order-qty-val{font-size:.86rem;font-weight:700;min-width:24px;text-align:center}
    .order-item-subtotal{font-size:.85rem;font-weight:700;color:var(--red);text-align:right}
    .btn-del-item{min-width:44px;min-height:44px;border:0;background:none;color:var(--red);font-size:.78rem;font-weight:700;cursor:pointer}
    .btn-del-item:hover{background:#FEE2E2;border-radius:6px}
    .order-empty-state{text-align:center;padding:1.5rem 1rem;color:var(--muted);font-size:.85rem}
    .order-summary-box{background:#FFF7F8;border:1.5px solid #FEE2E2;border-radius:12px;padding:.85rem 1rem;margin-bottom:1.15rem}
    .summary-row{display:flex;justify-content:space-between;align-items:center;font-size:.82rem;color:var(--muted);margin-bottom:.35rem}
    .summary-row.total-highlight{font-size:.92rem;color:var(--text);font-weight:800;border-top:1px dashed #FECACA;padding-top:.5rem;margin-top:.5rem;margin-bottom:0}
    .summary-row.total-highlight strong{color:var(--red);font-size:1.1rem}

    .order-form-box{border-top:1px solid var(--border);padding-top:1rem}
    .order-form-title{font-size:.9rem;font-weight:700;color:var(--red);margin-bottom:.85rem}
    .order-form-group{margin-bottom:.85rem}
    .order-form-group label{display:block;margin-bottom:.35rem;font-size:.8rem;font-weight:600}
    .wajib{color:#DC2626}
    .order-input{width:100%;padding:.6rem .85rem;border:1.5px solid var(--field-border);border-radius:8px;font-size:.88rem;font-family:'Poppins',sans-serif;color:var(--text);background:#fff}
    .order-input:focus{outline:none;border-color:var(--red);box-shadow:0 0 0 3px rgba(200,16,46,.08)}
    .input-error-msg{font-size:.78rem;color:#991B1B;margin-top:.4rem}

    .modal-footer{padding:1rem 1.15rem;border-top:1px solid var(--border);background:var(--gray-100);display:flex;gap:.75rem}
    .btn-order-system{flex:1;min-height:48px;border:0;border-radius:8px;background:var(--red);color:#fff;font-weight:700;font-size:.85rem;cursor:pointer}
    .btn-order-clear{min-width:44px;min-height:48px;padding:0 1rem;border:1.5px solid var(--border);border-radius:8px;background:var(--white);color:var(--text);font-weight:600;font-size:.8rem;cursor:pointer}
    .btn-order-system:hover{background:var(--red-dark)}
    .btn-order-clear:hover{border-color:var(--red);color:var(--red)}
    .btn-order-system:focus-visible,.btn-order-clear:focus-visible,.btn-del-item:focus-visible,.btn-qty:focus-visible{outline:2px solid var(--red);outline-offset:2px}

    .confirm-overlay{position:fixed;inset:0;background:rgba(31,41,55,.55);z-index:2100;display:flex;align-items:center;justify-content:center;padding:1rem;opacity:0;visibility:hidden;transition:opacity .2s,visibility .2s}
    .confirm-overlay.open{opacity:1;visibility:visible}
    .confirm-box{background:var(--white);border-radius:14px;width:100%;max-width:400px;padding:1.25rem;box-shadow:0 20px 50px rgba(31,41,55,.3)}
    .confirm-title{font-size:1rem;font-weight:700;color:var(--text);margin-bottom:.5rem}
    .confirm-desc{font-size:.85rem;color:var(--muted);line-height:1.5}
    .confirm-actions{display:flex;gap:.75rem;margin-top:1.25rem}
    .btn-confirm-cancel,.btn-confirm-ok{flex:1;min-height:44px;border-radius:8px;font-size:.82rem;font-weight:700;cursor:pointer}
    .btn-confirm-cancel{border:1.5px solid var(--border);background:var(--white);color:var(--text)}
    .btn-confirm-ok{border:0;background:var(--red);color:#fff}

    @media(max-width:900px){
        .cart-bar{left:0}
        .modal-box{max-width:min(100%,640px)}
    }
    @media(max-width:600px){
        .kasir-panel{padding:.75rem;margin-bottom:6.5rem}
        .kasir-toolbar{align-items:stretch;flex-direction:column;gap:.35rem;margin-bottom:.35rem}
        .kasir-search{max-width:none}
        .kasir-toolbar-meta{padding-bottom:0}
        .kasir-cat-tabs{padding-bottom:0;margin-bottom:.65rem}
        .kasir-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:.5rem}
        .menu-tile-thumb{aspect-ratio:1/1}
        .menu-tile-content{padding:.5rem;gap:.3rem}
        .menu-tile-nama{font-size:.74rem;overflow-wrap:anywhere}
        .menu-tile-bawah{align-items:flex-start;flex-direction:column;gap:.15rem}
        .menu-tile-harga{font-size:.72rem;overflow-wrap:anywhere}
        .menu-tile-stok{font-size:.66rem;white-space:normal}
        .cart-bar{padding:0 .75rem calc(.65rem + env(safe-area-inset-bottom))}
        .cart-bar-content{width:100%;max-width:none;border-radius:16px;flex-wrap:wrap;gap:.6rem;padding:.65rem .85rem}
        .cart-bar-info{flex:1 1 100%}
        .btn-cart-view{width:100%;white-space:normal}
        .modal-overlay{padding:0;align-items:flex-end}
        .modal-box{max-width:none;width:100%;max-height:100dvh;border-radius:16px 16px 0 0}
        .modal-header,.modal-body,.modal-footer{padding-left:.85rem;padding-right:.85rem}
        .order-item-row{align-items:flex-start}
        .order-item-info{flex:1 1 100%}
        .modal-footer{flex-direction:column}
        .btn-order-system,.btn-order-clear{width:100%}
        .confirm-actions{flex-direction:column}
    }
</style>
@endpush

@push('scripts')
<script>
// Menangani fungsi pembantu pada bagian ini.
(function () {
    const form = document.getElementById('form-kasir');
    const hidden = document.getElementById('items');
    const grid = document.getElementById('kasir-grid');
    const tiles = Array.from(document.querySelectorAll('[data-menu]'));
    const cari = document.getElementById('cari-menu');
    const kosongkanCari = document.getElementById('kosongkan-cari');
    const jumlahMenu = document.getElementById('jumlah-menu');
    const noResult = document.getElementById('kasir-no-result');
    const cartBar = document.getElementById('cartBar');
    const badgeCount = document.getElementById('cartBadgeCount');
    const itemCount = document.getElementById('cartItemCount');
    const cartTotal = document.getElementById('cartTotalPrice');
    const bukaButtons = Array.from(document.querySelectorAll('[data-buka-cart]'));
    const modal = document.getElementById('orderModal');
    const tutup = document.getElementById('tutup-order');
    const daftarItem = document.getElementById('orderItemsContainer');
    const kosongItem = document.getElementById('orderKosong');
    const modalTotalItems = document.getElementById('modalTotalItems');
    const modalTotalPrice = document.getElementById('modalTotalPrice');
    const statusEl = document.getElementById('orderStatusMsg');
    const metode = document.getElementById('metode_pembayaran');
    const uang = document.getElementById('uang_diterima');
    const nama = document.getElementById('nama_pelanggan');
    const whatsapp = document.getElementById('nomor_wa');
    const kosongkan = document.getElementById('kosongkan-pesanan');
    const confirmDialog = document.getElementById('confirmDialog');
    const batalKosongkan = document.getElementById('batal-kosongkan');
    const yakinkanKosongkan = document.getElementById('yakinkan-kosongkan');
    const rupiah = (n) => 'Rp' + new Intl.NumberFormat('id-ID').format(n);
    const keranjang = new Map();

    tiles.forEach((tile) => {
        const qty = Number(tile.dataset.qtyAwal || 0);
        if (qty > 0 && Number(tile.dataset.stok || 0) > 0) {
            keranjang.set(tile.dataset.id, {
                nama: (tile.querySelector('.menu-tile-nama')?.textContent || '').trim(),
                harga: Number(tile.dataset.harga || 0),
                stok: Number(tile.dataset.stok || 0),
                qty: Math.min(qty, Number(tile.dataset.stok || 0)),
            });
        }
    });

    // Menangani hitung Total.

    function hitungTotal() {
        let totalQty = 0;
        let totalPrice = 0;
        keranjang.forEach((item) => {
            totalQty += item.qty;
            totalPrice += item.harga * item.qty;
        });
        return { totalQty, totalPrice };
    }

    // Menangani tampilkan Error.

    function tampilkanError(pesan) {
        statusEl.textContent = pesan || '';
        statusEl.hidden = !pesan;
    }

    // Memperbarui Kembalian.

    function updateKembalian() {
        const dibayar = Number(uang.value || 0);
        const { totalPrice } = hitungTotal();
        if (metode.value === 'tunai' && dibayar > totalPrice) {
            const kembalian = document.createElement('span');
            kembalian.className = 'summary-row';
            kembalian.textContent = 'Kembalian ' + rupiah(dibayar - totalPrice);
            return kembalian;
        }
        return null;
    }

    // Menampilkan Keranjang.

    function renderKeranjang() {
        const { totalQty, totalPrice } = hitungTotal();
        hidden.value = JSON.stringify(Array.from(keranjang, ([id, item]) => ({ id: Number(id), qty: item.qty })));

        if (totalQty > 0) {
            cartBar.hidden = false;
            badgeCount.textContent = totalQty;
            itemCount.textContent = totalQty + ' Menu Dipilih';
            cartTotal.textContent = rupiah(totalPrice);
        } else {
            cartBar.hidden = true;
            badgeCount.textContent = '0';
            itemCount.textContent = '0 Menu Dipilih';
            cartTotal.textContent = 'Rp0';
        }

        modalTotalItems.textContent = totalQty + ' porsi';
        modalTotalPrice.textContent = rupiah(totalPrice);
        kosongItem.hidden = totalQty > 0;
        daftarItem.replaceChildren();

        tiles.forEach((tile) => {
            const id = tile.dataset.id;
            const item = keranjang.get(id);
            let badge = tile.querySelector('.menu-tile-badge');
            if (item && item.qty > 0) {
                tile.classList.add('is-selected');
                if (!badge) {
                    badge = document.createElement('button');
                    badge.type = 'button';
                    badge.className = 'menu-tile-badge';
                    badge.dataset.kurang = id;
                    badge.addEventListener('click', (event) => {
                        event.stopPropagation();
                        kurangItem(id);
                    });
                    badge.addEventListener('keydown', (event) => {
                        event.stopPropagation();
                    });
                    tile.querySelector('.menu-tile-thumb').appendChild(badge);
                }
                badge.textContent = String(item.qty);
                badge.setAttribute('aria-label', (item.qty === 1 ? 'Hapus ' : 'Kurangi ') + item.nama);
                badge.title = item.qty === 1 ? 'Hapus ' + item.nama : 'Kurangi ' + item.nama;
            } else {
                tile.classList.remove('is-selected');
                if (badge) badge.remove();
            }
        });

        keranjang.forEach((item, id) => {
            const baris = document.createElement('div');
            baris.className = 'order-item-row';
            baris.dataset.id = id;

            const info = document.createElement('div');
            info.className = 'order-item-info';
            const namaItem = document.createElement('div');
            namaItem.className = 'order-item-name';
            namaItem.textContent = item.nama;
            const harga = document.createElement('div');
            harga.className = 'order-item-price';
            harga.textContent = rupiah(item.harga) + ' per item';
            info.append(namaItem, harga);

            const kontrol = document.createElement('div');
            kontrol.className = 'order-qty-control';
            const kurang = document.createElement('button');
            kurang.type = 'button';
            kurang.className = 'btn-qty';
            kurang.dataset.ubah = '-1';
            kurang.setAttribute('aria-label', 'Kurangi ' + item.nama);
            kurang.textContent = '−';
            const qty = document.createElement('span');
            qty.className = 'order-qty-val';
            qty.textContent = item.qty;
            const tambah = document.createElement('button');
            tambah.type = 'button';
            tambah.className = 'btn-qty';
            tambah.dataset.ubah = '1';
            tambah.setAttribute('aria-label', 'Tambah ' + item.nama);
            tambah.textContent = '+';
            tambah.disabled = item.qty >= item.stok;
            kontrol.append(kurang, qty, tambah);

            const subtotal = document.createElement('div');
            subtotal.className = 'order-item-subtotal';
            subtotal.textContent = rupiah(item.harga * item.qty);

            const hapus = document.createElement('button');
            hapus.type = 'button';
            hapus.className = 'btn-del-item';
            hapus.dataset.hapus = id;
            hapus.setAttribute('aria-label', 'Hapus ' + item.nama);
            hapus.textContent = 'Hapus';

            baris.append(info, kontrol, subtotal, hapus);
            daftarItem.append(baris);
        });

        if (metode.value === 'qris') {
            uang.value = totalPrice;
            uang.readOnly = true;
        }

        bukaButtons.forEach((button) => {
            button.setAttribute('aria-expanded', modal.classList.contains('open') ? 'true' : 'false');
        });
        uang.dispatchEvent(new Event('input'));
    }

    // Menangani tambah Item.

    function tambahItem(tile) {
        if (tile.getAttribute('aria-disabled') === 'true') return;
        const id = tile.dataset.id;
        const item = keranjang.get(id) || {
            nama: (tile.querySelector('.menu-tile-nama')?.textContent || '').trim(),
            harga: Number(tile.dataset.harga || 0),
            stok: Number(tile.dataset.stok || 0),
            qty: 0,
        };
        if (item.qty >= item.stok) {
            tampilkanError('Stok ' + item.nama + ' tersisa ' + item.stok + '.');
            return;
        }
        item.qty += 1;
        keranjang.set(id, item);
        tampilkanError('');
        renderKeranjang();
    }

    // Menangani kurang Item.

    function kurangItem(id) {
        const item = keranjang.get(id);
        if (!item) return;
        if (item.qty <= 1) {
            keranjang.delete(id);
        } else {
            item.qty -= 1;
            keranjang.set(id, item);
        }
        tampilkanError('');
        renderKeranjang();
    }

    // Menangani buka Modal.

    function bukaModal() {
        tampilkanError('');
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        renderKeranjang();
        window.setTimeout(() => tutup.focus(), 30);
    }

    // Menangani tutup Modal.

    function tutupModal() {
        if (!modal.classList.contains('open')) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        renderKeranjang();
        const target = cartBar.hidden ? cari : cartBar.querySelector('.btn-cart-view');
        if (target) target.focus();
    }

    // Menangani buka Confirm.

    function bukaConfirm() {
        if (keranjang.size === 0) return;
        confirmDialog.classList.add('open');
        confirmDialog.setAttribute('aria-hidden', 'false');
        batalKosongkan.focus();
    }

    // Menangani tutup Confirm.

    function tutupConfirm() {
        confirmDialog.classList.remove('open');
        confirmDialog.setAttribute('aria-hidden', 'true');
        kosongkan.focus();
    }

    let currentCategory = 'semua';
    const catButtons = Array.from(document.querySelectorAll('.kasir-cat-btn'));

    catButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            currentCategory = btn.dataset.kategori;
            catButtons.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('active', active);
                b.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            filterMenu();
        });
    });

    // Menyaring Menu.

    function filterMenu() {
        if (!grid) return;
        const kata = cari ? cari.value.trim().toLowerCase() : '';
        let tampil = 0;
        tiles.forEach((tile) => {
            const namaMenu = (tile.dataset.nama || '').toLowerCase();
            const kategori = (tile.dataset.kategori || '').toLowerCase();
            const cocokKata = !kata || namaMenu.includes(kata);
            const cocokKat = currentCategory === 'semua' || kategori === currentCategory;
            const cocok = cocokKata && cocokKat;
            tile.hidden = !cocok;
            if (cocok) tampil++;
        });
        jumlahMenu.textContent = kata === '' && currentCategory === 'semua'
            ? 'Menampilkan ' + tiles.length + ' menu'
            : 'Menampilkan ' + tampil + ' dari ' + tiles.length + ' menu';
        if (kosongkanCari) kosongkanCari.hidden = kata === '';
        if (noResult) noResult.hidden = tampil > 0;
    }

    tiles.forEach((tile) => {
        tile.addEventListener('click', (event) => {
            if (event.target.closest('.menu-tile-badge')) return;
            tambahItem(tile);
        });
        tile.addEventListener('keydown', (event) => {
            if (event.target.closest('.menu-tile-badge')) return;
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                tambahItem(tile);
            }
        });
    });

    daftarItem.addEventListener('click', (event) => {
        const ubah = event.target.closest('[data-ubah]');
        const hapus = event.target.closest('[data-hapus]');
        if (!ubah && !hapus) return;

        const baris = (ubah || hapus).closest('.order-item-row');
        const id = baris.dataset.id;
        const item = keranjang.get(id);
        if (!item) return;

        if (hapus) {
            keranjang.delete(id);
        } else {
            const next = item.qty + Number(ubah.dataset.ubah);
            if (next < 1) {
                keranjang.delete(id);
            } else if (next > item.stok) {
                tampilkanError('Stok ' + item.nama + ' tersisa ' + item.stok + '.');
                return;
            } else {
                item.qty = next;
                keranjang.set(id, item);
            }
        }
        tampilkanError('');
        renderKeranjang();
    });

    cari.addEventListener('input', filterMenu);
    kosongkanCari.addEventListener('click', () => {
        cari.value = '';
        filterMenu();
        cari.focus();
    });

    let uangTunaiSebelumnya = uang.value;
    metode.addEventListener('change', () => {
        if (metode.value === 'qris') {
            if (uang.readOnly === false) uangTunaiSebelumnya = uang.value;
            uang.value = hitungTotal().totalPrice;
            uang.readOnly = true;
        } else {
            uang.readOnly = false;
            uang.value = uangTunaiSebelumnya || '';
        }
        uang.dispatchEvent(new Event('input'));
    });
    uang.addEventListener('input', () => {
        const kembalian = updateKembalian();
        const lama = document.getElementById('kembalian-kasir');
        if (lama) lama.remove();
        if (kembalian) {
            kembalian.id = 'kembalian-kasir';
            modalTotalPrice.parentElement.appendChild(kembalian);
        }
    });

    bukaButtons.forEach((button) => button.addEventListener('click', bukaModal));
    tutup.addEventListener('click', tutupModal);
    modal.addEventListener('click', (event) => {
        if (event.target === modal) tutupModal();
    });

    kosongkan.addEventListener('click', bukaConfirm);
    batalKosongkan.addEventListener('click', tutupConfirm);
    yakinkanKosongkan.addEventListener('click', () => {
        keranjang.clear();
        renderKeranjang();
        tutupConfirm();
        tutupModal();
    });
    confirmDialog.addEventListener('click', (event) => {
        if (event.target === confirmDialog) tutupConfirm();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (confirmDialog.classList.contains('open')) {
            tutupConfirm();
        } else if (modal.classList.contains('open')) {
            tutupModal();
        }
    });

    form.addEventListener('submit', (event) => {
        const { totalQty, totalPrice } = hitungTotal();
        if (totalQty === 0) {
            event.preventDefault();
            bukaModal();
            tampilkanError('Pilih minimal satu menu.');
            return;
        }
        if (!nama.value.trim()) {
            event.preventDefault();
            bukaModal();
            tampilkanError('Nama pelanggan wajib diisi.');
            nama.focus();
            return;
        }
        if (!whatsapp.value.trim()) {
            event.preventDefault();
            bukaModal();
            tampilkanError('Nomor WhatsApp wajib diisi.');
            whatsapp.focus();
            return;
        }
        if (!/^\d{10,13}$/.test(whatsapp.value.trim())) {
            event.preventDefault();
            bukaModal();
            tampilkanError('Nomor WhatsApp harus 10 sampai 13 angka saja.');
            whatsapp.focus();
            return;
        }
        if (metode.value === 'qris') {
            uang.value = totalPrice;
            uang.readOnly = true;
        }
        const dibayar = Number(uang.value || 0);
        if (dibayar < totalPrice) {
            event.preventDefault();
            bukaModal();
            tampilkanError('Uang diterima kurang dari total belanja.');
            uang.focus();
            return;
        }
        hidden.value = JSON.stringify(Array.from(keranjang, ([id, item]) => ({ id: Number(id), qty: item.qty })));
    });

    filterMenu();
    renderKeranjang();
    whatsapp?.addEventListener('input', () => {
        whatsapp.value = whatsapp.value.replace(/\D/g, '').slice(0, 13);
    });
    @if($errors->any())
        bukaModal();
    @endif
})();
</script>
@endpush
