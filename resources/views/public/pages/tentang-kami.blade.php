{{-- ==============================================================
     PAGE: TENTANG KAMI — STORYTELLING TIMELINE
     ============================================================== --}}
<div id="page-tentang" class="page">

    <!-- Header Banner Tentang Kami -->
    <div class="page-banner page-banner-tentang">
        <div class="page-banner-text">
            <div class="story-kicker-pill">
                <span class="kicker-dot"></span>
                <span>Kisah Perjalanan SEKOTA</span>
            </div>
            <h2>Setiap Perjalanan Punya Cerita</h2>
            <p>Berawal dari langkah sederhana di pinggir jalan, hingga tumbuh menjadi tempat untuk menikmati kopi dan kebersamaan.</p>
        </div>
        <div class="page-banner-logo" aria-hidden="true">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Sekota" style="width:100%;height:100%;object-fit:contain;padding:4px">
        </div>
    </div>

    <!-- Timeline Perjalanan Storytelling -->
    <div class="story-wrap">
        <div class="story-timeline-container">
            
            <!-- Timeline Spine Indicator -->
            <div class="story-spine" aria-hidden="true">
                <div class="story-spine-progress" id="storySpineProgress"></div>
            </div>

            <!-- STORY 01 — AWAL PERJALANAN -->
            <article class="story-step story-step--left" data-story="1">
                <div class="story-milestone-marker" aria-hidden="true">
                    <span class="marker-core"></span>
                </div>

                <div class="story-visual">
                    <div class="story-card-media">
                        <img src="{{ asset('images/hero/slide3.jpeg') }}"
                             alt="Gerobak sederhana Angkringan Sekota di pinggir jalan"
                             loading="lazy">
                        <div class="story-media-overlay" aria-hidden="true"></div>
                        <div class="story-media-tag">
                            <span class="tag-icon">📍</span>
                            <span>Kawasan Alun-Alun Tulungagung</span>
                        </div>
                    </div>
                </div>

                <div class="story-body">
                    <div class="story-meta-row">
                        <span class="story-number" aria-label="Tahap 01">01</span>
                        <div class="story-badge-wrap">
                            <span class="story-phase-badge">AWAL PERJALANAN</span>
                            <span class="story-phase-sub">Langkah Sederhana</span>
                        </div>
                    </div>
                    <h3 class="story-heading">Berawal dari Pinggir Jalan</h3>
                    <p class="story-narrative">
                        Perjalanan SEKOTA dimulai dari sebuah angkringan sederhana di pinggir jalan kawasan Alun-Alun. Dengan langkah kecil, semangat, dan keinginan untuk terus berkembang, semuanya dimulai dari sini.
                    </p>
                    <div class="story-detail-note">
                        <div class="note-icon">🏮</div>
                        <div class="note-text">
                            <strong>Suasana Malam yang Guyub:</strong> Gerobak angkringan, teko wedangan yang mengepul, dan kehangatan obrolan santai di bawah temaram lampu kota.
                        </div>
                    </div>
                </div>
            </article>

            <!-- STORY 02 — PROSES BERTUMBUH -->
            <article class="story-step story-step--right" data-story="2">
                <div class="story-milestone-marker" aria-hidden="true">
                    <span class="marker-core"></span>
                </div>

                <div class="story-visual">
                    <div class="story-card-media">
                        <img src="{{ asset('images/hero/slide2.jpg') }}"
                             alt="Hidangan angkringan dan kebersamaan pelanggan Angkringan Sekota"
                             loading="lazy"
                             onerror="this.src='https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80'">
                        <div class="story-media-overlay" aria-hidden="true"></div>
                        <div class="story-media-tag">
                            <span class="tag-icon">🍢</span>
                            <span>Cita Rasa &amp; Kepercayaan</span>
                        </div>
                    </div>
                </div>

                <div class="story-body">
                    <div class="story-meta-row">
                        <span class="story-number" aria-label="Tahap 02">02</span>
                        <div class="story-badge-wrap">
                            <span class="story-phase-badge">PROSES BERTUMBUH</span>
                            <span class="story-phase-sub">Kepercayaan Pelanggan</span>
                        </div>
                    </div>
                    <h3 class="story-heading">Pelan-Pelan, Kami Bertumbuh</h3>
                    <p class="story-narrative">
                        Perjalanan tidak selalu mudah. Dari hari ke hari, pengalaman, kepercayaan pelanggan, dan semangat untuk terus melangkah menjadi bagian penting dari perkembangan SEKOTA.
                    </p>
                    <div class="story-detail-note">
                        <div class="note-icon">🔥</div>
                        <div class="note-text">
                            <strong>Menjaga Keaslian Resep:</strong> Dari nasi kucing gurih hingga ragam sate bakar hangat, disajikan tulus untuk setiap pelanggan setia.
                        </div>
                    </div>
                </div>
            </article>

            <!-- STORY 03 — PENCAPAIAN -->
            <article class="story-step story-step--left" data-story="3">
                <div class="story-milestone-marker" aria-hidden="true">
                    <span class="marker-core"></span>
                </div>

                <div class="story-visual">
                    <div class="story-card-media">
                        <img src="{{ asset('images/hero/slide1.jpeg') }}"
                             alt="Warung Kopi Angkringan Sekota di Kepatihan Tulungagung"
                             loading="lazy">
                        <div class="story-media-overlay" aria-hidden="true"></div>
                        <div class="story-media-tag">
                            <span class="tag-icon">☕</span>
                            <span>Warung Kopi di Kepatihan</span>
                        </div>
                    </div>
                </div>

                <div class="story-body">
                    <div class="story-meta-row">
                        <span class="story-number" aria-label="Tahap 03">03</span>
                        <div class="story-badge-wrap">
                            <span class="story-phase-badge">PENCAPAIAN</span>
                            <span class="story-phase-sub">Awal Babak Baru</span>
                        </div>
                    </div>
                    <h3 class="story-heading">Memiliki Warung Kopi Sendiri</h3>
                    <p class="story-narrative">
                        Perjalanan dari pinggir jalan membawa SEKOTA melangkah lebih jauh hingga memiliki warung kopi sendiri di Kepatihan. Sebuah pencapaian yang menjadi awal cerita baru, tempat untuk menikmati hidangan, kopi, dan kebersamaan.
                    </p>
                    <div class="story-detail-note">
                        <div class="note-icon">✨</div>
                        <div class="note-text">
                            <strong>Tempat Bersua yang Nyaman:</strong> Menyatukan kenyamanan warung kopi modern dengan jiwa sederhana nan ramah khas angkringan lokal.
                        </div>
                    </div>
                </div>
            </article>

        </div>

        <!-- Closing Statement Section -->
        <div class="story-closing-box">
            <div class="closing-content">
                <div class="closing-subbadge">
                    <span class="closing-dot"></span>
                    <span>Melangkah Ke Depan</span>
                </div>
                <h3 class="closing-headline">Perjalanan kami belum berhenti di sini.</h3>
                <p class="closing-paragraph">
                    Dari langkah sederhana hingga tempat yang kami bangun hari ini, SEKOTA akan terus tumbuh bersama setiap cerita dan kebersamaan.
                </p>
                <div class="closing-cta-wrap">
                    <button type="button" class="btn-story-explore" onclick="goTo('menu')">
                        <span>Jelajahi Menu Kami</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="M12 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('public.partials.footer')
</div>
