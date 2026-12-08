{{-- ==============================================================
     PAGE: BERANDA
     ============================================================== --}}
<div id="page-beranda" class="page active">
    @php
        // Ulasan asli saja. Kosong = bagian tidak ditampilkan.
        $testimoni = [];
        $namaUsaha = $profil->nama_usaha ?? 'Angkringan Sekota';
        $alamatUsaha = $profil->alamat ?? 'Tulungagung, Jawa Timur';
        $jamBuka = $profil->jam_buka ?? '17.00 - 23.00 WIB';
    @endphp

    <section class="hero" aria-label="Beranda {{ $namaUsaha }}">
        <div class="hero-slideshow" id="heroSlideshow">
            <img
                class="hero-slide active"
                src="{{ asset('images/hero/slide1.jpeg') }}"
                alt="Suasana malam {{ $namaUsaha }}"
                width="1920"
                height="1080"
                fetchpriority="high"
                decoding="async">
            <img
                class="hero-slide"
                src="{{ asset('images/hero/slide3.jpeg') }}"
                alt="Gerobak dan sajian khas {{ $namaUsaha }}"
                width="1920"
                height="1080"
                loading="lazy"
                decoding="async">
        </div>
        <div class="hero-overlay" aria-hidden="true"></div>

        {{-- Cap stempel melingkar di hero: identitas warung dicap di atas foto (R-19: animasi 1x) --}}
        <svg class="hero-stamp" viewBox="0 0 220 220" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img">
            <!-- Filter tinta tidak merata untuk efek cap nyata -->
            <defs>
                <filter id="inkRough" x="-5%" y="-5%" width="110%" height="110%">
                    <feTurbulence type="fractalNoise" baseFrequency="0.04" numOctaves="4" seed="2" result="noise"/>
                    <feDisplacementMap in="SourceGraphic" in2="noise" scale="3.5" xChannelSelector="R" yChannelSelector="G"/>
                </filter>
            </defs>
            <g filter="url(#inkRough)">
                <!-- Lingkaran luar tebal -->
                <circle cx="110" cy="110" r="100" stroke="#C8102E" stroke-width="5.5" fill="none" opacity="0.88"/>
                <!-- Lingkaran dalam tipis -->
                <circle cx="110" cy="110" r="86" stroke="#C8102E" stroke-width="1.8" fill="none" opacity="0.6"/>
                <!-- Siluet gerobak angkringan di tengah -->
                <g transform="translate(110,110)" fill="#C8102E" opacity="0.9">
                    <!-- Atap/tenda gerobak -->
                    <path d="M-38,-12 L-28,-28 Q0,-36 28,-28 L38,-12 Z"/>
                    <!-- Badan gerobak -->
                    <rect x="-32" y="-12" width="64" height="22" rx="2"/>
                    <!-- Kaki penyangga kiri -->
                    <rect x="-26" y="10" width="4" height="14" rx="1"/>
                    <!-- Kaki penyangga kanan -->
                    <rect x="22" y="10" width="4" height="14" rx="1"/>
                    <!-- Roda kiri -->
                    <circle cx="-20" cy="28" r="9" stroke="#C8102E" stroke-width="2.5" fill="none"/>
                    <circle cx="-20" cy="28" r="3" fill="#C8102E"/>
                    <!-- Roda kanan -->
                    <circle cx="20" cy="28" r="9" stroke="#C8102E" stroke-width="2.5" fill="none"/>
                    <circle cx="20" cy="28" r="3" fill="#C8102E"/>
                    <!-- Tiang penyambung antar roda -->
                    <rect x="-29" y="26" width="58" height="3" rx="1"/>
                    <!-- Asap/wap hangat di atas -->
                    <path d="M-10,-38 Q-7,-44 -10,-50" stroke="#C8102E" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.7"/>
                    <path d="M0,-36 Q3,-43 0,-50" stroke="#C8102E" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.5"/>
                    <path d="M10,-38 Q13,-44 10,-50" stroke="#C8102E" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.7"/>
                </g>
                <!-- Teks melingkar atas: ANGKRINGAN SEKOTA -->
                <text font-family="Georgia, serif" font-size="13.5" font-weight="700" fill="#C8102E" opacity="0.92" letter-spacing="3.2">
                    <textPath href="#stampCircleTop" startOffset="50%" text-anchor="middle">ANGKRINGAN SEKOTA</textPath>
                </text>
                <!-- Teks melingkar bawah: titik-titik pemisah -->
                <text font-family="Georgia, serif" font-size="11" fill="#C8102E" opacity="0.65" letter-spacing="5">
                    <textPath href="#stampCircleBot" startOffset="50%" text-anchor="middle">· · · · · · · · · · · ·</textPath>
                </text>
                <!-- Path lingkaran untuk textPath -->
                <defs>
                    <path id="stampCircleTop" d="M 110,110 m -88,0 a 88,88 0 1,1 176,0 a 88,88 0 1,1 -176,0"/>
                    <path id="stampCircleBot" d="M 110,110 m -74,0 a 74,74 0 0,0 148,0"/>
                </defs>
            </g>
        </svg>

        {{-- Coretan garis merah: motif gestural merah di sudut bawah kanan (R-31: identitas berulang) --}}
        <svg class="hero-scratch" viewBox="0 0 90 65" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <line x1="8" y1="58" x2="82" y2="6" stroke="#8B0000" stroke-width="3.5" stroke-linecap="round" opacity="0.80"/>
            <line x1="14" y1="62" x2="78" y2="12" stroke="#9E0C23" stroke-width="2.2" stroke-linecap="round" opacity="0.60"/>
            <line x1="22" y1="60" x2="88" y2="18" stroke="#C8102E" stroke-width="1.4" stroke-linecap="round" opacity="0.45"/>
            <line x1="4" y1="48" x2="55" y2="4" stroke="#8B0000" stroke-width="1.8" stroke-linecap="round" opacity="0.35"/>
        </svg>

        <div class="hero-container">
            <h1 class="hero-title">{{ $profil->judul_beranda ?: $namaUsaha }}</h1>
            <p class="hero-subtitle">{{ $profil->deskripsi_beranda ?: 'Angkringan khas Solo dengan cita rasa autentik: wedang jahe, nasi kucing, dan gorengan hangat setiap malam.' }}</p>

        </div>

        <div class="hero-dots" id="heroDots" role="group" aria-label="Pilih foto hero">
            <button type="button" class="hero-dot active" onclick="heroGoTo(0)" aria-label="Foto 1" aria-current="true"></button>
            <button type="button" class="hero-dot" onclick="heroGoTo(1)" aria-label="Foto 2"></button>
        </div>
    </section>

    {{-- Strip info langsung di bawah hero: data konkret, bukan klaim --}}
    <div class="hero-info-strip" aria-label="Info singkat">
        <span class="strip-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            Buka tiap hari, {{ $jamBuka }}
        </span>
        <span class="strip-sep" aria-hidden="true"></span>
        <span class="strip-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            {{ $alamatUsaha }}
        </span>
        <span class="strip-sep" aria-hidden="true"></span>
        <span class="strip-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            Mulai Rp 2.000,-
        </span>
    </div>

    {{-- ============================================================
         BANNER PROMO CAROUSEL (MENGGANTIKAN BEKAS BAGIAN ULASAN)
         Dapat diganti oleh pegawai melalui web admin
         ============================================================ --}}
    @php
        $activeBanners = isset($banners) ? $banners : collect();
    @endphp
    @if($profil->tampilkan_banner && $activeBanners->isNotEmpty())
        <section class="promo-banner-section" aria-label="Banner Promo Angkringan Sekota">
            <div class="promo-banner-container">
                <div class="promo-banner-wrapper" id="promoBannerWrap" data-autoplay-delay="5000">
                    <div class="promo-banner-track" id="promoBannerTrack">
                        @foreach($activeBanners as $index => $banner)
                            <div class="promo-banner-slide {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}" @if($index !== 0) aria-hidden="true" @endif>
                                <div class="promo-banner-card">
                                    <img src="{{ $banner->gambar_url }}" alt="Banner promo Angkringan Sekota {{ $index + 1 }}" class="promo-banner-img" width="1200" height="600" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" decoding="async">
                                    <span class="promo-banner-veil" aria-hidden="true"></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="bestsellers" aria-labelledby="home-menu-heading">
        {{-- Watermark logo samar: motif identitas yang sama dengan cap hero, opacity 5.5% (R-20) --}}
        <img
            class="section-watermark"
            src="{{ $profil->logo_url ?? asset('images/logo.png') }}"
            alt=""
            aria-hidden="true"
            width="320"
            height="320"
            loading="lazy"
            decoding="async">
        <div class="bestsellers-container">
            <div class="home-menu-head">
                <span class="home-kicker">Dari dapur</span>
                <h2 id="home-menu-heading" class="home-heading">Menu favorit untuk mulai</h2>
                <p class="home-lead">Pilih beberapa item, lalu lanjut ke halaman menu kalau mau lihat semuanya.</p>
            </div>

            <div class="cards-grid">
                @forelse($produk->take(6) as $item)
                <div class="product-card">
                    <div class="product-card-img">
                        <img src="{{ $item->gambar_url }}"
                             alt="{{ $item->nama }}"
                             width="400"
                             height="400"
                             loading="lazy"
                             decoding="async">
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
                @empty
                <div class="home-empty-menu">
                    Menu sedang dipersiapkan. Silakan cek lagi nanti, atau langsung mampir ke warung.
                </div>
                @endforelse
            </div>

            @if($produk->isNotEmpty())
            <button type="button" class="btn-cta-full" onclick="goTo('menu')">Lihat Semua Menu</button>
            @endif
        </div>
    </section>

    @if(count($testimoni))
    <section class="home-intro" aria-labelledby="home-quotes-heading">
        <div class="bestsellers-container">
            <h2 id="home-quotes-heading" class="home-heading">Kata pelanggan</h2>
            <div class="quote-grid" style="margin-top:1.5rem">
                @foreach($testimoni as $t)
                <blockquote class="quote-item"><p>{{ $t['isi'] }}</p><cite>{{ $t['nama'] }}</cite></blockquote>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ============================================================
         CAROUSEL ULASAN PENGUNJUNG (DIPINDAH PAS DI ATAS FOOTER)
         Data dari: $ulasan (Testimonial::aktif()->terbaru()->get())
         ============================================================ --}}
    <section class="reviews-carousel-section" aria-labelledby="rc-heading" id="home-reviews-carousel">
        @php $totalUlasan = $ulasan->count(); @endphp

        <div class="reviews-carousel-head">
            <h2 id="rc-heading">Kata pengunjung <span>Angkringan Sekota</span></h2>
            @if($totalUlasan > 1)<p class="reviews-swipe-hint">Geser untuk melihat ulasan lain</p>@endif
        </div>

        @if($totalUlasan > 0)
        <div class="reviews-carousel-track-wrap" id="rcTrack" role="region" aria-label="Daftar ulasan pengunjung">
            <div class="reviews-carousel-track">
                @foreach($ulasan as $u)
                @php
                    $bintang = str_repeat('★', $u->rating) . str_repeat('☆', 5 - $u->rating);
                @endphp
                <article class="rc-card">
                    <div class="rc-card-top">
                        <div class="rc-avatar" aria-hidden="true">{{ $u->inisial }}</div>
                        <div class="rc-meta">
                            <div class="rc-name">{{ $u->customer_name }}</div>
                            <div class="rc-time">{{ $u->waktu_format }}</div>
                        </div>
                        <div class="rc-stars" aria-label="Bintang {{ $u->rating }} dari 5">{{ $bintang }}</div>
                    </div>
                    <p class="rc-text">&ldquo;{{ $u->review }}&rdquo;</p>
                </article>
                @endforeach
            </div>
        </div>
        @else
        <p class="rc-empty">Belum ada ulasan. <button type="button" onclick="goTo('kontak')" style="background:none;border:none;color:var(--red);font-weight:700;cursor:pointer;font-family:inherit;font-size:inherit;">Jadilah yang pertama memberi ulasan.</button></p>
        @endif
    </section>

    @include('public.partials.footer')
</div>
