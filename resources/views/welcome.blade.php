<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Angkringan Sekota Tulungagung</title>
    <meta name="description" content="Angkringan Sekota Tulungagung - Nikmati cita rasa khas angkringan dengan menu lezat dan harga terjangkau.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (dengan preflight false untuk menjaga kompatibilitas tema yang ada) -->
    <script defer src="https://cdn.tailwindcss.com"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.tailwind) {
                tailwind.config = {
                    corePlugins: {
                        preflight: false,
                    },
                    theme: {
                        extend: {
                            colors: {
                                brand: {
                                    red: '#C8102E',
                                    'red-dark': '#9E0C23',
                                    cream: '#FDF5F0',
                                    'cream-dark': '#F5E8E0',
                                }
                            }
                        }
                    }
                };
            }
        });
    </script>

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            caret-color: transparent !important;
        }

        input, textarea, select, [contenteditable="true"] {
            caret-color: auto !important;
        }
        input[type="number"] {
            -moz-appearance: textfield;
            appearance: textfield;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            appearance: none;
            display: none;
            margin: 0;
        }

        :root {
            --red:        {{ $profil->warnaTema() }};
            --red-dark:   {{ $profil->warnaTema() }};
            --cream:      #FDF5F0;
            --cream-dark: #F5E8E0;
            --paper:      #FFFDF2;
            --paper-deep: #F7EFD8;
            --paper-ink:  rgba(120, 88, 43, 0.10);
            --white:      #FFFFFF;
            --text-dark:  #1A1A1A;
            --text-gray:  #666666;
            --nav-h:      68px;
            --fs-xs:      clamp(0.68rem, 0.64rem + 0.2vw, 0.78rem);
            --fs-sm:      clamp(0.78rem, 0.74rem + 0.2vw, 0.88rem);
            --fs-md:      clamp(0.86rem, 0.82rem + 0.2vw, 0.96rem);
            --fs-lg:      clamp(1rem, 0.94rem + 0.3vw, 1.15rem);
            --fs-title:   clamp(1.15rem, 1.05rem + 0.6vw, 1.6rem);
            --pad-x:      clamp(0.9rem, 0.6rem + 1.4vw, 2rem);
            --pad-y:      clamp(1.5rem, 1.1rem + 1.8vw, 4rem);
            --gap:        clamp(0.6rem, 0.5rem + 0.4vw, 1.25rem);
            --tap-min:    44px;
        }

        html,
        body {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        html::-webkit-scrollbar,
        body::-webkit-scrollbar {
            display: none;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            background: var(--paper);
            overflow: hidden; /* pages scroll individually */
        }
        body::before,
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
        }
        body::before {
            z-index: 48;
            opacity: 0.75;
            background-image:
                linear-gradient(90deg, rgba(120, 88, 43, 0.055) 0%, transparent 100%),
                linear-gradient(270deg, rgba(120, 88, 43, 0.055) 0%, transparent 100%),
                linear-gradient(90deg, var(--paper-ink) 0 1px, transparent 1px 16px, rgba(120, 88, 43, 0.05) 16px 17px, transparent 17px 100%),
                linear-gradient(270deg, var(--paper-ink) 0 1px, transparent 1px 16px, rgba(120, 88, 43, 0.05) 16px 17px, transparent 17px 100%),
                repeating-linear-gradient(180deg, rgba(120, 88, 43, 0.08) 0 2px, transparent 2px 18px),
                repeating-linear-gradient(180deg, rgba(120, 88, 43, 0.08) 0 2px, transparent 2px 18px);
            background-size: 180px 100%, 180px 100%, 100% 100%, 100% 100%, 2px 100%, 2px 100%;
            background-position: left top, right top, left top, right top, 8px top, calc(100% - 8px) top;
            background-repeat: no-repeat;
            -webkit-mask-image: linear-gradient(90deg, #000 0%, #000 8%, transparent 20%, transparent 80%, #000 92%, #000 100%);
            mask-image: linear-gradient(90deg, #000 0%, #000 8%, transparent 20%, transparent 80%, #000 92%, #000 100%);
        }
        body::after {
            z-index: 49;
            opacity: 0.06;
            mix-blend-mode: multiply;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='200' height='200' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
            background-repeat: repeat;
            background-size: 200px 200px;
        }
        button, .filter-btn, .btn-primary, .btn-outline { -webkit-user-select: none; user-select: none; }

        input, textarea, select {
            -webkit-user-select: auto;
            user-select: auto;
        }

        /* ===================================================
           NAVBAR — always fixed on top, z-index highest
           =================================================== */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            background: var(--red);
            height: var(--nav-h);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 16px rgba(0,0,0,0.18);
            user-select: none;
            -webkit-user-select: none;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: clamp(6px, 2vw, 12px);
            min-width: 0;
            overflow: hidden;
            text-decoration: none;
            cursor: pointer;
        }
        .navbar-logo-circle {
            width: clamp(38px, 12vw, 56px);
            height: clamp(38px, 12vw, 56px);
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255,255,255,0.4);
            overflow: hidden;
            flex-shrink: 0;
            padding: 2px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .navbar-logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
            display: block;
        }
        .navbar-brand-text {
            color: var(--white);
            font-size: clamp(0.62rem, 2.4vw, 0.85rem);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            max-width: min(160px, 40vw);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 0.2rem;
            list-style: none;
        }
        .navbar-nav a {
            color: rgba(255,255,255,0.88);
            text-decoration: none;
            font-size: clamp(0.68rem, 1.4vw, 0.82rem);
            font-weight: 500;
            padding: clamp(0.35rem, 1vw, 0.4rem) clamp(0.5rem, 1.6vw, 0.9rem);
            min-height: var(--tap-min);
            display: inline-flex;
            align-items: center;
            border-radius: 20px;
            transition: all 0.2s;
            white-space: nowrap;
            cursor: pointer;
            border: none;
            background: none;
            font-family: 'Poppins', sans-serif;
            user-select: none;
            -webkit-user-select: none;
        }
        .navbar-nav a:hover { background: rgba(255,255,255,0.15); color: var(--white); }
        .navbar-nav a.active  { background: rgba(255,255,255,0.22); color: var(--white); font-weight: 600; }

        .hamburger {
            display: none;
            align-items: center;
            gap: 8px;
            min-width: 44px;
            min-height: 44px;
            padding: 8px 6px;
            background: none;
            border: none;
            color: var(--white);
            cursor: pointer;
            font: inherit;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .hamburger-bars { display: block; flex-shrink: 0; }
        .hamburger-bars span {
            display: block;
            width: 24px; height: 2px;
            background: white;
            margin: 5px 0;
            border-radius: 2px;
            transition: all 0.3s;
        }
        .hamburger-label { white-space: nowrap; }

        /* ===================================================
           MOBILE MENU
           =================================================== */
        .mobile-menu {
            display: none;
            position: fixed;
            top: var(--nav-h); left: 0; right: 0;
            background: var(--red-dark);
            z-index: 999;
            padding: 0.75rem 1rem 1rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.25);
        }
        .mobile-menu.open { display: block; }
        .mobile-menu ul { list-style: none; display: flex; flex-direction: column; gap: 0.2rem; }
        .mobile-menu ul a {
            display: flex;
            align-items: center;
            min-height: var(--tap-min);
            color: rgba(255,255,255,0.9);
            font-size: clamp(0.85rem, 3vw, 0.95rem);
            font-weight: 500;
            padding: 0.65rem 1rem;
            border-radius: 8px;
            transition: background 0.2s;
            cursor: pointer;
            border: none;
            background: none;
            font-family: 'Poppins', sans-serif;
            width: 100%;
            text-align: left;
            user-select: none;
            -webkit-user-select: none;
        }
        .mobile-menu ul a:hover, .mobile-menu ul a.active { background: rgba(255,255,255,0.18); }

        /* ===================================================
           PAGE SYSTEM (Smooth Bidirectional Slider)
           =================================================== */
        .page {
            position: fixed;
            top: var(--nav-h);
            left: 0; right: 0; bottom: 0;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
            -ms-overflow-style: none;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateX(100%);
            transition: transform 0.48s cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                        visibility 0.48s;
            will-change: transform, opacity;
        }
        .page::-webkit-scrollbar {
            display: none;
        }
        .page.active {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
            pointer-events: auto;
        }
        /* Forward movement: current exits left, new enters from right */
        .page.exit-left {
            opacity: 0;
            visibility: visible;
            transform: translateX(-15%);
            pointer-events: none;
        }
        .page.enter-right {
            opacity: 0;
            visibility: visible;
            transform: translateX(20%);
            pointer-events: none;
        }
        /* Backward movement: current exits right, new enters from left */
        .page.exit-right {
            opacity: 0;
            visibility: visible;
            transform: translateX(15%);
            pointer-events: none;
        }
        .page.enter-left {
            opacity: 0;
            visibility: visible;
            transform: translateX(-20%);
            pointer-events: none;
        }
        .page.no-anim {
            transition: none !important;
        }

        /* ===================================================
           PAGE HEADER BANNER (merah, like the screenshot)
           Used by Menu, Tentang, Kontak pages
           =================================================== */
        .page-banner {
            background: var(--red);
            padding: clamp(1.25rem, 4.5vw, 2rem) var(--pad-x) clamp(1.1rem, 3.5vw, 1.75rem);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: relative;
            overflow: hidden;
        }
        .page-banner::before {
            content: '';
            position: absolute;
            top: -50px; right: -50px;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }
        .page-banner::after {
            content: '';
            position: absolute;
            bottom: -70px; left: -30px;
            width: 240px; height: 240px;
            background: rgba(0,0,0,0.07);
            border-radius: 50%;
        }
        .page-banner-text { position: relative; z-index: 1; }
        .page-banner-text h2 {
            font-size: clamp(1.3rem, 5vw, 2rem);
            font-weight: 800;
            color: var(--white);
            line-height: 1.1;
            overflow-wrap: anywhere;
            margin-bottom: 0.35rem;
        }
        .page-banner-text p {
            color: rgba(255,255,255,0.78);
            font-size: var(--fs-sm);
            line-height: 1.5;
        }
        .page-banner-logo {
            position: relative;
            z-index: 1;
            width: clamp(48px, 16vw, 72px);
            height: clamp(48px, 16vw, 72px);
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 8px 24px rgba(0,0,0,0.22);
            border: 3px solid rgba(255,255,255,0.3);
            overflow: hidden;
        }
        .page-banner-logo svg { width: 65%; height: 65%; }

        /* ===================================================
           PAGE: BERANDA (HERO)
           Dial: ENERGY 2 / RHYTHM 2 / MOTION 2
           Motif: lingkaran logo putih + aksen merah brand
           =================================================== */
         #page-beranda {
             background: var(--paper);
         }


        /* ── CAP STEMPEL ─────────────────────────────────────────────────────
           Stempel melingkar SVG di hero — semi-transparan di atas foto.
           Animasi masuk 1x saja memberi kesan "baru dicap" (R-19).
        ─────────────────────────────────────────────────────────────────── */
        .hero-stamp {
            position: absolute;
            top: clamp(0.75rem, 4vw, 3.5rem);
            right: clamp(0.5rem, 5vw, 5rem);
            width: clamp(88px, 20vw, 220px);
            height: clamp(88px, 20vw, 220px);
            z-index: 3;
            opacity: 0;
            transform: scale(0.82) rotate(-8deg);
            animation: stampIn 0.55s cubic-bezier(0.22, 0.61, 0.36, 1) 0.4s forwards;
            pointer-events: none;
        }
        @keyframes stampIn {
            to { opacity: 1; transform: scale(1) rotate(-5deg); }
        }
        @media (prefers-reduced-motion: reduce) {
            .hero-stamp { animation: none; opacity: 1; transform: scale(1) rotate(-5deg); }
        }

        /* ── CORETAN GARIS MERAH ─────────────────────────────────────────────
           Goresan garis diagonal di pojok bawah kanan hero. Motif gestural
           merah yang diulang dari stempel, dengan intensitas lebih rendah (R-31).
        ─────────────────────────────────────────────────────────────────── */
        .hero-scratch {
            position: absolute;
            bottom: clamp(2rem, 6vw, 5rem);
            right: clamp(1rem, 3vw, 2.5rem);
            width: clamp(60px, 8vw, 90px);
            height: auto;
            aspect-ratio: 90 / 65;
            z-index: 3;
            pointer-events: none;
            opacity: 0.72;
        }

        /* ── WATERMARK LOGO ──────────────────────────────────────────────────
           Logo samar di belakang section bestsellers. Motif identitas yang
           sama dengan stempel hero, tapi opacity jauh lebih rendah (R-20).
        ─────────────────────────────────────────────────────────────────── */
        .bestsellers {
            position: relative;
            overflow: hidden;
        }
        .section-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: clamp(200px, 30vw, 320px);
            height: clamp(200px, 30vw, 320px);
            object-fit: contain;
            opacity: 0.055;
            mix-blend-mode: multiply;
            pointer-events: none;
            user-select: none;
        }
        .hero {
            min-height: calc(100dvh - var(--nav-h));
            display: flex;
            align-items: flex-end;
            position: relative;
            overflow: hidden;
            background: #1a0a0c;
        }
        .hero-slideshow {
            position: absolute;
            inset: 0;
            z-index: 0;
        }
        .hero-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            opacity: 0;
            transition: opacity 1.1s ease-in-out;
        }
        .hero-slide.active { opacity: 1; }
        /* Scrim: kontras teks putih di atas foto malam (bukan dekorasi) */
        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(180deg,
                    rgba(20,8,10,0.28) 0%,
                    rgba(20,8,10,0.18) 28%,
                    rgba(20,8,10,0.72) 68%,
                    rgba(10,4,5,0.92) 100%);
            pointer-events: none;
        }
        .hero-dots {
            position: absolute;
            bottom: 1.25rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.45rem;
            z-index: 3;
        }
        .hero-dot {
            width: 10px;
            height: 10px;
            min-width: 44px;
            min-height: 44px;
            margin: -17px;
            padding: 17px;
            border-radius: 999px;
            background: transparent;
            border: none;
            cursor: pointer;
            position: relative;
        }
        .hero-dot::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 8px;
            height: 8px;
            transform: translate(-50%, -50%);
            border-radius: 999px;
            background: rgba(255,255,255,0.45);
            transition: width 0.25s ease, background 0.25s ease, border-radius 0.25s ease;
        }
        .hero-dot.active::after {
            width: 22px;
            border-radius: 4px;
            background: #fff;
        }
        .hero-dot:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }
        .hero-container {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: clamp(1.5rem, 5vw, 3.5rem) var(--pad-x) clamp(2.75rem, 6vw, 4.25rem);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: clamp(0.6rem, 1.5vw, 0.9rem);
        }
        .hero-brand-mark {
            width: clamp(48px, 16vw, 72px);
            height: clamp(48px, 16vw, 72px);
            background: var(--white);
            border-radius: 50%;
            padding: 4px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(0,0,0,0.28);
            flex-shrink: 0; margin-bottom: clamp(0.4rem, 1.5vw, 1rem);
        }
        .hero-brand-mark img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
            display: block;
        }
        .hero-title {
            font-size: clamp(1.75rem, 8vw, 4.1rem);
            font-weight: 800;
            color: var(--white);
            line-height: 1.02;
            letter-spacing: -0.02em;
            text-transform: uppercase;
            text-align: left;
            overflow-wrap: anywhere;
            max-width: min(18ch, 100%);
            text-shadow: 0 2px 18px rgba(0,0,0,0.35);
            margin: 0;
        }

        .hero-subtitle {
            font-size: clamp(0.85rem, 2vw, 1.1rem);
            color: rgba(255,255,255,0.92);
            line-height: 1.55;
            max-width: 34rem;
            margin: 0;
            font-weight: 400;
            text-align: left;
        }
        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: var(--gap);
            margin-top: 0.35rem;
        }
        .btn-primary {
            background: var(--white);
            color: var(--red);
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(1rem, 3vw, 1.5rem);
            min-height: var(--tap-min);
            border-radius: 8px;
            font-weight: 700;
            font-size: var(--fs-sm);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border: 2px solid var(--white);
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
            box-shadow: 0 6px 18px rgba(0,0,0,0.22);
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }
        .btn-primary:hover { background: #FFF5F5; color: var(--red-dark); }
        .btn-primary:active { transform: translateY(1px); }
        .btn-primary:focus-visible { outline: 2px solid #fff; outline-offset: 3px; }
        .btn-outline {
            background: transparent;
            color: var(--white);
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(1rem, 3vw, 1.5rem);
            min-height: var(--tap-min);
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border: 2px solid rgba(255,255,255,0.75);
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
        }
        .btn-outline:hover { background: rgba(255,255,255,0.12); border-color: var(--white); }
        .btn-outline:active { transform: translateY(1px); }
        .btn-outline:focus-visible { outline: 2px solid #fff; outline-offset: 3px; }

        /* Strip info buka: langsung di bawah hero */
        .hero-info-strip {
            background: var(--red-dark);
            color: rgba(255,255,255,0.95);
            padding: clamp(0.55rem, 2vw, 0.65rem) var(--pad-x);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(0.5rem, 2.5vw, 1.75rem);
            flex-wrap: wrap;
            font-size: var(--fs-xs);
            font-weight: 500;
            letter-spacing: 0.01em;
        }
        .hero-info-strip .strip-item {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            white-space: normal;
            min-width: 0;
            overflow-wrap: anywhere;
        }
        .hero-info-strip .strip-item svg {
            width: 14px;
            height: 14px;
            opacity: 0.85;
            flex-shrink: 0;
        }
        .hero-info-strip .strip-sep {
            width: 1px;
            height: 14px;
            background: rgba(255,255,255,0.3);
            flex-shrink: 0;
        }

        /* Produk favorit di beranda */
        .bestsellers {
            background: #F5EDD8;
            padding: var(--pad-y) var(--pad-x);
        }
        .bestsellers-container { max-width: 1100px; margin: 0 auto; }
        .section-header {
            text-align: center;
            margin-bottom: clamp(1.25rem, 3vw, 2rem);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(0.5rem, 1.5vw, 1rem);
        }
        .section-line { width: clamp(28px, 8vw, 60px); height: 2px; background: var(--red); border-radius: 2px; flex-shrink: 0; }
        .section-title { font-size: var(--fs-title); font-weight: 700; color: var(--text-dark); overflow-wrap: anywhere; }
        .section-sublabel { text-align: center; font-size: 0.8rem; color: var(--text-gray); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.4rem; }
        .section-title-red { text-align: center; font-size: 1.3rem; font-weight: 800; color: var(--red); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 1.5rem; }

        /* Menu grid shared */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 15.5rem), 1fr));
            gap: var(--gap);
        }
        .product-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.28s;
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 14px 36px rgba(0,0,0,0.14); }
        .product-card-img {
            width: 100%;
            aspect-ratio: 1;
            overflow: hidden;
            background: linear-gradient(145deg, #FAF4EF 0%, #F5ECE4 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.65rem;
        }
        .product-card-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.35s ease;
            filter: drop-shadow(0 6px 14px rgba(0,0,0,0.12));
        }
        .product-card:hover .product-card-img img {
            transform: scale(1.08) translateY(-2px);
        }
        .product-card-body { padding: clamp(0.7rem, 2.5vw, 0.9rem) clamp(0.75rem, 2.5vw, 1rem); }
        .product-card-name { font-size: clamp(0.78rem, 2.2vw, 0.88rem); font-weight: 600; color: var(--text-dark); margin-bottom: 0.4rem; line-height: 1.3; overflow-wrap: anywhere; }
        .product-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: clamp(0.4rem, 1.5vw, 0.5rem);
            margin-top: 0.6rem;
            flex-wrap: wrap;
        }
        .product-card-price {
            display: inline-flex;
            align-items: center;
            min-height: var(--tap-min);
            background: var(--red);
            color: var(--white);
            font-size: clamp(0.7rem, 2vw, 0.76rem);
            font-weight: 700;
            padding: 0.25rem clamp(0.6rem, 2vw, 0.9rem);
            border-radius: 20px;
            text-align: center;
        }
        .btn-pesan-item {
            background: #FFF0F2;
            color: var(--red);
            border: 1.5px solid var(--red);
            padding: 0.25rem clamp(0.6rem, 2vw, 0.9rem);
            min-height: var(--tap-min);
            border-radius: 20px;
            font-size: clamp(0.7rem, 2vw, 0.75rem);
            font-weight: 700;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            text-align: center;
        }
        .btn-pesan-item:hover {
            background: var(--red);
            color: var(--white);
            transform: scale(1.04);
            box-shadow: 0 4px 12px rgba(200,16,46,0.25);
        }
        .btn-pesan-item:active { transform: scale(0.96); }
        .btn-pesan-item.added {
            background: #059669;
            color: #fff;
            border-color: #059669;
        }

        /* ── FLOATING CART BAR ── */
        .cart-bar {
            position: fixed;
            bottom: calc(clamp(0.6rem, 2vw, 1.25rem) + env(safe-area-inset-bottom));
            left: 50%;
            transform: translateX(-50%);
            background: var(--red);
            color: var(--white);
            padding: clamp(0.55rem, 2vw, 0.75rem) clamp(0.75rem, 2.5vw, 1.25rem);
            border-radius: 50px;
            box-shadow: 0 10px 32px rgba(0,0,0,0.35);
            z-index: 1050;
            width: calc(100% - clamp(1rem, 4vw, 2.5rem));
            max-width: 480px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            animation: cartPop 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes cartPop {
            from { transform: translate(-50%, 40px); opacity: 0; }
            to { transform: translate(-50%, 0); opacity: 1; }
        }
        .cart-bar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: clamp(0.5rem, 2vw, 1rem);
            width: 100%;
            flex-wrap: wrap;
        }
        .cart-bar-info {
            display: flex;
            align-items: center;
            gap: clamp(0.5rem, 2vw, 0.75rem);
            min-width: 0;
            flex: 1 1 9rem;
            cursor: pointer;
        }
        .cart-icon {
            font-size: clamp(1.05rem, 3vw, 1.3rem);
            background: rgba(255,255,255,0.2);
            width: clamp(34px, 9vw, 38px);
            height: clamp(34px, 9vw, 38px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cart-bar-info strong {
            font-size: var(--fs-sm);
            font-weight: 700;
            display: block;
            line-height: 1.2;
        }
        .cart-total-price {
            font-size: var(--fs-xs);
            color: rgba(255,255,255,0.85);
        }
        .btn-cart-view {
            background: var(--white);
            color: var(--red);
            border: none;
            padding: 0.5rem clamp(0.8rem, 2.5vw, 1.1rem);
            min-height: var(--tap-min);
            border-radius: 30px;
            font-weight: 700;
            font-size: var(--fs-sm);
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Poppins', sans-serif;
            white-space: nowrap;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }
        .btn-cart-view:hover {
            background: #FFF0F2;
            transform: scale(1.03);
        }

        /* ── ORDER MODAL ── */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
        }
        .modal-overlay.open {
            opacity: 1;
            visibility: visible;
        }
        .modal-box {
            background: var(--white);
            border-radius: 20px;
            width: 100%;
            max-width: min(100%, 520px);
            max-height: min(90dvh, 760px);
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 60px rgba(0,0,0,0.35);
            overflow: hidden;
            transform: translateY(20px) scale(0.97);
            transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .modal-overlay.open .modal-box {
            transform: translateY(0) scale(1);
        }
        .modal-header {
            padding: clamp(0.75rem, 2.5vw, 1rem) clamp(0.9rem, 3vw, 1.25rem);
            background: #FFF5F6;
            border-bottom: 1.5px solid #FEE2E2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-title {
            font-size: var(--fs-lg);
            font-weight: 800;
            color: var(--red);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-close-modal {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: #888;
            width: var(--tap-min);
            height: var(--tap-min);
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .btn-close-modal:hover { background: #FEE2E2; color: var(--red); }
        .modal-body {
            padding: clamp(0.9rem, 3vw, 1.25rem);
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            flex: 1;
        }
        .modal-body::-webkit-scrollbar {
            display: none;
        }
        .order-items-list {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            margin-bottom: 1.15rem;
        }
        .order-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: clamp(0.55rem, 2vw, 0.65rem) clamp(0.65rem, 2.5vw, 0.85rem);
            background: #FAFAFA;
            border: 1px solid #EBEBEB;
            border-radius: 12px;
            gap: 0.75rem;
        }
        .order-item-info {
            flex: 1;
            min-width: 0;
        }
        .order-item-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .order-item-price {
            font-size: 0.75rem;
            color: var(--text-gray);
        }
        .order-qty-control {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-qty {
            width: var(--tap-min);
            height: var(--tap-min);
            border-radius: 6px;
            border: 1px solid #DDD;
            background: #fff;
            color: var(--text-dark);
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            transition: all 0.15s;
        }
        .btn-qty:hover {
            background: var(--red);
            border-color: var(--red);
            color: #fff;
        }
        .order-qty-val {
            font-size: 0.85rem;
            font-weight: 700;
            min-width: 20px;
            text-align: center;
        }
        .order-item-subtotal {
            font-size: var(--fs-sm);
            font-weight: 700;
            color: var(--red);
            min-width: 0;
            text-align: right;
        }
        .btn-del-item {
            background: none;
            border: none;
            color: #DC2626;
            cursor: pointer;
            font-size: 0.95rem;
            min-width: var(--tap-min);
            min-height: var(--tap-min);
            border-radius: 4px;
        }
        .btn-del-item:hover {
            background: #FEE2E2;
        }
        .order-empty-state {
            text-align: center;
            padding: 2rem 1rem;
            color: var(--text-gray);
            font-size: 0.88rem;
        }
        .order-summary-box {
            background: #FFF7F8;
            border: 1.5px solid #FEE2E2;
            border-radius: 12px;
            padding: 0.85rem 1rem;
            margin-bottom: 1.25rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
            color: var(--text-gray);
            margin-bottom: 0.35rem;
        }
        .summary-row.total-highlight {
            font-size: 0.95rem;
            color: var(--text-dark);
            font-weight: 800;
            border-top: 1px dashed #FECACA;
            padding-top: 0.5rem;
            margin-top: 0.5rem;
            margin-bottom: 0;
        }
        .summary-row.total-highlight strong {
            color: var(--red);
            font-size: 1.15rem;
        }
        .order-form-box {
            border-top: 1px solid #ECECEC;
            padding-top: 1rem;
        }
        .order-form-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--red);
            margin-bottom: 0.75rem;
        }
        .order-form-group {
            margin-bottom: 0.75rem;
        }
        .order-form-group label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.3rem;
        }
        .order-input {
            width: 100%;
            padding: 0.65rem 0.85rem;
            min-height: 46px;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            background: #fff;
            transition: all 0.2s;
        }
        .order-input:focus {
            outline: none;
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(200, 16, 46, 0.1);
        }
        .order-input.is-invalid {
            border-color: #DC2626 !important;
            background: #FFF5F5 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important;
            animation: shake 0.4s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }
        .input-error-msg {
            color: #DC2626;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.35rem;
            display: none;
            align-items: center;
            gap: 0.3rem;
        }

        /* Modern Selectable Tabs for Tipe Pemesanan */
        .order-type-tabs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 9rem), 1fr));
            gap: var(--gap);
            margin-top: 0.25rem;
        }
        .type-tab-card {
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            padding: 0.65rem 0.85rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.2s ease;
            background: #fff;
            user-select: none;
        }
        .type-tab-card:hover {
            border-color: #CBD5E1;
            background: #F8FAFC;
        }
        .type-tab-card.active {
            border-color: var(--red);
            background: #FFF5F6;
        }
        .type-tab-card .tab-icon {
            font-size: 1.25rem;
        }
        .type-tab-card .tab-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.2;
        }
        .type-tab-card.active .tab-title {
            color: var(--red);
        }
        .type-tab-card .tab-sub {
            font-size: 0.68rem;
            color: var(--text-gray);
            margin-top: 1px;
        }
        .modal-footer {
            padding: clamp(0.75rem, 2.5vw, 1rem) clamp(0.9rem, 3vw, 1.25rem) calc(clamp(0.75rem, 2.5vw, 1rem) + env(safe-area-inset-bottom));
            border-top: 1px solid #ECECEC;
            background: #FAFAFA;
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .btn-order-system {
            flex: 1 1 10rem;
            background: var(--red);
            color: #fff;
            border: none;
            padding: 0.75rem 1rem;
            min-height: var(--tap-min);
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.86rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: all 0.2s;
            font-family: 'Poppins', sans-serif;
            box-shadow: 0 4px 14px rgba(200, 16, 46, 0.25);
        }
        .btn-order-system:hover {
            background: var(--red-dark);
            transform: translateY(-2px);
        }
        .btn-order-system:disabled {
            opacity: 0.55;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }
        .order-success-panel {
            padding: 2rem 1.25rem 1.5rem;
            text-align: center;
        }
        .order-success-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 0.85rem;
            border-radius: 50%;
            background: #D1FAE5;
            color: #065F46;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }
        .order-success-title {
            margin: 0 0 0.35rem;
            font-size: 1.05rem;
            font-weight: 800;
            color: #065F46;
        }
        .order-success-desc {
            margin: 0 0 0.35rem;
            font-size: 0.86rem;
            color: var(--text-gray);
        }
        .order-success-note {
            margin: 0 0 1.25rem;
            font-size: 0.78rem;
            color: #666;
            line-height: 1.5;
        }
        .order-success-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .order-success-actions .btn-order-system {
            text-decoration: none;
        }
        .btn-order-secondary {
            flex: 1 1 10rem;
            background: #fff;
            color: #444;
            border: 1px solid #E5E7EB;
            padding: 0.75rem 1rem;
            min-height: var(--tap-min);
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.86rem;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
        }
        .btn-order-secondary:hover {
            background: #F5F5F5;
            border-color: #D1D5DB;
        }

        /* ── CUSTOM CONFIRMATION MODAL ── */
        .confirm-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(4px);
            z-index: 2500;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease;
        }
        .confirm-overlay.open {
            opacity: 1;
            visibility: visible;
        }
        .confirm-box {
            background: #fff;
            border-radius: 18px;
            max-width: min(100%, 380px);
            width: 100%;
            padding: clamp(1.25rem, 4vw, 1.75rem) clamp(1rem, 3.5vw, 1.5rem);
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.35);
            transform: scale(0.92);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .confirm-overlay.open .confirm-box {
            transform: scale(1);
        }
        .confirm-icon-wrap {
            width: 54px;
            height: 54px;
            background: #FEE2E2;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 0.85rem;
        }
        .confirm-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 0.4rem;
        }
        .confirm-desc {
            font-size: 0.82rem;
            color: var(--text-gray);
            line-height: 1.5;
            margin-bottom: 1.4rem;
        }
        .confirm-actions {
            display: flex;
            gap: 0.75rem;
        }
        .btn-confirm-cancel {
            flex: 1 1 8rem;
            min-height: var(--tap-min);
            padding: 0.65rem 1rem;
            border-radius: 10px;
            border: 1.5px solid #E2E8F0;
            background: #fff;
            font-size: 0.84rem;
            font-weight: 600;
            color: #64748B;
            cursor: pointer;
            transition: all 0.15s;
            font-family: 'Poppins', sans-serif;
        }
        .btn-confirm-cancel:hover {
            background: #F8FAFC;
            color: var(--text-dark);
        }
        .btn-confirm-ok {
            flex: 1 1 8rem;
            min-height: var(--tap-min);
            padding: 0.65rem 1rem;
            border-radius: 10px;
            border: none;
            background: var(--red);
            font-size: 0.84rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            transition: all 0.15s;
            font-family: 'Poppins', sans-serif;
            box-shadow: 0 4px 12px rgba(200, 16, 46, 0.3);
        }
        .btn-confirm-ok:hover {
            background: var(--red-dark);
        }

        .toast-notif {
            position: fixed;
            top: calc(4rem + env(safe-area-inset-top));
            left: 50%;
            transform: translateX(-50%);
            width: min(90vw, 420px);
            max-width: calc(100vw - 1.5rem);
            background: #1E293B;
            color: #fff;
            padding: clamp(0.6rem, 2vw, 0.75rem) clamp(0.85rem, 3vw, 1.4rem);
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            font-size: 0.84rem;
            font-weight: 600;
            z-index: 3000;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-align: center;
            white-space: normal;
            pointer-events: none;
            animation: toastSlideDown 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes toastSlideDown {
            from { transform: translate(-50%, -20px); opacity: 0; }
            to { transform: translate(-50%, 0); opacity: 1; }
        }

        .btn-cta-full {
            display: block;
            width: 100%;
            max-width: min(100%, 420px);
            margin: clamp(1.25rem, 4vw, 2rem) auto 0;
            background: var(--red);
            color: var(--white);
            padding: 0.9rem clamp(1rem, 3.5vw, 2rem);
            min-height: var(--tap-min);
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.25s;
            box-shadow: 0 4px 18px rgba(200,16,46,0.3);
            text-align: center;
        }
        .btn-cta-full:hover { background: var(--red-dark); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(200,16,46,0.4); }
        .btn-cta-full:focus-visible { outline: 2px solid var(--red); outline-offset: 3px; }
        .btn-pesan-item:focus-visible { outline: 2px solid var(--red); outline-offset: 2px; }

        /* ===================================================
           PAGE: MENU
           =================================================== */
        #page-menu { background: var(--paper); }
        .menu-content {
            max-width: 920px;
            margin: 0 auto;
            padding: var(--pad-y) var(--pad-x) calc(var(--pad-y) + 1rem);
        }
        .menu-header-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--gap);
            margin-bottom: clamp(1.25rem, 3vw, 1.75rem);
            flex-wrap: wrap;
        }
        .menu-header-wrap .menu-intro {
            text-align: left;
            margin-bottom: 0;
            flex: 1 1 16rem;
            min-width: 0;
        }
        .menu-intro h3 { font-size: 1.25rem; font-weight: 800; color: var(--text-dark); text-transform: uppercase; letter-spacing: 0.03em; }
        .menu-intro .city { font-size: 0.95rem; font-weight: 700; color: var(--red); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.35rem; }
        .menu-intro p { font-size: 0.84rem; color: var(--text-gray); line-height: 1.65; max-width: 460px; margin: 0; }

        .menu-search-container {
            width: min(100%, 320px);
            flex: 1 1 14rem;
            max-width: 100%;
        }
        .menu-search-wrap {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }
        .menu-search-wrap .search-icon {
            position: absolute;
            left: 14px;
            font-size: 0.95rem;
            color: #9CA3AF;
            pointer-events: none;
        }
        .menu-search-input {
            width: 100%;
            padding: 0.65rem 2.4rem 0.65rem 2.5rem;
            min-height: 46px;
            border-radius: 50px;
            border: 2px solid rgba(200,16,46,0.2);
            background: var(--white);
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: var(--text-dark);
            outline: none;
            transition: all 0.25s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }
        .menu-search-input:focus {
            border-color: var(--red);
            box-shadow: 0 4px 16px rgba(200,16,46,0.15);
        }
        .btn-search-clear {
            position: absolute;
            right: 4px;
            width: var(--tap-min);
            height: var(--tap-min);
            border-radius: 50%;
            background: #E5E7EB;
            color: #4B5563;
            border: none;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .btn-search-clear:hover {
            background: var(--red);
            color: var(--white);
        }
        .search-result-note {
            font-size: 0.78rem;
            color: var(--red);
            margin-top: 0.4rem;
            padding-left: 0.6rem;
            font-weight: 600;
        }

        .filter-row { display: flex; justify-content: flex-start; gap: clamp(0.4rem, 1.5vw, 0.6rem); flex-wrap: wrap; margin-bottom: clamp(1.25rem, 3vw, 2rem); }
        .filter-btn {
            padding: 0.5rem clamp(0.7rem, 2.5vw, 1.25rem);
            min-height: var(--tap-min);
            border-radius: 50px;
            border: 2px solid var(--red);
            font-size: var(--fs-sm);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.22s;
            background: var(--white);
            color: var(--red);
            font-family: 'Poppins', sans-serif;
            display: inline-flex;
            align-items: center;
        }
        .filter-btn:hover, .filter-btn.active { background: var(--red); color: var(--white); }
        .filter-count {
            display: inline-block;
            font-size: 0.72rem;
            padding: 1px 7px;
            border-radius: 12px;
            background: rgba(200,16,46,0.1);
            color: var(--red);
            margin-left: 6px;
            font-weight: 700;
            transition: all 0.2s;
        }
        .filter-btn:hover .filter-count, .filter-btn.active .filter-count {
            background: rgba(255,255,255,0.28);
            color: var(--white);
        }

        .menu-empty-state {
            text-align: center;
            padding: 3.5rem 1.5rem;
            background: var(--white);
            border-radius: 16px;
            margin: 1.5rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border: 1px dashed rgba(200,16,46,0.2);
        }
        .menu-empty-state .empty-icon {
            font-size: 2.8rem;
            margin-bottom: 0.75rem;
        }
        .menu-empty-state h4 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.35rem;
        }
        .menu-empty-state p {
            font-size: 0.85rem;
            color: var(--text-gray);
            margin-bottom: 1.25rem;
        }
        .btn-reset-filter {
            background: var(--red);
            color: var(--white);
            border: none;
            padding: 0.55rem 1.4rem;
            min-height: var(--tap-min);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.82rem;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Poppins', sans-serif;
        }
        .btn-reset-filter:hover {
            background: var(--red-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(200,16,46,0.25);
        }

        .menu-cat-label {
            text-align: center;
            margin-bottom: 1.2rem;
        }
        .menu-cat-label .sub { font-size: 0.78rem; color: var(--text-gray); text-transform: uppercase; letter-spacing: 0.08em; }
        .menu-cat-label h4 { font-size: 1.25rem; font-weight: 800; text-transform: uppercase; color: var(--text-dark); }
        .menu-cat-label h4 span { color: var(--red); }

        .menu-cat-block { margin-bottom: 0.5rem; }
        .menu-cat-block + .menu-cat-block { margin-top: 2.5rem; }
        .menu-empty { text-align: center; padding: 3rem 1rem; color: var(--text-gray); font-size: 0.9rem; }

        /* ===================================================
           PAGE: TENTANG KAMI — STORYTELLING TIMELINE
           =================================================== */
        #page-tentang {
            background: var(--paper);
        }

        .story-kicker-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 50px;
            padding: 0.3rem 0.85rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #FFF;
            margin-bottom: 0.65rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .story-kicker-pill .kicker-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #FFE2E2;
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
        }

        .story-wrap {
            max-width: 1120px;
            margin: 0 auto;
            padding: var(--pad-y) var(--pad-x) calc(var(--pad-y) + 1rem);
        }

        .story-timeline-container {
            position: relative;
            padding: 1.5rem 0 2rem;
        }

        /* Central Timeline Spine */
        .story-spine {
            position: absolute;
            top: 2rem;
            bottom: 2rem;
            left: 50%;
            width: 2px;
            transform: translateX(-50%);
            background: linear-gradient(180deg, rgba(200, 16, 46, 0.08) 0%, rgba(200, 16, 46, 0.35) 12%, rgba(200, 16, 46, 0.35) 88%, rgba(200, 16, 46, 0.08) 100%);
            z-index: 1;
            border-radius: 2px;
        }
        .story-spine-progress {
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, var(--red) 0%, #E8203A 100%);
            border-radius: 2px;
            opacity: 0.75;
        }

        /* Individual Story Step */
        .story-step {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4.5rem;
            align-items: center;
            margin-bottom: 5.5rem;
            z-index: 2;
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.7s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .story-step.revealed {
            opacity: 1;
            transform: translateY(0);
        }
        .story-step:last-of-type {
            margin-bottom: 3.5rem;
        }

        /* Alternating desktop layout */
        .story-step--left .story-visual {
            order: 1;
        }
        .story-step--left .story-body {
            order: 2;
            padding-left: 0.5rem;
        }
        .story-step--right .story-body {
            order: 1;
            padding-right: 0.5rem;
        }
        .story-step--right .story-visual {
            order: 2;
        }

        /* Center Milestone Marker */
        .story-milestone-marker {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--paper);
            border: 2px solid var(--red);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 4;
            box-shadow: 0 0 0 5px rgba(200, 16, 46, 0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .story-step.revealed .story-milestone-marker {
            box-shadow: 0 0 0 7px rgba(200, 16, 46, 0.15);
        }
        .marker-core {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--red);
        }

        /* Photo Frame with subtle warm border and realistic shadow */
        .story-visual {
            position: relative;
        }
        .story-card-media {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            aspect-ratio: 4/3;
            background: #EFE8DA;
            box-shadow: 0 16px 36px -6px rgba(45, 20, 15, 0.1), 0 0 0 1px rgba(120, 88, 43, 0.12);
            transition: transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.5s ease;
        }
        .story-card-media:hover {
            transform: translateY(-4px);
            box-shadow: 0 22px 45px -8px rgba(45, 20, 15, 0.16), 0 0 0 1px rgba(200, 16, 46, 0.2);
        }
        .story-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .story-card-media:hover img {
            transform: scale(1.04);
        }
        .story-media-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0) 60%, rgba(15, 10, 8, 0.6) 100%);
            pointer-events: none;
        }
        .story-media-tag {
            position: absolute;
            bottom: 14px;
            left: 14px;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: rgba(22, 18, 16, 0.82);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #FFF;
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            font-size: 0.76rem;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 2;
        }

        /* Narrative Story Body */
        .story-meta-row {
            display: flex;
            align-items: baseline;
            gap: 1.15rem;
            margin-bottom: 0.75rem;
        }
        .story-number {
            font-size: 3.25rem;
            font-weight: 800;
            color: var(--red);
            line-height: 1;
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.04em;
            opacity: 0.9;
            display: inline-block;
        }
        .story-badge-wrap {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
        }
        .story-phase-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--red);
            background: rgba(200, 16, 46, 0.08);
            padding: 0.25rem 0.65rem;
            border-radius: 5px;
            border-left: 2px solid var(--red);
            width: fit-content;
        }
        .story-phase-sub {
            font-size: 0.72rem;
            color: #8C7B6C;
            font-weight: 500;
            letter-spacing: 0.03em;
        }
        .story-heading {
            font-size: clamp(1.3rem, 4vw, 1.7rem);
            font-weight: 700;
            color: #1F2937;
            line-height: 1.25;
            margin-bottom: 0.95rem;
            letter-spacing: -0.01em;
        }
        .story-narrative {
            font-size: 0.95rem;
            line-height: 1.82;
            color: #4B5563;
            margin-bottom: 1.35rem;
        }
        .story-detail-note {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            background: #FAF5EA;
            border-left: 3px solid var(--red);
            border-radius: 0 10px 10px 0;
            padding: 0.75rem 1rem;
            border-top: 1px solid rgba(120, 88, 43, 0.08);
            border-right: 1px solid rgba(120, 88, 43, 0.08);
            border-bottom: 1px solid rgba(120, 88, 43, 0.08);
        }
        .story-detail-note .note-icon {
            font-size: 1.15rem;
            line-height: 1.2;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }
        .story-detail-note .note-text {
            font-size: 0.82rem;
            line-height: 1.55;
            color: #5C4B3E;
        }
        .story-detail-note strong {
            color: #1F2937;
            font-weight: 600;
        }

        /* Closing Box */
        .story-closing-box {
            position: relative;
            max-width: 760px;
            margin: 2.5rem auto 0;
            background: #FFFFFF;
            border-radius: 20px;
            padding: 3rem 2.25rem;
            text-align: center;
            border: 1px solid rgba(120, 88, 43, 0.14);
            border-top: 3.5px solid var(--red);
            box-shadow: 0 16px 40px -10px rgba(45, 20, 15, 0.08);
            overflow: hidden;
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.7s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .story-closing-box.revealed {
            opacity: 1;
            transform: translateY(0);
        }
        .closing-subbadge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--red);
            background: rgba(200, 16, 46, 0.08);
            padding: 0.35rem 0.9rem;
            border-radius: 50px;
            margin-bottom: 1rem;
        }
        .closing-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--red);
        }
        .closing-headline {
            font-size: clamp(1.45rem, 3.5vw, 1.95rem);
            font-weight: 800;
            color: #1F2937;
            line-height: 1.25;
            margin-bottom: 0.85rem;
            letter-spacing: -0.015em;
        }
        .closing-paragraph {
            font-size: 0.95rem;
            line-height: 1.75;
            color: #4B5563;
            max-width: 580px;
            margin: 0 auto 1.85rem;
        }
        .closing-cta-wrap {
            display: flex;
            justify-content: center;
        }
        .btn-story-explore {
            background: var(--red);
            color: #FFF;
            border: 2px solid var(--red);
            border-radius: 10px;
            padding: 0.85rem 2rem;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            cursor: pointer;
            min-height: 48px;
            box-shadow: 0 4px 16px rgba(200, 16, 46, 0.25);
            transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
            touch-action: manipulation;
            text-decoration: none;
        }
        .btn-story-explore:hover {
            background: var(--red-dark);
            border-color: var(--red-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(200, 16, 46, 0.35);
        }
        .btn-story-explore:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(200, 16, 46, 0.3);
        }
        .btn-story-explore:focus-visible {
            outline: 2px solid var(--red);
            outline-offset: 2px;
        }

        /* Mobile & Tablet Responsive */
        @media (max-width: 860px) {
            .story-wrap {
                padding: 2.25rem 1.25rem 4rem;
            }
            .story-spine {
                left: 24px;
                transform: none;
            }
            .story-milestone-marker {
                left: 24px;
                transform: translate(-50%, 0);
                top: 0;
                width: 24px;
                height: 24px;
            }
            .story-milestone-marker .marker-core {
                width: 8px;
                height: 8px;
            }
            .story-step {
                display: flex;
                flex-direction: column;
                gap: clamp(1rem, 3vw, 1.4rem);
                padding-left: clamp(2.4rem, 8vw, 3.25rem);
                margin-bottom: clamp(2.5rem, 8vw, 3.75rem);
            }
            .story-step--left .story-visual,
            .story-step--right .story-visual {
                order: 1 !important;
                width: 100%;
            }
            .story-step--left .story-body,
            .story-step--right .story-body {
                order: 2 !important;
                padding: 0 !important;
            }
            .story-card-media {
                aspect-ratio: 16/10;
            }
            .story-heading {
                font-size: 1.45rem;
            }
            .story-number {
                font-size: 2.6rem;
            }
        }
        @media (max-width: 480px) {
            .story-wrap {
                padding: 1.75rem 1rem 3.5rem;
            }
            .story-spine {
                left: 16px;
            }
            .story-milestone-marker {
                left: 16px;
                width: 20px;
                height: 20px;
            }
            .story-step {
                padding-left: clamp(2rem, 7vw, 2.35rem);
                gap: 1.15rem;
                margin-bottom: 3rem;
            }
            .story-number {
                font-size: clamp(1.9rem, 8vw, 2.2rem);
            }
            .story-heading {
                font-size: clamp(1.1rem, 5vw, 1.3rem);
            }
            .story-narrative {
                font-size: clamp(0.82rem, 3.2vw, 0.88rem);
                line-height: 1.7;
            }
            .story-closing-box {
                padding: 2.25rem 1.25rem;
                border-radius: 16px;
            }
            .btn-story-explore {
                width: 100%;
                justify-content: center;
            }
        }

        /* Accessibility / prefers-reduced-motion */
        @media (prefers-reduced-motion: reduce) {
            .story-step,
            .story-closing-box,
            .story-card-media,
            .story-card-media img,
            .btn-story-explore {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            .story-spine-progress {
                transition: none !important;
            }
        }

        /* ===================================================
           PAGE: LOKASI & KONTAK & ULASAN
           =================================================== */
        #page-kontak { background: var(--paper); }
        .kontak-content-wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: var(--pad-y) var(--pad-x) calc(var(--pad-y) + 1rem);
        }
        .page-banner-chips {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin-top: 0.85rem;
        }
        .banner-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            padding: 0.35rem 0.9rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.28);
        }
        .kontak-subtitle {
            text-align: center;
            color: var(--text-gray);
            font-size: 0.92rem;
            margin-bottom: 2rem;
            max-width: 620px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 20rem), 1fr));
            gap: clamp(1rem, 3vw, 1.75rem);
            align-items: stretch;
            margin-bottom: 2.5rem;
        }
        .contact-col {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .contact-card {
            background: var(--white);
            border-radius: 18px;
            padding: clamp(1.1rem, 3.5vw, 1.75rem);
            box-shadow: 0 4px 22px rgba(0,0,0,0.06);
            border: 1px solid rgba(200, 16, 46, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            position: relative;
            overflow: hidden;
        }
        .contact-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .contact-card.highlight {
            border-left: 4px solid var(--red);
        }
        .contact-card h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .contact-card h4 .ico {
            font-size: 1.25rem;
            line-height: 1;
        }
        .contact-wa-wrap {
            display: flex;
            align-items: center;
            gap: clamp(0.55rem, 2vw, 0.85rem);
            flex-wrap: wrap;
        }
        .contact-wa-num {
            background: var(--cream);
            border: 1px solid var(--cream-dark);
            border-radius: 10px;
            padding: 0.75rem clamp(0.75rem, 2.5vw, 1.1rem);
            font-size: clamp(0.88rem, 3vw, 1.05rem);
            min-width: 0;
            overflow-wrap: anywhere;
            font-weight: 700;
            color: var(--text-dark);
            font-family: monospace;
            letter-spacing: 0.05em;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-wa {
            background: #25D366;
            color: var(--white);
            padding: 0.75rem clamp(0.9rem, 3vw, 1.4rem);
            min-height: var(--tap-min);
            border-radius: 10px;
            font-weight: 700;
            font-size: var(--fs-sm);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.25s;
            box-shadow: 0 4px 14px rgba(37,211,102,0.3);
        }
        .btn-wa:hover {
            background: #1ebe5d;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37,211,102,0.4);
            color: var(--white);
        }
        .wa-status-hint {
            font-size: 0.78rem;
            color: var(--text-gray);
            margin-top: 0.65rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .info-list { display: flex; flex-direction: column; gap: 0.85rem; }
        .info-item { display: flex; align-items: flex-start; gap: 0.75rem; font-size: 0.88rem; color: var(--text-dark); line-height: 1.55; }
        .info-item .ico {
            font-size: 1.1rem;
            flex-shrink: 0;
            margin-top: 2px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(200, 16, 46, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-copy-address {
            background: none;
            border: none;
            color: var(--red);
            font-size: var(--fs-xs);
            font-weight: 600;
            cursor: pointer;
            min-width: var(--tap-min);
            min-height: var(--tap-min);
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 6px;
            text-decoration: underline;
            transition: opacity 0.2s;
        }
        .btn-copy-address:hover { opacity: 0.75; }

        /* Fasilitas warung chips */
        .facility-title {
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-gray);
            margin-top: 1.1rem;
            margin-bottom: 0.6rem;
        }
        .facility-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .facility-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--cream);
            color: var(--text-dark);
            border: 1px solid rgba(200, 16, 46, 0.12);
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 500;
        }

        /* Map box */
        .map-card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .map-box {
            background: #e5e3df;
            border-radius: 14px;
            height: clamp(220px, 45vw, 330px);
            width: 100%;
            margin-top: 0.75rem;
            border: 1px solid rgba(0,0,0,0.08);
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.06);
            overflow: hidden;
            position: relative;
            flex: 1;
        }
        .map-box iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }
        .btn-open-maps {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--red);
            color: var(--white);
            border: 1px solid var(--red);
            padding: 0.55rem clamp(0.75rem, 2.5vw, 1.1rem);
            min-height: var(--tap-min);
            border-radius: 8px;
            font-size: var(--fs-sm);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            white-space: normal;
            box-shadow: 0 4px 12px rgba(200, 16, 46, 0.25);
        }
        .btn-open-maps:hover {
            background: var(--red-dark);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(200, 16, 46, 0.35);
        }

        /* ===================================================
           BAGIAN ULASAN PENGUNJUNG
           =================================================== */
        .reviews-section {
            background: var(--white);
            border-radius: 22px;
            padding: var(--pad-y) var(--pad-x);
            box-shadow: 0 6px 28px rgba(0,0,0,0.07);
            border: 1px solid rgba(200, 16, 46, 0.08);
            margin-top: 1rem;
        }
        .reviews-header-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: clamp(0.75rem, 2vw, 1.5rem);
            margin-bottom: clamp(1.25rem, 3vw, 2rem);
            flex-wrap: wrap;
            border-bottom: 2px solid var(--cream);
            padding-bottom: 1.25rem;
        }
        .reviews-title-block h3 {
            font-size: clamp(1.1rem, 3.2vw, 1.35rem);
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .reviews-title-block p {
            font-size: 0.86rem;
            color: var(--text-gray);
            margin: 0;
            line-height: 1.5;
        }
        .reviews-summary-badge {
            background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
            border: 1px solid #FDE68A;
            border-radius: 14px;
            padding: clamp(0.55rem, 2vw, 0.75rem) clamp(0.75rem, 2.5vw, 1.25rem);
            max-width: 100%;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            box-shadow: 0 2px 10px rgba(245, 158, 11, 0.12);
        }
        .summary-score {
            font-size: 1.8rem;
            font-weight: 800;
            color: #B45309;
            line-height: 1;
        }
        .summary-details {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .summary-stars {
            color: #F59E0B;
            font-size: 0.95rem;
            letter-spacing: 2px;
        }
        .summary-count {
            font-size: 0.74rem;
            color: #92400E;
            font-weight: 600;
        }

        /* Sub-grid ulasan: Kiri Form, Kanan Feed List */
        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 19rem), 1fr));
            gap: clamp(1rem, 3vw, 2rem);
            align-items: start;
        }
        .review-form-card {
            background: var(--cream);
            border: 1px solid var(--cream-dark);
            border-radius: 18px;
            padding: clamp(1.1rem, 3.5vw, 1.75rem);
            box-shadow: 0 4px 16px rgba(0,0,0,0.03);
        }
        .review-form-card h4 {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .review-form-card .form-desc {
            font-size: 0.82rem;
            color: var(--text-gray);
            margin-bottom: 1.25rem;
            line-height: 1.55;
        }

        .review-field-group {
            margin-bottom: 1.15rem;
        }
        .review-label {
            display: block;
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.45rem;
        }
        .review-label span.req { color: var(--red); }
        .review-input, .review-textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            min-height: 46px;
            border-radius: 10px;
            border: 1.5px solid rgba(0,0,0,0.12);
            background: var(--white);
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: var(--text-dark);
            outline: none;
            transition: all 0.25s;
            box-sizing: border-box;
        }
        .review-input:focus, .review-textarea:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(200, 16, 46, 0.12);
        }

        /* Interactive Star Rating Picker */
        .star-picker-wrap {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            flex-wrap: wrap;
            background: var(--white);
            padding: 0.65rem 1rem;
            border-radius: 10px;
            border: 1.5px solid rgba(0,0,0,0.1);
        }
        .star-picker {
            display: flex;
            flex-wrap: wrap;
            gap: clamp(0.2rem, 1vw, 0.35rem);
        }
        .star-btn {
            background: none;
            border: none;
            font-size: clamp(1.4rem, 5vw, 1.7rem);
            color: #D1D5DB;
            cursor: pointer;
            min-width: var(--tap-min);
            min-height: var(--tap-min);
            padding: 0;
            line-height: 1;
            transition: transform 0.15s ease, color 0.15s ease;
            user-select: none;
        }
        .star-btn:hover {
            transform: scale(1.25);
        }
        .star-btn.active, .star-btn.hover {
            color: #F59E0B;
            text-shadow: 0 2px 8px rgba(245, 158, 11, 0.4);
        }
        .star-label-text {
            font-size: 0.82rem;
            font-weight: 700;
            color: #B45309;
        }

        .btn-submit-review {
            width: 100%;
            background: var(--red);
            color: var(--white);
            border: none;
            padding: 0.85rem 1.5rem;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.92rem;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.25s;
            box-shadow: 0 4px 16px rgba(200, 16, 46, 0.3);
            margin-top: 0.5rem;
        }
        .btn-submit-review:hover {
            background: var(--red-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(200, 16, 46, 0.4);
        }
        .btn-submit-review:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Review Feed Container & Cards */
        .reviews-feed-wrap {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .reviews-feed-scroll {
            max-height: min(540px, 60dvh);
            overflow-y: auto;
            padding-right: 0.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .reviews-feed-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .reviews-feed-scroll::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.03);
            border-radius: 10px;
        }
        .reviews-feed-scroll::-webkit-scrollbar-thumb {
            background: rgba(200, 16, 46, 0.2);
            border-radius: 10px;
        }
        .reviews-feed-scroll::-webkit-scrollbar-thumb:hover {
            background: var(--red);
        }

        .review-item-card {
            background: var(--cream);
            border: 1px solid rgba(200, 16, 46, 0.08);
            border-radius: 16px;
            padding: clamp(0.9rem, 3vw, 1.25rem) clamp(0.85rem, 3vw, 1.4rem);
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
        }
        .review-item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            background: #FFFBF8;
        }
        .review-item-card.is-new {
            animation: highlightNewReview 1.5s ease-out;
            border-left: 4px solid var(--red);
        }
        @keyframes highlightNewReview {
            0% { transform: scale(0.96); opacity: 0; background: #FEF2F2; }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); opacity: 1; }
        }

        .review-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.65rem;
        }
        .review-author-wrap {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .review-avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--red) 0%, #E11D48 100%);
            color: var(--white);
            font-weight: 700;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 3px 8px rgba(200, 16, 46, 0.25);
        }
        .review-author-name {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.2;
        }
        .review-verified-badge {
            font-size: 0.7rem;
            color: #059669;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 2px;
        }
        .review-date {
            font-size: var(--fs-xs);
            color: var(--text-gray);
            overflow-wrap: anywhere;
        }
        .review-stars-row {
            color: #F59E0B;
            font-size: 0.88rem;
            margin-bottom: 0.65rem;
            letter-spacing: 2px;
        }
        .review-text-content {
            font-size: 0.86rem;
            color: #374151;
            line-height: 1.6;
            margin: 0;
            font-style: italic;
        }
        .review-empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        /* ===================================================
           FOOTER (shared in every page)
           =================================================== */
        .footer {
            position: relative;
            overflow: hidden;
            background: linear-gradient(160deg, #D41234 0%, var(--red) 42%, var(--red-dark) 100%);
            padding: var(--pad-y) var(--pad-x) 1.5rem;
            color: rgba(255,255,255,0.9);
        }
        .footer-glow {
            position: absolute;
            inset: auto -10% -40% auto;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            pointer-events: none;
        }
        .footer-container { position: relative; z-index: 1; max-width: 1100px; margin: 0 auto; }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr));
            gap: clamp(1.25rem, 3vw, 2.25rem);
            margin-bottom: 2rem;
        }
        .footer-brand { display: flex; align-items: flex-start; gap: 0.75rem; margin-bottom: 1rem; min-width: 0; }
        .footer-logo-circle {
            width: clamp(42px, 10vw, 48px);
            height: clamp(42px, 10vw, 48px);
            background: rgba(255,255,255,0.95);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            padding: 2px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.18);
        }
        .footer-logo-circle img { width: 100%; height: 100%; object-fit: contain; border-radius: 50%; display: block; }
        .footer-brand-text { font-size: var(--fs-sm); font-weight: 700; color: var(--white); text-transform: uppercase; letter-spacing: 0.05em; line-height: 1.3; overflow-wrap: anywhere; }
        .footer-brand-sub { font-size: var(--fs-xs); font-weight: 400; color: rgba(255,255,255,0.78); }
        .footer-desc { font-size: var(--fs-xs); line-height: 1.7; color: rgba(255,255,255,0.82); }
        .footer-col h5 {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .footer-social-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
            margin: 0;
            padding: 0;
        }
        .footer-social-link {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            min-height: 44px;
            padding: 0.3rem 0;
            text-decoration: none;
            color: rgba(255,255,255,0.88);
            transition: color 0.2s ease, transform 0.2s ease;
            cursor: pointer;
        }
        .footer-social-link:hover {
            color: var(--white);
            transform: translateX(3px);
        }
        .footer-social-link:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
            border-radius: 4px;
        }
        .footer-social-icon {
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: rgba(255,255,255,0.72);
            opacity: 0.9;
        }
        .footer-social-link:hover .footer-social-icon {
            color: var(--white);
            opacity: 1;
        }
        .footer-social-text {
            display: grid;
            gap: 0.05rem;
            min-width: 0;
        }
        .footer-social-text strong {
            font-size: 0.82rem;
            font-weight: 700;
            line-height: 1.2;
        }
        .footer-social-text span {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.78);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .footer-contact-item {
            display: grid;
            gap: 0.15rem;
            font-size: var(--fs-sm);
            color: rgba(255,255,255,0.88);
            margin-bottom: 0.85rem;
            min-width: 0;
            overflow-wrap: anywhere;
        }
        .footer-contact-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: rgba(255,255,255,0.7);
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.18);
            padding-top: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .footer-bottom p { font-size: var(--fs-xs); color: rgba(255,255,255,0.72); margin: 0; overflow-wrap: anywhere; }

        /* ===================================================
           BERANDA: intro, menu favorit, lokasi
           =================================================== */
        a.btn-outline, a.btn-primary { text-decoration: none; }

        /* ===================================================
           SECTION: PROMO BANNER CAROUSEL (STYLE SEPERTI TAKAPEDIA)
           =================================================== */
        .promo-banner-section {
            background: var(--paper);
            padding: clamp(1.25rem, 3.5vw, 2.25rem) 0 1.5rem;
            position: relative;
        }
        .promo-banner-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 var(--pad-x);
        }
        .promo-banner-wrapper {
            position: relative;
            border-radius: 22px;
            overflow: hidden;
            touch-action: pan-y;
            background: #141416;
            box-shadow: 0 14px 34px rgba(0,0,0,0.14), 0 2px 6px rgba(0,0,0,0.06);
            border: 1px solid rgba(200,16,46,0.18);
            aspect-ratio: 21 / 8;
            min-height: clamp(180px, 28vw, 240px);
            max-height: 380px;
        }
        .promo-banner-track {
            position: relative;
            width: 100%;
            height: 100%;
        }
        .promo-banner-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            z-index: 0;
        }
        .promo-banner-slide.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            z-index: 2;
        }
        .promo-banner-slide.leaving {
            z-index: 1;
        }
        .promo-banner-slide.dragging {
            z-index: 3;
            will-change: transform;
        }
        .promo-banner-card {
            display: block;
            width: 100%;
            height: 100%;
            position: relative;
            text-decoration: none;
            color: inherit;
            overflow: hidden;
        }
        .promo-banner-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }
        .promo-banner-veil {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(18,18,22,0.26) 0%, rgba(18,18,22,0.08) 48%, rgba(18,18,22,0.2) 100%);
            pointer-events: none;
            z-index: 1;
        }

        @media (max-width: 768px) {
            .promo-banner-section {
                padding: 1.25rem 0 0.75rem;
            }
            .promo-banner-wrapper {
                border-radius: 16px;
                aspect-ratio: 16 / 9;
                min-height: 200px;
            }
        }

        /* ===================================================
           SECTION: CAROUSEL ULASAN
           =================================================== */
        .reviews-carousel-section {
            background: var(--paper-deep);
            padding: var(--pad-y) 0 calc(var(--pad-y) + 0.25rem);
            border-top: 1px solid rgba(200,16,46,0.1);
            overflow: hidden;
        }
        .reviews-carousel-head {
            max-width: 1100px;
            margin: 0 auto clamp(0.75rem, 2vw, 1.5rem);
            padding: 0 var(--pad-x);
            text-align: center;
        }
        .reviews-carousel-head h2 {
            font-size: clamp(1.2rem, 3vw, 1.6rem);
            font-weight: 800;
            color: var(--text-dark);
            margin: 0;
            letter-spacing: -0.01em;
        }
        .reviews-carousel-head h2 span {
            color: var(--red);
        }
        .reviews-swipe-hint {
            margin-top: 0.45rem;
            font-size: 0.75rem;
            color: var(--text-gray);
        }
        /* Track bergulir */
        .reviews-carousel-track-wrap {
            overflow-x: auto;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding: 0.5rem var(--pad-x) 1rem;
            /* Snap per kartu */
            scroll-snap-type: x mandatory;
        }
        .reviews-carousel-track-wrap::-webkit-scrollbar { display: none; }
        .reviews-carousel-track {
            display: flex;
            gap: 1rem;
            width: max-content;
            align-items: stretch;
        }
        /* Kartu ulasan */
        .rc-card {
            background: var(--white);
            border: 1px solid rgba(200,16,46,0.09);
            border-radius: 16px;
            padding: clamp(1rem, 3vw, 1.4rem) clamp(1rem, 3vw, 1.5rem);
            width: min(300px, calc(100vw - 2 * var(--pad-x)));
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            scroll-snap-align: start;
            transition: box-shadow 0.2s ease;
        }
        .rc-card:hover {
            box-shadow: 0 6px 22px rgba(158,12,35,0.1);
        }
        .rc-card-top {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .rc-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--red) 0%, #E11D48 100%);
            color: var(--white);
            font-weight: 700;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .rc-meta {
            min-width: 0;
            flex: 1;
        }
        .rc-name {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--text-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .rc-time {
            font-size: 0.72rem;
            color: var(--text-gray);
            margin-top: 1px;
        }
        .rc-stars {
            color: #F59E0B;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            flex-shrink: 0;
        }
        .rc-text {
            font-size: 0.86rem;
            color: #374151;
            line-height: 1.65;
            margin: 0;
            font-style: italic;
            flex: 1;
            /* Batasi 4 baris */
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .rc-empty {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 var(--pad-x);
            font-size: 0.9rem;
            color: var(--text-gray);
        }
        .home-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.74rem;
            font-weight: 700;
            color: var(--red);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 0.7rem;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            background: rgba(200,16,46,0.1);
            border: 1px solid rgba(200,16,46,0.14);
        }
        .home-heading {
            font-size: clamp(1.45rem, 3vw, 1.85rem);
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.2;
            margin: 0 0 0.85rem;
            letter-spacing: -0.01em;
        }
        .home-lead {
            font-size: var(--fs-md);
            color: #555;
            line-height: 1.7;
            margin: 0;
            max-width: 36rem;
        }
        .home-facts {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0;
            margin: 0;
            padding: 0;
            background: var(--white);
            border: 1.5px solid rgba(200,16,46,0.14);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(158,12,35,0.07);
        }
        .home-facts li {
            display: flex;
            align-items: flex-start;
            gap: clamp(0.55rem, 2vw, 0.85rem);
            padding: clamp(0.75rem, 2.5vw, 1rem) clamp(0.85rem, 2.5vw, 1.15rem);
            border-bottom: 1px solid rgba(200,16,46,0.08);
        }
        .home-facts li:last-child { border-bottom: none; }
        .home-facts .fact-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(200,16,46,0.09);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .home-facts .fact-icon svg {
            width: 16px;
            height: 16px;
            color: var(--red);
        }
        .home-facts .fact-body { display: flex; flex-direction: column; gap: 0.15rem; }
        .home-facts dt,
        .home-facts .fact-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .home-facts .fact-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-dark);
            line-height: 1.45;
        }

        .bestsellers {
            background: linear-gradient(180deg, var(--paper) 0%, var(--paper-deep) 100%);
        }
        .home-menu-head {
            text-align: left;
            margin-bottom: clamp(1.25rem, 3vw, 1.75rem);
            max-width: 36rem;
            padding: clamp(0.85rem, 2.5vw, 1.1rem) clamp(0.9rem, 2.5vw, 1.2rem);
            border-radius: 14px;
            background: rgba(200,16,46,0.05);
            border: 1px solid rgba(200,16,46,0.1);
        }
        .home-menu-head .home-heading { margin-bottom: 0.45rem; }
        .home-menu-head .home-lead { max-width: none; }

        #page-beranda .product-card {
            background: rgba(255,255,255,0.88);
            border: 1px solid rgba(200,16,46,0.1);
            box-shadow: 0 8px 22px rgba(158,12,35,0.07);
        }
        #page-beranda .product-card:hover {
            border-color: rgba(200,16,46,0.22);
            box-shadow: 0 14px 30px rgba(158,12,35,0.14);
        }
        #page-beranda .product-card-img {
            background: linear-gradient(145deg, #FFF8F4 0%, #F8E4DE 100%);
        }

        .home-empty-menu {
            grid-column: 1 / -1;
            text-align: center;
            color: var(--text-gray);
            padding: 2.5rem 1rem;
            font-size: 0.95rem;
            line-height: 1.6;
            border: 1px dashed rgba(200,16,46,0.28);
            border-radius: 12px;
            background: rgba(200,16,46,0.04);
        }

        .home-visit {
            position: relative;
            overflow: hidden;
            background: var(--red-dark);
            color: var(--white);
            padding: var(--pad-y) var(--pad-x);
        }
        /* Hiasan strip diagonal — arah gerak, bukan dekorasi acak */
        .home-visit::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: repeating-linear-gradient(
                -55deg,
                rgba(255,255,255,0.03) 0px,
                rgba(255,255,255,0.03) 1px,
                transparent 1px,
                transparent 28px
            );
            pointer-events: none;
        }
        .home-visit-inner {
            position: relative;
            z-index: 1;
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 18rem), 1fr));
            gap: clamp(1.25rem, 3vw, 2.5rem);
            align-items: center;
        }
        .home-visit h2 {
            font-size: clamp(1.4rem, 3vw, 1.85rem);
            font-weight: 800;
            margin: 0 0 0.55rem;
            letter-spacing: -0.01em;
        }
        .home-visit p {
            font-size: var(--fs-md);
            line-height: 1.65;
            color: rgba(255,255,255,0.88);
            margin: 0;
        }
        .home-visit-detail {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1.25rem;
            margin-top: 0.75rem;
        }
        .home-visit-detail .vd-item {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.78);
        }
        .home-visit-detail .vd-item svg {
            width: 13px;
            height: 13px;
            opacity: 0.72;
            flex-shrink: 0;
        }
        .home-visit-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.7rem;
            justify-content: flex-end;
        }
        .home-visit .btn-primary {
            box-shadow: 0 6px 18px rgba(0,0,0,0.22);
        }
        .home-visit .btn-outline {
            border-color: rgba(255,255,255,0.75);
            background: rgba(255,255,255,0.08);
        }

        .quote-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr)); gap: var(--gap); }
        .quote-item { background: var(--white); border-radius: 12px; padding: clamp(1rem, 3vw, 1.4rem) clamp(0.9rem, 3vw, 1.25rem); border: 1px solid rgba(26,26,26,0.08); }
        .quote-item p { font-size: var(--fs-sm); line-height: 1.7; margin-bottom: 0.9rem; overflow-wrap: anywhere; }
        .quote-item cite { font-size: var(--fs-xs); font-style: normal; font-weight: 700; color: var(--red); overflow-wrap: anywhere; }

        @media (prefers-reduced-motion: reduce) {
            .hero-slide { transition: none; }
            .hero-dot::after { transition: none; }
            .btn-primary, .btn-outline, .btn-cta-full, .btn-pesan-item, .product-card, .product-card-img img {
                transition: none !important;
            }
        }

        /* ===================================================
           SPLASH PEMBUKA: logo + nama, cincin loading, lalu tirai naik
           =================================================== */
        .splash {
            position: fixed; inset: 0; z-index: 5000;
            background: var(--red);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 1.6rem; cursor: pointer;
            transition: transform 0.75s cubic-bezier(0.76, 0, 0.24, 1);
        }
        .splash--out { transform: translateY(-100%); pointer-events: none; }
        .splash-mark { position: relative; width: clamp(120px, 40vw, 168px); height: clamp(120px, 40vw, 168px); display: flex; align-items: center; justify-content: center; }
        .splash-ring { position: absolute; inset: 0; width: 100%; height: 100%; transform: rotate(-90deg); }
        .splash-ring circle { fill: none; stroke-width: 4; stroke-linecap: round; }
        .splash-ring .track { stroke: rgba(255,255,255,0.22); }
        .splash-ring .bar {
            stroke: #fff; stroke-dasharray: 503; stroke-dashoffset: 503;
            animation: splashRing 1.9s 0.3s cubic-bezier(0.65, 0, 0.35, 1) forwards;
        }
        .splash-logo {
            width: clamp(92px, 30vw, 128px);
            height: clamp(92px, 30vw, 128px);
            border-radius: 50%;
            background: #fff; padding: 5px; overflow: hidden;
            box-shadow: 0 14px 40px rgba(0,0,0,0.28);
            transform: scale(0.6); opacity: 0;
            animation: splashPop 0.6s 0.05s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .splash-logo img { width: 100%; height: 100%; object-fit: contain; border-radius: 50%; display: block; }
        .splash-name {
            font-size: clamp(1.5rem, 5vw, 2.2rem); font-weight: 800; color: #fff;
            text-transform: uppercase; letter-spacing: 0.06em; line-height: 1.15; text-align: center;
        }
        .splash-name span { display: block; overflow: hidden; }
        .splash-name span i {
            display: block; font-style: normal; transform: translateY(110%);
            animation: splashRise 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .splash-name span:nth-child(1) i { animation-delay: 0.7s; }
        .splash-name span:nth-child(2) i { animation-delay: 0.85s; }
        @keyframes splashRing { to { stroke-dashoffset: 0; } }
        @keyframes splashPop  { to { transform: scale(1); opacity: 1; } }
        @keyframes splashRise { to { transform: translateY(0); } }
        @media (prefers-reduced-motion: reduce) {
            .splash, .splash-logo, .splash-ring .bar, .splash-name span i { animation: none !important; }
            .splash { transition: opacity 0.3s; }
            .splash-logo { transform: none; opacity: 1; }
            .splash-ring .bar { stroke-dashoffset: 0; }
            .splash-name span i { transform: none; }
            .splash--out { transform: none; opacity: 0; }
        }

        /* ===================================================
           RESPONSIVE
           =================================================== */
        @media (min-width: 601px) and (max-width: 1024px) {
            :root { --nav-h: 64px; }
            .navbar { padding: 0 clamp(1rem, 2.5vw, 2rem); }
            .hero { min-height: calc(100dvh - var(--nav-h)); }
            .hero-container { padding: clamp(2rem, 4vw, 3rem) var(--pad-x) clamp(2.75rem, 5vw, 3.75rem); }
            .hero-title { max-width: 16ch; font-size: clamp(2.1rem, 5vw, 3.3rem); }
            .hero-info-strip .strip-item { white-space: normal; min-width: 0; }
            .cards-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .menu-search-container { max-width: 380px; }
            .promo-banner-wrapper { aspect-ratio: 16 / 8; min-height: 220px; max-height: 320px; }
            .rc-card { width: min(46vw, 300px); }
            .contact-grid { grid-template-columns: repeat(auto-fit, minmax(min(100%, 18rem), 1fr)); }
            .about-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .footer-grid > *:first-child { grid-column: 1 / -1; }
            .cart-bar { max-width: 520px; }
            .modal-box { max-width: min(92vw, 560px); }
            @media (max-width: 768px) {
                :root { --nav-h: 62px; }
                .navbar-nav { display: none; }
                .hamburger { display: inline-flex; min-width: var(--tap-min); min-height: var(--tap-min); }
                .hero-title { font-size: clamp(1.95rem, 6vw, 2.8rem); }
                .cards-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
                .footer-grid { gap: 1.5rem; }
            }
            @media (min-width: 769px) {
                .navbar-nav { display: flex; }
                .navbar-nav a { font-size: 0.74rem; padding: 0.45rem 0.55rem; }
                .hamburger { display: none; }
                .mobile-menu { display: none !important; }
            }
        }
        @media (max-width: 600px) {
            :root {
                --nav-h: 60px;
                --pad-x: clamp(0.75rem, 0.6rem + 1.2vw, 1rem);
                --pad-y: clamp(1.15rem, 1rem + 1.6vw, 1.6rem);
            }
            body::before {
                opacity: 0.42;
                background-size: 70px 100%, 70px 100%, 100% 100%, 100% 100%, 2px 100%, 2px 100%;
                background-position: left top, right top, left top, right top, 4px top, calc(100% - 4px) top;
                -webkit-mask-image: linear-gradient(90deg, #000 0%, #000 4%, transparent 14%, transparent 86%, #000 96%, #000 100%);
                mask-image: linear-gradient(90deg, #000 0%, #000 4%, transparent 14%, transparent 86%, #000 96%, #000 100%);
            }
            .navbar { padding: 0 var(--pad-x); }
            .navbar-nav { display: none; }
            .hamburger { display: inline-flex; min-width: var(--tap-min); min-height: var(--tap-min); padding: 8px 6px; font-size: 0.78rem; }
            .hamburger-bars span { margin: 3px 0; }
            .mobile-menu ul a { min-height: var(--tap-min); display: flex; align-items: center; font-size: var(--fs-sm); }
            .page { top: var(--nav-h); }
            .page-banner { padding: clamp(1rem, 3.5vw, 1.3rem) var(--pad-x); gap: 0.75rem; }
            .page-banner-text h2 { font-size: clamp(1.15rem, 4.8vw, 1.45rem); margin-bottom: 0.25rem; }
            .page-banner-text p { font-size: var(--fs-xs); line-height: 1.45; }
            .page-banner-logo { width: 48px; height: 48px; border-width: 2px; }
            .hero { min-height: calc(100dvh - var(--nav-h)); align-items: flex-end; }
            .hero-container { padding: clamp(1.25rem, 4.5vw, 1.75rem) var(--pad-x) clamp(2.5rem, 7vw, 3.25rem); gap: clamp(0.55rem, 1.8vw, 0.75rem); }
            .hero-title { max-width: calc(100% - 4.5rem); font-size: clamp(1.6rem, 7vw, 2.25rem); text-align: left; }
            .hero-subtitle { font-size: var(--fs-sm); line-height: 1.55; }
            .hero-actions { width: 100%; }
            .hero-actions .btn-primary,
            .hero-actions .btn-outline { flex: 1 1 100%; width: 100%; }
            .hero-stamp { width: clamp(88px, 28vw, 120px); height: clamp(88px, 28vw, 120px); top: clamp(0.5rem, 2vw, 1rem); right: 0.5rem; opacity: 0.85; }
            .hero-scratch { display: none; }
            .hero-info-strip { flex-direction: column; align-items: flex-start; gap: 0.45rem; padding: 0.7rem var(--pad-x); font-size: var(--fs-xs); text-align: left; }
            .hero-info-strip .strip-item { white-space: normal; min-width: 0; overflow-wrap: anywhere; }
            .hero-info-strip .strip-sep { display: none; }
            .bestsellers, .home-intro, .home-visit { padding: var(--pad-y) var(--pad-x); }
            .section-header { flex-wrap: wrap; gap: 0.5rem; }
            .section-line { width: 32px; }
            .section-title { font-size: var(--fs-title); white-space: normal; text-align: center; }
            .home-heading { font-size: clamp(1.25rem, 5.5vw, 1.55rem); }
            .home-menu-head { padding: 0.75rem 0.85rem; margin-bottom: 1rem; }
            .home-lead { font-size: var(--fs-sm); }
            .home-visit h2 { font-size: clamp(1.25rem, 5vw, 1.55rem); }
            .reviews-carousel-head h2 { font-size: clamp(1.05rem, 4.8vw, 1.3rem); }
            .footer { padding: var(--pad-y) var(--pad-x) 1.25rem; }
            .footer-grid { gap: 1.25rem; }
            .cards-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 0.4rem;
                align-items: stretch;
            }
            .product-card {
                display: flex;
                flex-direction: column;
                height: 100%;
                min-width: 0;
                border-radius: 12px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            }
            .product-card-img { padding: 0.3rem; }
            .product-card-body {
                flex: 1;
                display: flex;
                flex-direction: column;
                padding: 0.42rem 0.35rem 0.45rem;
            }
            .product-card-name {
                font-size: 0.7rem;
                line-height: 1.25;
                margin-bottom: 0.25rem;
                min-height: calc(2 * 1.25em);
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .product-card-footer {
                flex-direction: column;
                align-items: stretch;
                gap: 0.25rem;
                margin-top: auto;
                flex-wrap: nowrap;
            }
            .product-card-price {
                justify-content: center;
                min-height: 0;
                padding: 0.18rem 0.35rem;
                border-radius: 999px;
                font-size: 0.64rem;
            }
            .btn-pesan-item {
                width: 100%;
                min-height: var(--tap-min);
                padding: 0.2rem 0.25rem;
                border-radius: 10px;
                font-size: 0.64rem;
                line-height: 1.1;
            }
            .menu-header-wrap { flex-direction: column; align-items: stretch; text-align: center; gap: 1rem; }
            .menu-header-wrap .menu-intro { text-align: center; }
            .menu-header-wrap .menu-intro p { margin: 0 auto; }
            .menu-search-container { width: 100%; max-width: 100%; }
            .btn-search-clear { width: var(--tap-min); height: var(--tap-min); right: 4px; }
            .filter-row { justify-content: flex-start; margin-bottom: 1.25rem; }
            .filter-btn { flex: 1 1 auto; justify-content: center; }
            .promo-banner-wrapper { aspect-ratio: 16 / 9; min-height: clamp(180px, 52vw, 220px); max-height: none; border-radius: 14px; }
            .reviews-section { padding: var(--pad-y) var(--pad-x); }
            .reviews-grid { grid-template-columns: 1fr; }
            .reviews-header-wrap { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
            .reviews-summary-badge { width: 100%; justify-content: center; }
            .reviews-carousel-head { margin-bottom: 0.6rem; }
            .rc-card { width: calc(100vw - 2 * var(--pad-x)); padding: 1.2rem 1.25rem; }
            .home-visit-inner { grid-template-columns: 1fr; gap: 1.25rem; }
            .home-visit-actions { justify-content: flex-start; width: 100%; }
            .home-visit-actions .btn-primary,
            .home-visit-actions .btn-outline { flex: 1 1 100%; }
            .quote-grid { grid-template-columns: 1fr; }
            .contact-grid { grid-template-columns: 1fr; gap: 1.25rem; }
            .contact-wa-wrap { flex-direction: column; align-items: stretch; }
            .contact-wa-num, .btn-wa { width: 100%; justify-content: center; }
            .map-box { height: clamp(220px, 68vw, 280px); }
            .about-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .footer-grid { grid-template-columns: 1fr; gap: 1.5rem; }
            .footer-grid > *:first-child { grid-column: auto; }
            .footer-bottom { flex-direction: column; text-align: center; }
            .menu-content, .about-content-wrap, .kontak-content-wrap { padding: var(--pad-y) var(--pad-x) calc(var(--pad-y) + 1rem); }
            .cart-bar { bottom: calc(clamp(0.6rem, 2vw, 0.85rem) + env(safe-area-inset-bottom)); width: calc(100% - 1.25rem); max-width: none; gap: 0.6rem; flex-wrap: wrap; }
            .cart-bar-content { flex-wrap: wrap; gap: 0.6rem; }
            .cart-bar-info { min-width: 0; flex: 1 1 100%; }
            .btn-cart-view { width: 100%; min-height: var(--tap-min); white-space: normal; }
            .modal-overlay { align-items: flex-end; padding: 0; }
            .modal-box { max-width: 100%; max-height: min(94dvh, 760px); border-radius: 20px 20px 0 0; padding-bottom: env(safe-area-inset-bottom); }
            .modal-header { padding: 0.85rem 1rem; position: sticky; top: 0; z-index: 2; }
            .modal-body { padding: 1rem; }
            .modal-footer { padding: 0.85rem 1rem calc(0.85rem + env(safe-area-inset-bottom)); }
            .order-item-row { align-items: flex-start; flex-wrap: wrap; }
            .order-item-info { flex: 1 1 100%; }
            .order-qty-control { margin-left: auto; }
            .order-item-subtotal { min-width: 0; }
            .order-success-actions .btn-order-system,
            .order-success-actions .btn-order-secondary { flex: 1 1 100%; }
            .toast-notif { max-width: calc(100vw - 1.5rem); border-radius: 14px; text-align: center; }
        }
        @media (min-width: 1025px) {
            :root { --nav-h: 68px; }
            .navbar { padding: 0 var(--pad-x); }
            .navbar-nav { display: flex; }
            .hamburger { display: none; }
            .mobile-menu { display: none !important; }
            .hero { min-height: calc(100dvh - var(--nav-h)); }
            .hero-container { padding: clamp(3rem, 4vw, 3.5rem) var(--pad-x) clamp(3.75rem, 5vw, 4.25rem); }
            .hero-title { max-width: 18ch; font-size: clamp(2.35rem, 4vw, 4.1rem); }
            .hero-info-strip .strip-item { white-space: normal; min-width: 0; }
            .cards-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .product-card-footer { flex-wrap: nowrap; }
            .promo-banner-wrapper { aspect-ratio: 21 / 8; min-height: 240px; max-height: 380px; }
            .rc-card { width: min(300px, calc(100vw - 2 * var(--pad-x))); }
            .home-visit-inner { grid-template-columns: 1.1fr 0.9fr; }
            .quote-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .contact-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .footer-grid { grid-template-columns: 1.45fr 1.05fr 1fr; }
            .footer-grid > *:first-child { grid-column: auto; }
            .modal-box { max-width: min(100%, 520px); }
        }

        /* ===================================================
           MOBILE EKSTRA KECIL — < 380px
           Penyesuaian font dan spacing untuk layar sangat sempit
           =================================================== */
        @media (max-width: 380px) {
            .hero-title { font-size: clamp(1.6rem, 8vw, 2rem); }
            .hero-brand-mark { width: 48px; height: 48px; }
            .hero-stamp { width: 84px; height: 84px; }
            .section-title { font-size: 1.1rem; }
            .cards-grid { gap: 0.3rem; }
            .product-card { border-radius: 10px; }
            .product-card-img { padding: 0.22rem; }
            .product-card-body { padding: 0.34rem 0.28rem 0.38rem; }
            .product-card-name { font-size: 0.64rem; }
            .product-card-price { font-size: 0.6rem; padding: 0.14rem 0.25rem; }
            .btn-pesan-item { font-size: 0.6rem; padding: 0.18rem 0.15rem; }
            .rc-card { width: calc(100vw - 2 * var(--pad-x)); padding: 1rem; }
            .story-heading { font-size: 1.15rem; }
            .footer-grid { gap: 1.25rem; }
            .footer-social-link { padding: 0.5rem 0.6rem; }
            .contact-card { padding: 1.1rem 0.9rem; }
            .contact-wa-num { font-size: 0.84rem; padding: 0.6rem 0.7rem; }
            .btn-wa { padding: 0.6rem 0.9rem; }
        }

        /* ===================================================
           SAFE-AREA: iPhone notch dan Android gesture bar
           =================================================== */
        @supports (padding-bottom: env(safe-area-inset-bottom)) {
            .mobile-menu {
                padding-bottom: calc(0.75rem + env(safe-area-inset-bottom));
            }
        }
    </style>
</head>
<body>

{{-- SPLASH PEMBUKA --}}
<div class="splash" id="splash" aria-label="Memuat Angkringan Sekota">
    <div class="splash-mark">
        <svg class="splash-ring" viewBox="0 0 168 168" aria-hidden="true">
            <circle class="track" cx="84" cy="84" r="80"/>
            <circle class="bar" cx="84" cy="84" r="80"/>
        </svg>
        <div class="splash-logo">
            <img src="{{ $profil->logo_url ?? asset('images/logo.png') }}" alt="{{ $profil->nama_usaha ?? 'Angkringan Sekota' }}" width="128" height="128">
        </div>
    </div>
    <div class="splash-name"><span><i>Angkringan</i></span><span><i>Sekota</i></span></div>
</div>
<noscript><style>.splash { display: none; }</style></noscript>

{{-- ============================================================
     NAVBAR — always fixed, z-index 1000
     ============================================================ --}}
<nav class="navbar" id="navbar">
    <a class="navbar-brand" href="#page-beranda" data-page="beranda">
        <div class="navbar-logo-circle">
            <img src="{{ $profil->logo_url ?? asset('images/logo.png') }}" alt="{{ $profil->nama_usaha ?? 'Angkringan Sekota' }}" width="56" height="56">
        </div>
        <div class="navbar-brand-text">Angkringan<br><span style="font-size:.95em">Sekota</span></div>
    </a>
    <ul class="navbar-nav" id="navLinks">
        <li><a class="active" href="#page-beranda" data-page="beranda">Beranda</a></li>
        <li><a href="#page-menu" data-page="menu">Menu</a></li>
        <li><a href="#page-tentang" data-page="tentang">Tentang Kami</a></li>
        <li><a href="#page-kontak" data-page="kontak">Lokasi &amp; Kontak</a></li>
    </ul>
    <button class="hamburger" id="hamburgerBtn" type="button" aria-label="Buka menu navigasi" aria-controls="mobileMenu" aria-expanded="false">
        <span class="hamburger-bars" aria-hidden="true"><span></span><span></span><span></span></span>
        <span class="hamburger-label">Menu</span>
    </button>
</nav>

{{-- Mobile dropdown --}}
<div class="mobile-menu" id="mobileMenu">
    <ul id="mobileNavLinks">
        <li><a class="active" href="#page-beranda" data-page="beranda">Beranda</a></li>
        <li><a href="#page-menu" data-page="menu">Menu</a></li>
        <li><a href="#page-tentang" data-page="tentang">Tentang Kami</a></li>
        <li><a href="#page-kontak" data-page="kontak">Lokasi &amp; Kontak</a></li>
    </ul>
</div>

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

    @include('partials._footer')
</div>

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

    @include('partials._footer')
</div>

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

    @include('partials._footer')
</div>

{{-- ==============================================================
     PAGE: LOKASI & KONTAK
     ============================================================== --}}
@include('partials._kontak')
{{-- ==============================================================
     FLOATING CART BAR & MODAL PESANAN
     ============================================================== --}}
<div id="cartBar" class="cart-bar" style="display: none;">
    <div class="cart-bar-content">
        <div class="cart-bar-info" onclick="bukaModalPesanan()">
            <span class="cart-icon">🛒</span>
            <div>
                <strong id="cartItemCount">0 Menu Dipilih</strong>
                <div id="cartTotalPrice" class="cart-total-price">Rp 0</div>
            </div>
        </div>
        <button type="button" class="btn-cart-view" onclick="bukaModalPesanan()">
            Lihat Pesanan (<span id="cartBadgeCount">0</span>) →
        </button>
    </div>
</div>

<!-- Modal Rincian Pesanan -->
<div id="orderModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title" id="orderModalTitle">
                <span>🛒</span> Pesanan Makanan &amp; Minuman
            </div>
            <button type="button" class="btn-close-modal" id="btnCloseOrderModalHeader" onclick="tutupModalPesanan()" aria-label="Tutup">✕</button>
        </div>

        <div class="modal-body">
            <!-- List Item yang dipesan -->
            <div id="orderItemsContainer" class="order-items-list">
                <!-- Diisi via JS -->
            </div>

            <!-- Ringkasan Total -->
            <div class="order-summary-box">
                <div class="summary-row">
                    <span>Total Item:</span>
                    <strong id="modalTotalItems">0 porsi</strong>
                </div>
                <div class="summary-row total-highlight">
                    <span>Total Pembayaran:</span>
                    <strong id="modalTotalPrice">Rp 0</strong>
                </div>
            </div>

            <!-- Form Pemesan -->
            <div class="order-form-box">
                <h5 class="order-form-title">Data Pemesan</h5>
                <div class="order-form-group">
                    <label>Nama Pemesan <span style="color:#DC2626">*</span></label>
                    <input type="text" id="orderNama" class="order-input" placeholder="Masukkan nama Anda..." autocomplete="off">
                    <div id="orderNamaError" class="input-error-msg">⚠️ Mohon masukkan nama pemesan terlebih dahulu.</div>
                </div>

                <div class="order-form-group">
                    <label>Tipe Pemesanan</label>
                    <div class="order-type-tabs">
                        <div id="typeTabDineIn" class="type-tab-card active" onclick="pilihTipePemesanan('dine_in')">
                            <span class="tab-icon">🪑</span>
                            <div>
                                <div class="tab-title">Makan di Tempat</div>
                                <div class="tab-sub">Dine-in di angkringan</div>
                            </div>
                        </div>
                        <div id="typeTabTakeaway" class="type-tab-card" onclick="pilihTipePemesanan('takeaway')">
                            <span class="tab-icon">🥡</span>
                            <div>
                                <div class="tab-title">Bawa Pulang</div>
                                <div class="tab-sub">Takeaway / bungkus</div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="orderTypeValue" value="dine_in">
                </div>

                @if($pengaturanTransaksi->pengiriman_aktif)
                <div class="order-type-tabs" style="margin-top:.75rem">
                    <div id="typeTabKirim" class="type-tab-card" onclick="pilihTipePemesanan('pengiriman')">
                        <span class="tab-icon">🛵</span>
                        <div>
                            <div class="tab-title">Dikirim</div>
                            <div class="tab-sub">Area: {{ $pengaturanTransaksi->area_pengiriman ?: 'Hubungi kami' }}</div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="order-form-group" id="orderAlamatGroup" style="display:none">
                    <label>Alamat Pengiriman <span style="color:#DC2626">*</span></label>
                    <textarea id="orderAlamat" class="order-input" rows="2" placeholder="Nama jalan, nomor rumah, patokan, dan kota..."></textarea>
                </div>

                <div class="order-form-group">
                    <label>Metode Pembayaran <span style="color:#DC2626">*</span></label>
                    <select id="orderMetodeBayar" class="order-input">
                        <option value="tunai">Cash / Tunai (bayar di kasir)</option>
                        @if($pengaturanTransaksi->qrisTersedia())<option value="qris">QRIS (unggah bukti bayar)</option>@endif
                    </select>
                    @if($pengaturanTransaksi->qrisTersedia())
                        <div id="qrisPanel" style="display:none;margin-top:12px;padding:12px;border:1px solid #F3D2D8;border-radius:12px;background:#FFF8F8">
                            <div style="display:flex;gap:12px;align-items:flex-start;flex-wrap:wrap">
                                @if($pengaturanTransaksi->qrisUrl())
                                    <img id="gambarQrisMenu" src="{{ $pengaturanTransaksi->qrisUrl() }}" alt="Kode QRIS {{ $pengaturanTransaksi->qris_nama_merchant ?: 'ANGKRINGAN SEKOTA' }}" title="Klik untuk memperbesar QRIS" style="width:132px;height:132px;max-width:100%;object-fit:contain;background:#fff;border:1px solid #eee;border-radius:8px;padding:6px;cursor:zoom-in">
                                @else
                                    <div style="font-size:.78rem;color:#991B1B">Kode QRIS belum tersedia. Silakan hubungi kasir.</div>
                                @endif
                                <div style="flex:1 1 220px;min-width:0;overflow-wrap:anywhere">
                                    <strong style="font-size:.86rem">QRIS {{ $pengaturanTransaksi->qris_nama_merchant ?: 'ANGKRINGAN SEKOTA' }}</strong>
                                    <div class="hint" style="font-size:.75rem;color:#666;margin-top:3px">Nominal: <span id="qrisTotal">Rp 0</span></div>
                                    <div class="hint" style="font-size:.75rem;color:#666;margin-top:3px">Transfer sesuai nominal, lalu unggah bukti bayar di sini. Setelah divalidasi, pesanan langsung diproses.</div>
                                    <input type="file" id="buktiQris" accept="image/jpeg,image/png,image/webp" class="order-input" style="display:none;margin-top:8px">
                                    <button type="button" id="btnPilihBuktiQris" style="margin-top:8px;border:1px solid #C8102E;background:#fff;color:#C8102E;border-radius:8px;padding:8px 12px;font-weight:700;font-size:.8rem;cursor:pointer">📷 Pilih Foto Bukti</button>
                                    <div id="namaBuktiQris" class="hint" style="font-size:.72rem;color:#666;margin-top:5px">Belum ada foto dipilih.</div>
                                </div>
                            </div>
                        </div>
                        <div id="qrisLightbox" style="display:none;position:fixed;inset:0;z-index:6000;background:rgba(0,0,0,.78);align-items:center;justify-content:center;padding:20px" role="dialog" aria-modal="true" aria-label="Kode QRIS">
                            <div style="position:relative;max-width:min(92vw,520px);width:100%;background:#fff;border-radius:16px;padding:18px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.35)">
                                <button type="button" id="tutupQrisLightbox" aria-label="Tutup" style="position:absolute;top:8px;right:8px;width:44px;height:44px;border:1px solid #E5E7EB;border-radius:50%;background:#fff;color:#111;font-size:1rem;font-weight:700;cursor:pointer">✕</button>
                                <img id="gambarQrisLightbox" src="" alt="Kode QRIS diperbesar" style="width:100%;max-height:72vh;object-fit:contain">
                                <div style="font-size:.78rem;color:#666;margin-top:8px">Klik di luar gambar atau tekan Esc untuk menutup.</div>
                            </div>
                        </div>
                    @endif
                    <div class="hint" style="font-size:.75rem;color:#666;margin-top:.4rem">Cash / tunai dibayarkan di kasir saat pengambilan atau pengiriman.</div>
                </div>

                <div class="order-form-group">
                    <label>Nomor WhatsApp <span style="color:#DC2626">*</span></label>
                    <input type="tel" id="orderWa" class="order-input" placeholder="Contoh: 0812-3456-7890" required>
                    <div class="hint" style="font-size:.75rem;color:#666;margin-top:.4rem">Dipakai untuk verifikasi pembayaran QRIS dan mengecek status pesanan.</div>
                </div>

                <div id="orderStatusMsg" style="display:none;margin-top:0.75rem;padding:0.75rem;border-radius:8px;font-size:0.83rem;font-weight:600;"></div>
            </div>
        </div>

        <div class="modal-footer" id="orderFormFooter">
            <button type="button" class="btn-order-system" id="btnOrderSystem" onclick="kirimPesananSistem()">
                <span>📩</span> Simpan ke Kasir
            </button>
            <button type="button" class="btn-order-clear" onclick="kosongkanPesanan()" title="Kosongkan Keranjang">
                🗑️
            </button>
        </div>

        <div id="orderSuccessPanel" class="order-success-panel" style="display:none">
            <div class="order-success-icon">✅</div>
            <h4 class="order-success-title">Pesanan berhasil dikirim</h4>
            <p class="order-success-desc">Nomor pesanan Anda: <strong id="orderSuccessNomor">-</strong></p>
            <p class="order-success-note" id="orderSuccessNote"></p>
            <div class="order-success-actions">
                <a id="btnCekStatusPesanan" class="btn-order-system" href="{{ route('pesanan.cek') }}" target="_blank" rel="noopener">🔎 Cek Status Pesanan</a>
                <button type="button" class="btn-order-secondary" onclick="tutupModalPesanan()">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Custom Confirmation Modal -->
<div id="confirmDialog" class="confirm-overlay">
    <div class="confirm-box">
        <div class="confirm-icon-wrap">
            <span>🗑️</span>
        </div>
        <h4 class="confirm-title">Kosongkan Keranjang?</h4>
        <p class="confirm-desc">Semua daftar menu yang sudah Anda pilih akan dihapus dari pesanan.</p>
        <div class="confirm-actions">
            <button type="button" class="btn-confirm-cancel" onclick="tutupConfirmDialog()">Batal</button>
            <button type="button" class="btn-confirm-ok" onclick="eksekusiKosongkanPesanan()">Ya, Kosongkan</button>
        </div>
    </div>
</div>

<script>
// =============================================
//  SISTEM KERANJANG & PEMESANAN MENU
// =============================================
let keranjang = {};

function formatRupiah(angka) {
    return 'Rp' + Number(angka).toLocaleString('id-ID');
}

function tambahPesanan(id, nama, harga, kategori, btnEl) {
    if (!keranjang[id]) {
        keranjang[id] = { id, nama, harga, kategori, qty: 1 };
    } else {
        keranjang[id].qty++;
    }

    // Feedback tombol
    if (btnEl) {
        const origText = btnEl.innerHTML;
        btnEl.classList.add('added');
        btnEl.innerHTML = '✓ ' + keranjang[id].qty + 'x';
        setTimeout(() => {
            btnEl.classList.remove('added');
            btnEl.innerHTML = '+ Pesan';
        }, 1000);
    }

    renderKeranjang();
    showToast('✓ ' + nama + ' dimasukkan ke daftar pesanan!');
}

function ubahQty(id, delta) {
    if (!keranjang[id]) return;
    keranjang[id].qty += delta;
    if (keranjang[id].qty <= 0) {
        delete keranjang[id];
    }
    renderKeranjang();
}

function hapusItem(id) {
    if (keranjang[id]) {
        delete keranjang[id];
        renderKeranjang();
    }
}

function kosongkanPesanan() {
    if (Object.keys(keranjang).length === 0) return;
    document.getElementById('confirmDialog').classList.add('open');
}

function tutupConfirmDialog() {
    document.getElementById('confirmDialog').classList.remove('open');
}

function eksekusiKosongkanPesanan() {
    tutupConfirmDialog();
    keranjang = {};
    renderKeranjang();
    tutupModalPesanan();
    showToast('🗑️ Keranjang pesanan telah dikosongkan.');
}

function hitungTotal() {
    let totalQty = 0;
    let totalPrice = 0;
    for (const key in keranjang) {
        totalQty += keranjang[key].qty;
        totalPrice += (keranjang[key].harga * keranjang[key].qty);
    }
    return { totalQty, totalPrice };
}

function renderKeranjang() {
    const { totalQty, totalPrice } = hitungTotal();
    const cartBar = document.getElementById('cartBar');
    const badgeCount = document.getElementById('cartBadgeCount');
    const itemCount = document.getElementById('cartItemCount');
    const totalPriceEl = document.getElementById('cartTotalPrice');

    if (totalQty > 0) {
        cartBar.style.display = 'flex';
        badgeCount.textContent = totalQty;
        itemCount.textContent = totalQty + ' Menu Dipilih';
        totalPriceEl.textContent = formatRupiah(totalPrice);
    } else {
        cartBar.style.display = 'none';
    }

    // Render di dalam Modal
    const container = document.getElementById('orderItemsContainer');
    const modalTotalItems = document.getElementById('modalTotalItems');
    const modalTotalPrice = document.getElementById('modalTotalPrice');
    const qrisTotal = document.getElementById('qrisTotal');
    const btnOrderSystem = document.getElementById('btnOrderSystem');

    modalTotalItems.textContent = totalQty + ' porsi';
    modalTotalPrice.textContent = formatRupiah(totalPrice);
    if (qrisTotal) qrisTotal.textContent = formatRupiah(totalPrice);

    if (totalQty === 0) {
        container.innerHTML = '<div class="order-empty-state">🍽️ Belum ada menu yang dipilih.<br><span style="font-size:0.8rem;color:#888;">Silakan klik "+ Pesan" pada menu makanan atau minuman.</span></div>';
        btnOrderSystem.disabled = true;
        return;
    }

    btnOrderSystem.disabled = false;

    let html = '';
    for (const id in keranjang) {
        const item = keranjang[id];
        const subtotal = item.harga * item.qty;
        html += `
            <div class="order-item-row">
                <div class="order-item-info">
                    <div class="order-item-name">${item.nama}</div>
                    <div class="order-item-price">${formatRupiah(item.harga)}</div>
                </div>
                <div class="order-qty-control">
                    <button type="button" class="btn-qty" onclick="ubahQty(${item.id}, -1)">−</button>
                    <span class="order-qty-val">${item.qty}</span>
                    <button type="button" class="btn-qty" onclick="ubahQty(${item.id}, 1)">+</button>
                </div>
                <div class="order-item-subtotal">${formatRupiah(subtotal)}</div>
                <button type="button" class="btn-del-item" onclick="hapusItem(${item.id})" title="Hapus">✕</button>
            </div>
        `;
    }
    container.innerHTML = html;
}

function resetModalPesanan() {
    const body = document.querySelector('#orderModal .modal-body');
    const footer = document.getElementById('orderFormFooter');
    const panel = document.getElementById('orderSuccessPanel');
    const headerClose = document.getElementById('btnCloseOrderModalHeader');
    const title = document.getElementById('orderModalTitle');
    const nomor = document.getElementById('orderSuccessNomor');
    const note = document.getElementById('orderSuccessNote');
    const cekStatus = document.getElementById('btnCekStatusPesanan');
    const btnOrder = document.getElementById('btnOrderSystem');
    const msg = document.getElementById('orderStatusMsg');

    if (btnOrder) {
        btnOrder.disabled = false;
        btnOrder.innerHTML = '<span>📩</span> Simpan ke Kasir';
    }
    if (msg) msg.style.display = 'none';
    if (body) body.style.display = '';
    if (footer) footer.style.display = '';
    if (panel) panel.style.display = 'none';
    if (headerClose) headerClose.style.display = '';
    if (title) title.innerHTML = '<span>🛒</span> Pesanan Makanan &amp; Minuman';
    if (nomor) nomor.textContent = '-';
    if (note) note.textContent = '';
    if (cekStatus) cekStatus.href = '#';
}

function bukaModalPesanan() {
    resetModalPesanan();
    renderKeranjang();
    const modal = document.getElementById('orderModal');
    modal.classList.add('open');
    document.getElementById('orderStatusMsg').style.display = 'none';
    const err = document.getElementById('orderNamaError');
    if (err) err.style.display = 'none';
    const namaInput = document.getElementById('orderNama');
    if (namaInput) namaInput.classList.remove('is-invalid');
}

function tutupModalPesanan() {
    const modal = document.getElementById('orderModal');
    modal.classList.remove('open');
    window.setTimeout(() => {
        if (!modal.classList.contains('open')) resetModalPesanan();
    }, 260);
}

function pilihTipePemesanan(type) {
    document.getElementById('orderTypeValue').value = type;
    const tabId = type === 'dine_in' ? 'typeTabDineIn' : type === 'takeaway' ? 'typeTabTakeaway' : 'typeTabKirim';
    ['typeTabDineIn', 'typeTabTakeaway', 'typeTabKirim'].forEach(id => document.getElementById(id)?.classList.remove('active'));
    document.getElementById(tabId)?.classList.add('active');

    const alamatGroup = document.getElementById('orderAlamatGroup');
    if (alamatGroup) alamatGroup.style.display = type === 'pengiriman' ? 'block' : 'none';
    document.getElementById('orderAlamat')?.toggleAttribute('required', type === 'pengiriman');
}

function buatTeksPesanan() {
    const namaInput = document.getElementById('orderNama');
    const namaError = document.getElementById('orderNamaError');
    const nama = namaInput ? namaInput.value.trim() : '';

    if (!nama) {
        if (namaInput) {
            namaInput.classList.add('is-invalid');
            namaInput.focus();
        }
        if (namaError) namaError.style.display = 'flex';
        showToast('⚠️ Silakan masukkan nama pemesan terlebih dahulu.');
        return null;
    }

    const { totalQty, totalPrice } = hitungTotal();
    if (totalQty === 0) {
        showToast('⚠️ Keranjang pesanan masih kosong.');
        return null;
    }

    const orderType = document.getElementById('orderTypeValue')?.value || 'dine_in';
    const wa = document.getElementById('orderWa').value.trim();
    const alamat = document.getElementById('orderAlamat')?.value.trim() || '';
    const metodePembayaran = document.getElementById('orderMetodeBayar')?.value || 'tunai';
    const buktiQris = document.getElementById('buktiQris')?.files?.[0] || null;

    if (metodePembayaran === 'qris' && !buktiQris) {
        showToast('⚠️ Foto bukti pembayaran QRIS wajib diunggah.');
        document.getElementById('btnPilihBuktiQris')?.focus();
        return null;
    }

    if (!wa) {
        showToast('⚠️ Nomor WhatsApp wajib diisi untuk verifikasi pesanan.');
        document.getElementById('orderWa')?.focus();
        return null;
    }
    if (orderType === 'pengiriman' && !alamat) {
        showToast('⚠️ Alamat pengiriman wajib diisi.');
        document.getElementById('orderAlamat')?.focus();
        return null;
    }

    const items = Object.keys(keranjang).map(id => ({
        id: Number(id),
        qty: keranjang[id].qty
    }));

    return {
        nama,
        wa,
        totalPrice,
        items,
        metodePembayaran,
        buktiQris,
        metodePengambilan: orderType === 'pengiriman' ? 'pengiriman' : 'ambil_di_toko',
        alamat
    };
}

(function initQrisCheckout() {
    const select = document.getElementById('orderMetodeBayar');
    const panel = document.getElementById('qrisPanel');
    const fileInput = document.getElementById('buktiQris');
    const pickButton = document.getElementById('btnPilihBuktiQris');
    const fileName = document.getElementById('namaBuktiQris');
    const qrisImage = document.getElementById('gambarQrisMenu');
    const lightbox = document.getElementById('qrisLightbox');
    const lightboxImage = document.getElementById('gambarQrisLightbox');
    const closeLightbox = document.getElementById('tutupQrisLightbox');
    if (!select || !panel || !fileInput || !pickButton) return;

    if (qrisImage && lightbox && lightboxImage && closeLightbox) {
        const tutupPreview = () => {
            lightbox.style.display = 'none';
            lightboxImage.src = '';
        };

        qrisImage.addEventListener('click', () => {
            lightboxImage.src = qrisImage.src;
            lightbox.style.display = 'flex';
        });
        closeLightbox.addEventListener('click', tutupPreview);
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) tutupPreview();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') tutupPreview();
        });
    }

    function togglePanel() {
        const aktif = select.value === 'qris';
        panel.style.display = aktif ? 'block' : 'none';
        fileInput.required = aktif;
    }

    select.addEventListener('change', togglePanel);
    pickButton.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', () => {
        fileName.textContent = fileInput.files?.length ? fileInput.files[0].name : 'Belum ada foto dipilih.';
    });
    togglePanel();
})();

