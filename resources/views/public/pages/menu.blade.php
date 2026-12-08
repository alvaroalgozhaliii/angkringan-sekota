{{-- ==============================================================
     PAGE: MENU
     ============================================================== --}}
<div id="page-menu" class="page">

    {{-- Banner merah --}}
    <div class="page-banner">
        <div class="page-banner-text">
            <h2>Menu Kami</h2>
            <p>Pilihan lauk, sate, dan minuman khas angkringan.</p>
        </div>
    </div>

    <div class="menu-content">
        {{-- Intro & Search Bar --}}
        <div class="menu-header-wrap">
            <div class="menu-intro">
                <h3>Angkringan Sekota</h3>
                <div class="city">Tulungagung</div>
                <p>Dari obrolan santai sampai cerita panjang, semua hidangan favorit siap menemani.</p>
            </div>
            <div class="menu-search-container">
                <div class="menu-search-wrap">
                    <span class="search-icon">🔍</span>
                    <input type="text" 
                           id="menuSearchInput" 
                           class="menu-search-input" 
                           placeholder="Cari menu (pecel, es teh, dll)..." 
                           autocomplete="off" 
                           oninput="handleMenuSearch(this.value)">
                    <button type="button" 
                            id="btnSearchClear" 
                            class="btn-search-clear" 
                            onclick="clearMenuSearch()" 
                            style="display:none;" 
                            title="Hapus pencarian">✕</button>
                </div>
                <div id="searchResultNote" class="search-result-note" style="display:none;"></div>
            </div>
        </div>

        @php
            $pMakanan = $produk->filter(fn($p) => strtolower($p->kategori ?? '') === 'makanan');
            $pMinuman = $produk->filter(fn($p) => strtolower($p->kategori ?? '') === 'minuman');
            $pCamilan = $produk->filter(fn($p) => strtolower($p->kategori ?? '') === 'camilan');
        @endphp

        {{-- Filter Row --}}
        <div class="filter-row">
            <button type="button" class="filter-btn active" onclick="pilihKategori(this,'makanan')">
                Makanan <span class="filter-count">{{ $pMakanan->count() }}</span>
            </button>
            <button type="button" class="filter-btn" onclick="pilihKategori(this,'minuman')">
                Minuman <span class="filter-count">{{ $pMinuman->count() }}</span>
            </button>
            <button type="button" class="filter-btn" onclick="pilihKategori(this,'camilan')">
                Camilan <span class="filter-count">{{ $pCamilan->count() }}</span>
            </button>
        </div>

        {{-- Empty State untuk Search --}}
        <div id="menuNoResults" class="menu-empty-state" style="display:none;">
            <div class="empty-icon">🍽️🔍</div>
            <h4>Menu Tidak Ditemukan</h4>
            <p>Tidak ada hidangan yang cocok dengan pencarian "<strong id="searchQueryEcho"></strong>".</p>
            <button type="button" class="btn-reset-filter" onclick="resetMenuFilters()">Reset Filter</button>
        </div>

        @if($produk->isEmpty())
        <div class="menu-empty">🍽️ Menu sedang dipersiapkan. Silakan kunjungi kembali.</div>
        @endif

        {{-- Makanan --}}
        @if($pMakanan->count())
        <div class="menu-cat-block" data-kat="makanan">
            <div class="menu-cat-label">
                <div class="sub">Menu Paling Diburu</div>
                <h4><span>Makanan</span></h4>
            </div>
            <div class="cards-grid">
                @foreach($pMakanan as $item)
                <div class="product-card" data-nama="{{ strtolower($item->nama) }}" data-kategori="makanan">
                    <div class="product-card-img">
                        <img src="{{ $item->gambar_url }}"
                             alt="{{ $item->nama }}"
                             loading="lazy">
                    </div>
                    <div class="product-card-body">
                        <div class="product-card-name">{{ $item->nama }} @if($item->is_best_seller)<span title="Best Seller">⭐</span>@endif</div>
                        @if($item->stok <= 0)<div class="hint" style="color:#B91C1C">Stok habis</div>@endif
                        <div class="product-card-footer">
                            <span class="product-card-price">Rp{{ number_format($item->harga, 0, ',', '.') }}</span>
                            <button type="button" class="btn-pesan-item" @if($item->stok <= 0) disabled style="opacity:.5;cursor:not-allowed" @else onclick="tambahPesanan({{ $item->id }}, '{{ addslashes($item->nama) }}', {{ $item->harga }}, '{{ $item->kategori }}', this)" @endif>
                                {{ $item->stok <= 0 ? 'Habis' : '+ Pesan' }}
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Minuman --}}
        @if($pMinuman->count())
        <div class="menu-cat-block" data-kat="minuman">
            <div class="menu-cat-label">
                <div class="sub">Segar &amp; Menyegarkan</div>
                <h4><span>Minuman</span></h4>
            </div>
            <div class="cards-grid">
                @foreach($pMinuman as $item)
                <div class="product-card" data-nama="{{ strtolower($item->nama) }}" data-kategori="minuman">
                    <div class="product-card-img">
                        <img src="{{ $item->gambar_url }}"
                             alt="{{ $item->nama }}"
                             loading="lazy">
                    </div>
                    <div class="product-card-body">
                        <div class="product-card-name">{{ $item->nama }} @if($item->is_best_seller)<span title="Best Seller">⭐</span>@endif</div>
                        @if($item->stok <= 0)<div class="hint" style="color:#B91C1C">Stok habis</div>@endif
                        <div class="product-card-footer">
                            <span class="product-card-price">Rp{{ number_format($item->harga, 0, ',', '.') }}</span>
                            <button type="button" class="btn-pesan-item" @if($item->stok <= 0) disabled style="opacity:.5;cursor:not-allowed" @else onclick="tambahPesanan({{ $item->id }}, '{{ addslashes($item->nama) }}', {{ $item->harga }}, '{{ $item->kategori }}', this)" @endif>
                                {{ $item->stok <= 0 ? 'Habis' : '+ Pesan' }}
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Camilan --}}
        @if($pCamilan->count())
        <div class="menu-cat-block" data-kat="camilan">
            <div class="menu-cat-label">
                <div class="sub">Tersedia Juga</div>
                <h4><span>Camilan</span></h4>
            </div>
            <div class="cards-grid">
                @foreach($pCamilan as $item)
                <div class="product-card" data-nama="{{ strtolower($item->nama) }}" data-kategori="camilan">
                    <div class="product-card-img">
                        <img src="{{ $item->gambar_url }}"
                             alt="{{ $item->nama }}"
                             loading="lazy">
                    </div>
                    <div class="product-card-body">
                        <div class="product-card-name">{{ $item->nama }} @if($item->is_best_seller)<span title="Best Seller">⭐</span>@endif</div>
                        @if($item->stok <= 0)<div class="hint" style="color:#B91C1C">Stok habis</div>@endif
                        <div class="product-card-footer">
                            <span class="product-card-price">Rp{{ number_format($item->harga, 0, ',', '.') }}</span>
                            <button type="button" class="btn-pesan-item" @if($item->stok <= 0) disabled style="opacity:.5;cursor:not-allowed" @else onclick="tambahPesanan({{ $item->id }}, '{{ addslashes($item->nama) }}', {{ $item->harga }}, '{{ $item->kategori }}', this)" @endif>
                                {{ $item->stok <= 0 ? 'Habis' : '+ Pesan' }}
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    @include('public.partials.footer')
</div>
