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
            $kategoriBlok = [
                ['key' => 'makanan', 'label' => 'Makanan', 'sub' => 'Menu Paling Diburu', 'items' => $pMakanan],
                ['key' => 'minuman', 'label' => 'Minuman', 'sub' => 'Segar & Menyegarkan', 'items' => $pMinuman],
                ['key' => 'camilan', 'label' => 'Camilan', 'sub' => 'Tersedia Juga', 'items' => $pCamilan],
            ];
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

        @foreach($kategoriBlok as $blok)
            @if($blok['items']->count())
            <div class="menu-cat-block" data-kat="{{ $blok['key'] }}">
                <div class="menu-cat-label">
                    <div class="sub">{{ $blok['sub'] }}</div>
                    <h4><span>{{ $blok['label'] }}</span></h4>
                </div>
                <div class="cards-grid">
                    @foreach($blok['items'] as $item)
                        @include('public.partials.product-card', [
                            'item' => $item,
                            'kategori' => $blok['key'],
                            'showFilterData' => true,
                        ])
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    </div>

    @include('public.partials.footer')
</div>