function kirimPesananSistem() {
    const data = buatTeksPesanan();
    if (!data) return;

    const btn = document.getElementById('btnOrderSystem');
    const msgEl = document.getElementById('orderStatusMsg');
    const origText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = 'Mengirim...';
    msgEl.style.display = 'none';

    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('nama_pengirim', data.nama);
    formData.append('nomor_wa', data.wa);
    formData.append('items', JSON.stringify(data.items));
    formData.append('metode_pembayaran', data.metodePembayaran);
    if (data.buktiQris) formData.append('bukti_pembayaran', data.buktiQris);
    formData.append('metode_pengambilan', data.metodePengambilan);
    formData.append('alamat_pengiriman', data.alamat);

    fetch('{{ route("pesanan.store") }}', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(async res => {
        const body = await res.json().catch(() => ({}));
        if (!res.ok || !body.success) {
            const errors = body.errors ? Object.values(body.errors).flat().join(' ') : null;
            throw new Error(errors || body.message || 'Terjadi kendala saat mengirim ke server.');
        }
        return body;
    })
    .then(res => {
        const isQris = res.metode_pembayaran === 'qris';
        const info = isQris
            ? 'Bukti pembayaran QRIS diterima. Pegawai sedang mengecek bukti transaksi Anda.'
            : 'Pesanan tunai sudah masuk. Silakan bayar di kasir saat pengambilan atau pengiriman.';
        const body = document.querySelector('#orderModal .modal-body');
        const footer = document.getElementById('orderFormFooter');
        const panel = document.getElementById('orderSuccessPanel');
        const headerClose = document.getElementById('btnCloseOrderModalHeader');
        const title = document.getElementById('orderModalTitle');

        if (body) body.style.display = 'none';
        if (footer) footer.style.display = 'none';
        if (headerClose) headerClose.style.display = 'none';
        if (title) title.innerHTML = '<span>✅</span> Pesanan Berhasil';
        document.getElementById('orderSuccessNomor').textContent = res.nomor_transaksi;
        document.getElementById('orderSuccessNote').textContent = info;
        document.getElementById('btnCekStatusPesanan').href = res.cek_url;
        if (panel) panel.style.display = 'block';

        keranjang = {};
        renderKeranjang();
        showToast('📦 Pesanan ' + res.nomor_transaksi + ' berhasil dibuat.');
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = origText;
        msgEl.style.display = 'block';
        msgEl.style.background = '#FEE2E2';
        msgEl.style.color = '#991B1B';
        msgEl.textContent = '⚠️ ' + (err.message || 'Terjadi kendala saat mengirim ke server. Silakan coba lagi.');
    });
}

function showToast(msg) {
    const existing = document.querySelector('.toast-notif');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = 'toast-notif';
    toast.innerHTML = msg;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.transition = 'opacity 0.3s';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 2200);
}

