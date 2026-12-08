<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Angkringan Sekota</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;scrollbar-width:none;-ms-overflow-style:none}
        html::-webkit-scrollbar,body::-webkit-scrollbar,*::-webkit-scrollbar{display:none;width:0;height:0}
        input[type="number"]{appearance:textfield;-moz-appearance:textfield}
        input[type="number"]::-webkit-inner-spin-button,input[type="number"]::-webkit-outer-spin-button{-webkit-appearance:none;appearance:none;display:none;margin:0}
        body{font-family:'Poppins',sans-serif;min-height:100dvh;display:flex;align-items:center;justify-content:center;padding:1.25rem;overflow-x:hidden;background:#7A0C20}
        .login-bg{position:fixed;inset:0;z-index:0;overflow:hidden;background:#7A0C20}
        .login-slide{position:absolute;inset:0;background-size:cover;background-position:center;opacity:0;transition:opacity .8s ease}
        .login-slide.active{opacity:1}
        .login-bg::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(38,5,12,.58) 0%,rgba(38,5,12,.72) 100%)}
        .login-shell{position:relative;z-index:2;width:min(100%,430px)}
        .login-card{background:#C8102E;border-radius:18px;padding:2rem;box-shadow:0 18px 48px rgba(0,0,0,.28);color:#fff}
        .brand{display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem}
        .brand-logo{width:56px;height:56px;flex:0 0 auto;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;overflow:hidden}
        .brand-logo img{width:100%;height:100%;object-fit:contain;border-radius:50%}
        .brand-name{font-size:1.05rem;font-weight:800;line-height:1.15;text-transform:uppercase;letter-spacing:.05em;color:#fff}
        .brand-sub{font-size:.78rem;color:rgba(255,255,255,.82);margin-top:.2rem}
        .login-heading{margin-bottom:1.35rem}
        .login-heading h1{font-size:clamp(1.35rem,4vw,1.6rem);font-weight:800;line-height:1.2;margin-bottom:.4rem}
        .login-heading p{font-size:.82rem;line-height:1.6;color:rgba(255,255,255,.88)}
        .alert-error{background:rgba(0,0,0,.22);border:1px solid rgba(255,255,255,.35);border-radius:10px;color:#fff;font-size:.8rem;padding:.75rem 1rem;margin-bottom:1.1rem}
        .form-group{margin-bottom:1rem}
        .form-label{display:block;font-size:.78rem;font-weight:600;color:rgba(255,255,255,.92);margin-bottom:.4rem}
        .form-control{width:100%;min-height:48px;padding:.75rem 1rem;background:rgba(255,255,255,.14);border:1.5px solid rgba(255,255,255,.45);border-radius:10px;color:#fff;font-family:'Poppins',sans-serif;font-size:15px}
        .form-control::placeholder{color:rgba(255,255,255,.7)}
        .form-control:hover{background:rgba(255,255,255,.2)}
        .form-control:focus{outline:3px solid rgba(255,255,255,.92);outline-offset:2px;background:rgba(255,255,255,.22);border-color:#fff}
        .form-control.error{border-color:#FFB3BC}
        .remember-row{display:flex;align-items:center;gap:.65rem;min-height:44px;margin:.5rem 0 1.25rem}
        .remember-row input{width:22px;height:22px;flex:0 0 auto;accent-color:#fff}
        .remember-row label{display:flex;align-items:center;min-height:44px;flex:1;font-size:.8rem;color:rgba(255,255,255,.9);cursor:pointer}
        .btn-login{width:100%;min-height:48px;padding:.85rem 1rem;background:#fff;color:#C8102E;border:none;border-radius:10px;font-family:'Poppins',sans-serif;font-size:.95rem;font-weight:700;cursor:pointer;box-shadow:0 4px 16px rgba(0,0,0,.18)}
        .btn-login:hover{background:#F3F4F6}
        .btn-login:active{background:#E5E7EB}
        .btn-login:focus-visible,.login-back a:focus-visible{outline:3px solid #fff;outline-offset:3px}
        .login-back{margin-top:1.1rem;font-size:.78rem;color:rgba(255,255,255,.82);text-align:center}
        .login-back a{color:#fff;font-weight:600;text-decoration:none}
        .login-back a:hover{text-decoration:underline}
        .login-photo-brand{display:none}
        @media(min-width:901px){
            body{align-items:stretch;justify-content:flex-start;padding:0;background:#FDF5F0}
            .login-bg{left:25%;right:0;background:#7A0C20}
            .login-bg::after{background:linear-gradient(90deg,rgba(38,5,12,.16) 0%,rgba(38,5,12,.28) 100%),radial-gradient(circle at 62.5% 50%,rgba(38,5,12,.38) 0%,rgba(38,5,12,0) 42%)}
            .login-photo-brand{position:absolute;inset:0;z-index:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1rem;padding:2rem;color:#FFFDF2;text-align:center;pointer-events:none}
            .login-photo-brand img{width:clamp(64px,6vw,96px);height:clamp(64px,6vw,96px);object-fit:contain}
            .login-photo-brand span{font-size:clamp(1.5rem,3vw,2.75rem);font-weight:800;letter-spacing:.14em;line-height:1.2}
            .login-shell{width:25%;max-width:none;min-height:100dvh;display:flex;align-items:center;justify-content:center;padding:clamp(1rem,2vw,2rem);background:#FDF5F0}
            .login-card{width:100%;max-width:360px;padding:clamp(1.25rem,2.2vw,2rem);background:#C8102E;border-radius:16px;box-shadow:0 12px 32px rgba(122,12,32,.18);color:#fff}
            .brand-logo{background:#fff}
            .brand-name{color:#fff}
            .brand-sub{color:rgba(255,255,255,.78)}
            .login-heading h1{color:#fff}
            .login-heading p{color:rgba(255,255,255,.86)}
            .alert-error{background:rgba(0,0,0,.18);border-color:rgba(255,255,255,.35);color:#fff}
            .form-label{color:rgba(255,255,255,.9)}
            .form-control{background:#FFFDF2;border-color:#FFFDF2;color:#1A1A1A}
            .form-control::placeholder{color:#6B6256}
            .form-control:hover{background:#fff}
            .form-control:focus{outline:3px solid rgba(255,253,242,.45);outline-offset:2px;background:#fff;border-color:#fff}
            .form-control.error{border-color:#FFB3BC}
            .remember-row input{accent-color:#FFFDF2}
            .remember-row label{color:rgba(255,255,255,.9)}
            .btn-login{background:#FFFDF2;color:#C8102E}
            .btn-login:hover{background:#fff}
            .btn-login:active{background:#FDF5F0}
            .btn-login:focus-visible,.login-back a:focus-visible{outline-color:#FFFDF2}
            .login-back{color:rgba(255,255,255,.82)}
            .login-back a{color:#FFFDF2}
        }
        @media(max-width:700px){
            body{align-items:flex-start;padding:1rem}
            .login-shell{width:100%;max-width:420px;margin:3.75rem auto 1.5rem}
            .login-card{padding:1.5rem 1.25rem;border-radius:16px}
            .brand{gap:.75rem;margin-bottom:1.25rem}
            .brand-logo{width:52px;height:52px}
            .form-control{font-size:16px}
        }
        @media(max-width:380px){
            .login-card{padding:1.25rem 1rem}
            .brand-name{font-size:.95rem}
        }
        @media(prefers-reduced-motion:reduce){
            .login-slide{transition:none}
        }
    </style>
</head>
<body>
<div class="login-bg" aria-hidden="true">
    <div class="login-slide active" style="background-image:url('{{ asset('images/hero/slide1.jpeg') }}')"></div>
    <div class="login-slide" style="background-image:url('{{ asset('images/hero/slide3.jpeg') }}')"></div>
    <div class="login-photo-brand" aria-hidden="true">
        <img src="{{ asset('images/logo.png') }}" alt="">
        <span>ANGKRINGAN SEKOTA</span>
    </div>
</div>

<main class="login-shell">
    <div class="login-card">
        <div class="brand">
            <div class="brand-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Angkringan Sekota">
            </div>
            <div>
                <div class="brand-name">Angkringan Sekota</div>
                <div class="brand-sub">Tulungagung</div>
            </div>
        </div>

        <div class="login-heading">
            <h1>Selamat datang di panel admin</h1>
            <p>Masuk untuk mengelola pesanan, stok, dan transaksi Angkringan Sekota.</p>
        </div>

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->has('username'))
            <div class="alert-error">{{ $errors->first('username') }}</div>
        @endif

        <form class="login-form" method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="username">Username atau Email</label>
                <input type="text" id="username" name="username"
                       class="form-control {{ $errors->has('username') ? 'error' : '' }}"
                       placeholder="pegawai@sekota.id"
                       value="{{ old('username') }}"
                       required autofocus autocomplete="username">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control"
                       placeholder="Password"
                       required autocomplete="current-password">
            </div>
            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya di perangkat ini</label>
            </div>
            <button type="submit" class="btn-login">Masuk ke Dashboard</button>
        </form>

        <div class="login-back">
            <a href="{{ route('home') }}">Kembali ke Web Profil</a>
        </div>
    </div>
</main>

<script>
    // Menangani fungsi pembantu pada bagian ini.
    (function () {
        const slides = document.querySelectorAll('.login-slide');
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
        let current = 0;
        let timer = null;

        // Menampilkan.

        function show(next) {
            if (next === current) return;
            slides[current].classList.remove('active');
            slides[next].classList.add('active');
            current = next;
        }

        // Menangani start.

        function start() {
            if (reduced.matches || timer !== null) return;
            timer = setInterval(() => show((current + 1) % slides.length), 4500);
        }

        // Menangani stop.

        function stop() {
            if (timer !== null) clearInterval(timer);
            timer = null;
        }

        reduced.addEventListener('change', () => {
            if (reduced.matches) stop(); else start();
        });

        if (!reduced.matches) start();
    })();
</script>
</body>
</html>