document.getElementById('orderModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'orderModal') tutupModalPesanan();
});
document.getElementById('confirmDialog')?.addEventListener('click', (e) => {
    if (e.target.id === 'confirmDialog') tutupConfirmDialog();
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        tutupModalPesanan();
        tutupConfirmDialog();
    }
});
document.getElementById('orderNama')?.addEventListener('input', function() {
    this.classList.remove('is-invalid');
    const err = document.getElementById('orderNamaError');
    if (err) err.style.display = 'none';
});
</script>

<script>
// =============================================
//  PROMO BANNER SLIDER (SEKOTA BANNER)
// =============================================
(function initPromoBanner() {
    const wrap = document.getElementById('promoBannerWrap');
    if (!wrap) return;

    const slides = Array.from(wrap.querySelectorAll('.promo-banner-slide'));
    if (slides.length < 2) return;

    const delay = Number(wrap.dataset.autoplayDelay || 5000);
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const duration = 650;
    const easing = 'cubic-bezier(0.22, 1, 0.36, 1)';

    let current = 0;
    let timer = null;
    let paused = reducedMotion;
    let hovering = false;
    let animating = false;
    let transitionId = 0;
    let activeAnimations = [];
    let activeOutgoing = null;
    let snapAnimation = null;
    let dragSlide = null;
    let dragStartX = 0;
    let dragStartY = 0;
    let dragStartTime = 0;
    let dragAxis = null;
    let dragDeltaX = 0;

    function visibleIndexes() {
        return slides.map((slide, index) => slide.hidden ? -1 : index).filter((index) => index !== -1);
    }

    function render() {
        slides.forEach((slide, index) => {
            const active = index === current;
            slide.classList.toggle('active', active);
            slide.classList.remove('leaving', 'dragging');
            slide.style.transform = '';
            if (active) {
                slide.removeAttribute('aria-hidden');
            } else {
                slide.setAttribute('aria-hidden', 'true');
            }
        });
    }

    function stop() {
        if (timer !== null) {
            clearInterval(timer);
            timer = null;
        }
    }

    function start() {
        stop();
        if (paused || hovering || slides.length < 2) return;
        timer = setInterval(() => move(1), delay);
    }

    function finishTransition() {
        if (!animating) return;
        transitionId += 1;
        activeAnimations.forEach((animation) => animation.cancel());
        activeAnimations = [];
        if (activeOutgoing) {
            activeOutgoing.classList.remove('active', 'leaving');
            activeOutgoing.setAttribute('aria-hidden', 'true');
            activeOutgoing = null;
        }
        slides.forEach((slide) => slide.classList.remove('leaving'));
        animating = false;
    }

    function show(index, direction) {
        const visible = visibleIndexes();
        if (!visible.length) {
            wrap.hidden = true;
            stop();
            return;
        }

        const target = visible.includes(index) ? index : visible[0];
        if (target === current) {
            render();
            return;
        }

        finishTransition();

        const outgoing = slides[current];
        const incoming = slides[target];
        const canAnimate = !reducedMotion && outgoing && incoming
            && typeof outgoing.animate === 'function' && typeof incoming.animate === 'function';

        if (!canAnimate) {
            current = target;
            render();
            return;
        }

        const enterFrom = direction > 0 ? '100%' : '-100%';
        const exitTo = direction > 0 ? '-100%' : '100%';
        outgoing.classList.add('leaving');
        incoming.classList.add('active');
        incoming.removeAttribute('aria-hidden');
        animating = true;
        current = target;

        const token = ++transitionId;
        activeOutgoing = outgoing;
        const outAnimation = outgoing.animate(
            [{ transform: 'translateX(0)' }, { transform: 'translateX(' + exitTo + ')' }],
            { duration: duration, easing: easing, fill: 'forwards' }
        );
        const inAnimation = incoming.animate(
            [{ transform: 'translateX(' + enterFrom + ')' }, { transform: 'translateX(0)' }],
            { duration: duration, easing: easing, fill: 'forwards' }
        );
        activeAnimations = [outAnimation, inAnimation];

        Promise.all([outAnimation.finished, inAnimation.finished]).catch(() => {}).then(() => {
            if (token !== transitionId) return;
            activeAnimations.forEach((animation) => animation.cancel());
            activeAnimations = [];
            outgoing.classList.remove('active', 'leaving');
            outgoing.setAttribute('aria-hidden', 'true');
            activeOutgoing = null;
            animating = false;
        });
    }

    function move(direction, restart) {
        const visible = visibleIndexes();
        if (!visible.length) return;
        const position = visible.indexOf(current);
        const target = position < 0
            ? visible[0]
            : visible[(position + direction + visible.length) % visible.length];
        show(target, direction);
        if (restart) start();
    }

    function snapBack(slide, delta) {
        if (snapAnimation) {
            snapAnimation.cancel();
            snapAnimation = null;
        }
        if (!slide || reducedMotion || typeof slide.animate !== 'function' || Math.abs(delta) < 1) {
            if (slide) slide.style.transform = '';
            return;
        }
        const animation = slide.animate(
            [{ transform: 'translateX(' + delta + 'px)' }, { transform: 'translateX(0)' }],
            { duration: 220, easing: 'ease-out' }
        );
        slide.style.transform = '';
        snapAnimation = animation;
        animation.finished.catch(() => {}).then(() => {
            if (snapAnimation === animation) snapAnimation = null;
            animation.cancel();
        });
    }

    function resetDrag() {
        if (dragSlide) {
            dragSlide.style.transform = '';
            dragSlide.classList.remove('dragging');
        }
        dragSlide = null;
        dragAxis = null;
        dragDeltaX = 0;
    }

    function onTouchStart(event) {
        if (event.touches.length !== 1) return;
        if (snapAnimation) {
            snapAnimation.cancel();
            snapAnimation = null;
        }
        finishTransition();
        stop();
        const touch = event.changedTouches[0];
        dragSlide = slides[current];
        dragStartX = touch.clientX;
        dragStartY = touch.clientY;
        dragStartTime = Date.now();
        dragAxis = null;
        dragDeltaX = 0;
        if (dragSlide) {
            dragSlide.classList.add('dragging');
            dragSlide.style.transform = 'translateX(0)';
        }
    }

    function onTouchMove(event) {
        if (!dragSlide || event.touches.length !== 1) return;
        const touch = event.changedTouches[0];
        const deltaX = touch.clientX - dragStartX;
        const deltaY = touch.clientY - dragStartY;

        if (dragAxis === null) {
            if (Math.abs(deltaY) > Math.abs(deltaX) && Math.abs(deltaY) > 10) {
                dragAxis = 'vertical';
                resetDrag();
                return;
            }
            if (Math.abs(deltaX) > 10) {
                dragAxis = 'horizontal';
            } else {
                return;
            }
        }

        if (dragAxis !== 'horizontal') return;
        event.preventDefault();
        dragDeltaX = deltaX;
        dragSlide.style.transform = 'translateX(' + deltaX + 'px)';
    }

    function onTouchEnd(event) {
        if (!dragSlide) {
            start();
            return;
        }

        const touch = event.changedTouches[0];
        const deltaX = touch.clientX - dragStartX;
        const elapsed = Math.max(Date.now() - dragStartTime, 1);
        const velocity = Math.abs(deltaX) / elapsed;
        const shouldMove = Math.abs(deltaX) > 55 || velocity > 0.5;
        const direction = deltaX < 0 ? 1 : -1;
        const slide = dragSlide;

        resetDrag();

        if (shouldMove) {
            move(direction, true);
        } else {
            snapBack(slide, deltaX);
            start();
        }
    }

    function onTouchCancel() {
        if (!dragSlide) {
            start();
            return;
        }
        const slide = dragSlide;
        const delta = dragDeltaX;
        resetDrag();
        snapBack(slide, delta);
        start();
    }

    wrap.addEventListener('pointerenter', (event) => {
        if (event.pointerType !== 'mouse') return;
        hovering = true;
        stop();
    });
    wrap.addEventListener('pointerleave', (event) => {
        if (event.pointerType !== 'mouse') return;
        hovering = false;
        start();
    });

    wrap.addEventListener('touchstart', onTouchStart, { passive: true });
    wrap.addEventListener('touchmove', onTouchMove, { passive: false });
    wrap.addEventListener('touchend', onTouchEnd, { passive: true });
    wrap.addEventListener('touchcancel', onTouchCancel, { passive: true });

    function handleImageError() {
        const index = slides.indexOf(this);
        this.hidden = true;
        if (this.classList.contains('active')) {
            const visible = visibleIndexes();
            const target = visible.find((item) => item > index) ?? visible[0];
            show(target, 1);
            start();
        } else {
            render();
        }
    }

    slides.forEach((slide) => {
        const image = slide.querySelector('.promo-banner-img');
        if (!image) return;
        image.addEventListener('error', handleImageError);
        if (image.complete && image.naturalWidth === 0) handleImageError.call(image);
    });

    render();
    start();
})();

// =============================================
//  PAGE NAVIGATION SYSTEM
// =============================================
// HERO SLIDESHOW
// =============================================
(function() {
    const slides = document.querySelectorAll('#heroSlideshow .hero-slide');
    const dots   = document.querySelectorAll('#heroDots .hero-dot');
    if (!slides.length) return;

    let current = 0;
    let timer = null;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function heroGoToSlide(idx) {
        slides[current].classList.remove('active');
        if (dots[current]) {
            dots[current].classList.remove('active');
            dots[current].removeAttribute('aria-current');
        }
        current = (idx + slides.length) % slides.length;
        slides[current].classList.add('active');
        if (dots[current]) {
            dots[current].classList.add('active');
            dots[current].setAttribute('aria-current', 'true');
        }
    }

    function startAuto() {
        if (reduceMotion || slides.length < 2) return;
        clearInterval(timer);
        timer = setInterval(() => heroGoToSlide(current + 1), 5500);
    }

    window.heroGoTo = function(idx) {
        clearInterval(timer);
        heroGoToSlide(idx);
        startAuto();
    };

    startAuto();
})();

// =============================================

let currentPage = 'beranda';
let busy = false;
const PAGE_ORDER = ['beranda', 'menu', 'tentang', 'kontak'];

function goTo(pageId) {
    if (pageId === currentPage || busy) return;

    const fromIdx = PAGE_ORDER.indexOf(currentPage);
    const toIdx   = PAGE_ORDER.indexOf(pageId);
    if (toIdx === -1) return;

    busy = true;

    const fromEl    = document.getElementById('page-' + currentPage);
    const toEl      = document.getElementById('page-' + pageId);
    const isForward = toIdx > fromIdx;

    // 1. Siapkan posisi awal toEl tanpa transisi
    toEl.classList.add('no-anim');
    toEl.classList.remove('active', 'exit-left', 'exit-right', 'enter-left', 'enter-right');
    toEl.classList.add(isForward ? 'enter-right' : 'enter-left');
    toEl.scrollTop = 0; // reset scroll ke atas

    // Force reflow agar posisi awal terdaftar di browser
    void toEl.offsetWidth;

    // 2. Aktifkan kembali animasi dan luncurkan transisi
    toEl.classList.remove('no-anim');

    fromEl.classList.remove('active', 'enter-left', 'enter-right');
    fromEl.classList.add(isForward ? 'exit-left' : 'exit-right');

    requestAnimationFrame(() => {
        toEl.classList.remove('enter-right', 'enter-left');
        toEl.classList.add('active');
    });

    currentPage = pageId;
    updateNav(pageId);

    // Inisialisasi animasi timeline jika membuka halaman Tentang Kami
    if (pageId === 'tentang') {
        setTimeout(initTentangTimeline, 250);
    }

    // 3. Bersihkan state setelah animasi selesai
    setTimeout(() => {
        fromEl.classList.remove('exit-left', 'exit-right', 'active');
        fromEl.classList.add('no-anim');
        void fromEl.offsetWidth;
        fromEl.classList.remove('no-anim');
        busy = false;
    }, 500);
}

function updateNav(pageId) {
    const idx = PAGE_ORDER.indexOf(pageId);

    // Desktop nav
    document.querySelectorAll('#navLinks a').forEach((a, i) => {
        a.classList.toggle('active', i === idx);
    });
    // Mobile nav
    document.querySelectorAll('#mobileNavLinks a').forEach((a, i) => {
        a.classList.toggle('active', i === idx);
    });
}

// =============================================
//  HAMBURGER
// =============================================
const hamburgerBtn = document.getElementById('hamburgerBtn');
const mobileMenu   = document.getElementById('mobileMenu');

function closeMob() {
    mobileMenu?.classList.remove('open');
    hamburgerBtn?.setAttribute('aria-expanded', 'false');
}

hamburgerBtn?.addEventListener('click', () => {
    const open = !mobileMenu.classList.contains('open');
    mobileMenu.classList.toggle('open', open);
    hamburgerBtn.setAttribute('aria-expanded', String(open));
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileMenu?.classList.contains('open')) {
        closeMob();
        hamburgerBtn?.focus();
    }
});

document.querySelectorAll('[data-page]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const pageId = link.dataset.page;
        if (!pageId) return;
        event.preventDefault();
        closeMob();
        goTo(pageId);
        history.replaceState(null, '', '#page-' + pageId);
    });
});

document.addEventListener('click', (event) => {
    if (!mobileMenu?.classList.contains('open')) return;
    if (mobileMenu.contains(event.target)) return;
    if (hamburgerBtn?.contains(event.target)) return;
    closeMob();
});

// =============================================
//  FILTER & SEARCH MENU
// =============================================
let currentCategoryFilter = 'makanan';

function pilihKategori(btn, kat) {
    document.querySelectorAll('#page-menu .filter-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    currentCategoryFilter = kat;
    applyMenuFilters();
}

// Alias untuk backward compatibility
function filterMenu(btn, kat) {
    pilihKategori(btn, kat);
}

function handleMenuSearch(val) {
    const clearBtn = document.getElementById('btnSearchClear');
    if (clearBtn) {
        clearBtn.style.display = val.trim().length > 0 ? 'flex' : 'none';
    }
    applyMenuFilters();
}

function clearMenuSearch() {
    const input = document.getElementById('menuSearchInput');
    if (input) {
        input.value = '';
        input.focus();
    }
    const clearBtn = document.getElementById('btnSearchClear');
    if (clearBtn) clearBtn.style.display = 'none';
    applyMenuFilters();
}

function resetMenuFilters() {
    clearMenuSearch();
    const firstBtn = document.querySelector('#page-menu .filter-btn');
    pilihKategori(firstBtn, 'makanan');
}

function applyMenuFilters() {
    const searchInput = document.getElementById('menuSearchInput');
    const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
    const kat = currentCategoryFilter;

    let totalVisible = 0;
    const catBlocks = document.querySelectorAll('#page-menu .menu-cat-block');

    catBlocks.forEach(block => {
        const blockKat = block.dataset.kat;
        const matchesCategory = blockKat === kat;

        let visibleInBlock = 0;
        const cards = block.querySelectorAll('.product-card');

        cards.forEach(card => {
            const nama = (card.dataset.nama || '').toLowerCase();
            const matchesQuery = !query || nama.includes(query);

            if (matchesCategory && matchesQuery) {
                card.style.display = '';
                visibleInBlock++;
                totalVisible++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleInBlock > 0 && matchesCategory) {
            block.style.display = '';
        } else {
            block.style.display = 'none';
        }
    });

    const noteEl = document.getElementById('searchResultNote');
    if (noteEl) {
        if (query.length > 0) {
            noteEl.style.display = 'block';
            noteEl.textContent = `Menampilkan ${totalVisible} menu untuk "${query}"`;
        } else {
            noteEl.style.display = 'none';
        }
    }

    const emptyState = document.getElementById('menuNoResults');
    const queryEcho = document.getElementById('searchQueryEcho');
    if (emptyState) {
        if (totalVisible === 0) {
            emptyState.style.display = 'block';
            if (queryEcho) queryEcho.textContent = query || `Kategori ${kat}`;
        } else {
            emptyState.style.display = 'none';
        }
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', applyMenuFilters);
} else {
    applyMenuFilters();
}

// =============================================
//  STORYTELLING TIMELINE - TENTANG KAMI
// =============================================
let timelineObserver = null;

function initTentangTimeline() {
    const pageTentang = document.getElementById('page-tentang');
    if (!pageTentang) return;

    const items = pageTentang.querySelectorAll('.story-step, .story-closing-box');
    if (!items.length) return;

    // Bersihkan observer lama jika ada
    if (timelineObserver) {
        timelineObserver.disconnect();
        timelineObserver = null;
    }

    if ('IntersectionObserver' in window) {
        timelineObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                }
            });
        }, {
            root: pageTentang,
            threshold: 0.12,
            rootMargin: '0px 0px -30px 0px'
        });

        items.forEach(el => timelineObserver.observe(el));
    } else {
        items.forEach(el => el.classList.add('revealed'));
    }

    // Segera tampilkan item pertama agar langsung terlihat
    requestAnimationFrame(() => {
        const first = pageTentang.querySelector('.story-step');
        if (first) first.classList.add('revealed');
    });
}

// Fallback jika ada panggilan legacy
function startAboutTypewriter() {
    initTentangTimeline();
}
function finishTypewriter() {
    const pageTentang = document.getElementById('page-tentang');
    if (!pageTentang) return;
    pageTentang.querySelectorAll('.story-step, .story-closing-box').forEach(el => el.classList.add('revealed'));
}

// =============================================
//  LOKASI & ULASAN PENGUNJUNG
// =============================================
function salinAlamat(alamat) {
    const btn = document.getElementById('btnCopyAddress');
    const label = document.getElementById('copyBtnLabel');
    const icon = document.getElementById('copyIconSvg');

    function applySuccessState() {
        if (label) label.textContent = 'Tersalin!';
        if (icon) {
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />';
        }
        setTimeout(() => {
            if (label) label.textContent = 'Salin Alamat';
            if (icon) {
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />';
            }
        }, 2200);
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(alamat).then(() => {
            showToast('Alamat Angkringan Sekota berhasil disalin!');
            applySuccessState();
        }).catch(() => {
            showToast('Alamat: ' + alamat);
        });
    } else {
        showToast('Alamat: ' + alamat);
    }
}

let selectedRating = 5;
const ratingLabels = {
    1: '1 Bintang: Perlu Peningkatan',
    2: '2 Bintang: Cukup',
    3: '3 Bintang: Lumayan Enak',
    4: '4 Bintang: Sangat Enak dan Nyaman',
    5: '5 Bintang: Sangat Puas!'
};

function renderStarsUI(activeVal, isHover = false) {
    const stars = document.querySelectorAll('#starPicker .star-btn');
    stars.forEach(btn => {
        const val = parseInt(btn.dataset.val, 10);
        if (isHover) {
            btn.classList.toggle('hover', val <= activeVal);
        } else {
            btn.classList.remove('hover');
            btn.classList.toggle('active', val <= activeVal);
        }
    });
    const label = document.getElementById('starRatingLabel');
    if (label && ratingLabels[activeVal]) {
        label.textContent = ratingLabels[activeVal];
    }
}

function setRating(val) {
    selectedRating = val;
    const input = document.getElementById('reviewRatingInput');
    if (input) input.value = val;
    renderStarsUI(val, false);
}

function previewRating(val) {
    renderStarsUI(val, true);
}

function resetStarPreview() {
    renderStarsUI(selectedRating, false);
}

function handleKirimUlasan(e) {
    e.preventDefault();
    const nameInput = document.getElementById('reviewCustomerName');
    const textInput = document.getElementById('reviewText');
    const ratingInput = document.getElementById('reviewRatingInput');
    const btnSubmit = document.getElementById('btnSubmitReview');

    const customer_name = nameInput ? nameInput.value.trim() : '';
    const review = textInput ? textInput.value.trim() : '';
    const rating = ratingInput ? parseInt(ratingInput.value, 10) : 5;

    if (!customer_name) {
        showToast('Mohon masukkan nama Anda.');
        if (nameInput) nameInput.focus();
        return;
    }
    if (!review) {
        showToast('Mohon tuliskan keterangan atau ulasan Anda.');
        if (textInput) textInput.focus();
        return;
    }

    if (btnSubmit) {
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span>Mengirim ulasan...</span>';
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    fetch('{{ route("ulasan.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            customer_name: customer_name,
            rating: rating,
            review: review
        })
    })
    .then(res => res.json())
    .then(data => {
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<span>Kirim Ulasan Saya</span>';
        }

        if (data.success) {
            showToast(data.message);

            // Sisipkan ulasan baru ke bagian atas feed
            const feedList = document.getElementById('reviewsFeedList');
            const emptyNotice = document.getElementById('emptyReviewNotice');
            if (emptyNotice) emptyNotice.remove();

            if (feedList && data.data) {
                const u = data.data;
                let starsHtml = '';
                for (let i = 1; i <= 5; i++) {
                    starsHtml += i <= u.rating ? '★' : '☆';
                }

                const newCard = document.createElement('div');
                newCard.className = 'review-item-card bg-stone-50 border border-stone-200/90 rounded-xl p-4 transition-all duration-150 hover:bg-stone-100/70 is-new';
                newCard.innerHTML = `
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-[#C8102E] text-white font-bold text-xs flex items-center justify-center shrink-0">
                                ${escapeHtml(u.inisial || 'AS')}
                            </div>
                            <div>
                                <div class="font-bold text-sm text-stone-900 leading-tight">${escapeHtml(u.customer_name)}</div>
                                <span class="text-[11px] text-stone-500">Pengunjung Baru</span>
                            </div>
                        </div>
                        <span class="text-xs text-stone-400 shrink-0">Baru saja</span>
                    </div>
                    <div class="text-amber-500 text-xs tracking-wider mb-1.5" aria-label="${u.rating} dari 5 bintang">${starsHtml}</div>
                    <p class="text-xs sm:text-sm text-stone-700 leading-relaxed">&ldquo;${escapeHtml(u.review)}&rdquo;</p>
                `;

                feedList.prepend(newCard);
                feedList.scrollTop = 0;
            }

            // Update counter
            const counter = document.getElementById('feedCountNum');
            if (counter) {
                const curr = parseInt(counter.textContent, 10) || 0;
                counter.textContent = curr + 1;
            }
            const summaryText = document.getElementById('summaryReviewCountText');
            if (summaryText) {
                const curr = parseInt(document.getElementById('feedCountNum')?.textContent || '1', 10);
                summaryText.textContent = `Berdasarkan ${curr} ulasan pengunjung`;
            }

            // Reset form
            if (nameInput) nameInput.value = '';
            if (textInput) textInput.value = '';
            setRating(5);
        } else {
            showToast(data.message || 'Terjadi kendala saat mengirim ulasan.');
        }
    })
    .catch(err => {
        console.error(err);
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<span>Kirim Ulasan Saya</span>';
        }
        showToast('Gagal terhubung ke server. Silakan coba lagi.');
    });
}

function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}
</script>
<script>
// =============================================
//  SPLASH PEMBUKA — tampil minimal 2,4 detik, tutup setelah halaman siap
// =============================================
(function () {
    var splash = document.getElementById('splash');
    if (!splash) return;
    var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    var minMs = reduce ? 700 : 2400;
    var started = Date.now();
    var closed = false;

    function close() {
        if (closed) return;
        closed = true;
        splash.classList.add('splash--out');
        setTimeout(function () { splash.remove(); }, 800);
    }
    function closeWhenReady() {
        setTimeout(close, Math.max(0, minMs - (Date.now() - started)));
    }

    if (document.readyState === 'complete') closeWhenReady();
    else window.addEventListener('load', closeWhenReady);

    setTimeout(close, 6000);               // batas aman bila ada gambar yang lambat
    splash.addEventListener('click', close); // ketuk untuk melewati
})();
</script>
</body>
</html>