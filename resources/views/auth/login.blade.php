<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SiAlum</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400;1,600&family=Outfit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --c0: #FAF6F0;
            --c1: #EDE0D0;
            --c2: #D4B896;
            --c3: #B08060;
            --c4: #856040;
            --c5: #4A3020;
            --text: #2D1A0A;
            --muted: #907060;
            --white: #FFFFFF;
        }

        html, body { height: 100%; }

        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            background: var(--c0);
            display: flex;
            align-items: stretch;
        }

        /* ══════════════════════════
           KIRI — artwork panel
        ══════════════════════════ */
        .left {
            width: 52%;
            position: relative;
            overflow: hidden;
            background: var(--c5);
            flex-shrink: 0;
        }

        /* SVG artwork background */
        .art-bg {
            position: absolute;
            inset: 0;
            width: 100%; height: 100%;
        }

        /* Overlay gelap tipis di bawah text */
        .left-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to top,
                rgba(30,12,2,.85) 0%,
                rgba(30,12,2,.2) 50%,
                transparent 100%
            );
            z-index: 2;
        }

        .left-content {
            position: absolute;
            inset: 0;
            z-index: 3;
            display: flex;
            flex-direction: column;
            padding: 44px 48px;
        }

        .left-brand {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }
        .left-brand-dot {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--c3);
            display: flex; align-items: center; justify-content: center;
        }
        .left-brand-dot svg { width: 16px; height: 16px; fill: #fff; }
        .left-brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem; font-weight: 600;
            color: var(--white); letter-spacing: .02em;
        }

        .left-bottom { margin-top: auto; }

        .left-quote {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.4rem; font-weight: 400; font-style: italic;
            color: var(--white); line-height: 1.25;
            margin-bottom: 20px;
        }
        .left-quote em { font-style: normal; color: var(--c2); }

        .left-desc {
            font-size: .85rem; color: rgba(255,255,255,.55);
            line-height: 1.65; max-width: 340px; margin-bottom: 36px;
        }

        .left-stats {
            display: flex; gap: 28px;
            padding-top: 28px;
            border-top: 1px solid rgba(255,255,255,.1);
        }
        .lstat-val {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem; font-weight: 600; color: var(--c2);
            line-height: 1;
        }
        .lstat-lbl {
            font-size: .7rem; color: rgba(255,255,255,.35);
            text-transform: uppercase; letter-spacing: .08em;
            margin-top: 3px;
        }

        /* ══════════════════════════
           KANAN — form
        ══════════════════════════ */
        .right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            position: relative;
            background: var(--c0);
        }

        /* Dekorasi circle kecil di kanan */
        .right::before {
            content: '';
            position: absolute;
            width: 320px; height: 320px;
            border-radius: 50%;
            border: 1px solid rgba(212,184,150,.2);
            top: -80px; right: -80px;
            pointer-events: none;
        }
        .right::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            border-radius: 50%;
            border: 1px solid rgba(212,184,150,.15);
            bottom: 40px; left: -60px;
            pointer-events: none;
        }

        .form-wrap {
            width: 100%; max-width: 380px;
            position: relative; z-index: 1;
        }

        /* Top label */
        .form-eyebrow {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--c1);
            border: 1px solid var(--c2);
            color: var(--c4); font-size: .72rem; font-weight: 500;
            padding: 5px 14px; border-radius: 50px;
            margin-bottom: 20px;
        }
        .form-eyebrow-dot { width: 5px; height: 5px; border-radius: 50%; background: var(--c3); }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.6rem; font-weight: 600;
            color: var(--c5); line-height: 1.1;
            margin-bottom: 8px;
        }
        .form-sub {
            font-size: .875rem; color: var(--muted);
            margin-bottom: 36px; line-height: 1.6;
        }

        /* Alert */
        .alert { padding: 11px 15px; border-radius: 10px; font-size: .82rem; margin-bottom: 20px; }
        .alert-s { background: #EDFAF1; border: 1px solid #A8E6BF; color: #1A6B38; }
        .alert-e { background: #FEF0EE; border: 1px solid #F4B8B0; color: #A1200F; }

        /* Form fields */
        .fg { margin-bottom: 16px; }
        .flabel {
            display: block; font-size: .75rem; font-weight: 500;
            color: var(--c5); margin-bottom: 6px; letter-spacing: .02em;
        }
        .finput-wrap { position: relative; }

        .finput {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 1.5px solid rgba(212,184,150,.35);
            border-radius: 14px;
            font-family: 'Outfit', sans-serif;
            font-size: .9rem; color: var(--text);
            background: var(--white);
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .finput:focus {
            outline: none;
            border-color: var(--c3);
            box-shadow: 0 0 0 3px rgba(176,128,96,.1);
        }
        .finput.err { border-color: #D94040; }
        .finput-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            width: 18px; height: 18px;
            opacity: .45;
        }
        .finput-icon svg { width: 18px; height: 18px; stroke: var(--c5); fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

        .toggle-btn {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            opacity: .4; transition: opacity .2s; padding: 0;
        }
        .toggle-btn:hover { opacity: .7; }
        .toggle-btn svg { width: 18px; height: 18px; stroke: var(--c5); fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; display: block; }

        .err-msg { font-size: .72rem; color: #C0392B; margin-top: 4px; }

        .form-middle {
            display: flex; align-items: center; justify-content: space-between;
            margin: 18px 0;
        }
        .check-wrap { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .check-wrap input { accent-color: var(--c3); width: 15px; height: 15px; cursor: pointer; }
        .check-wrap span { font-size: .82rem; color: var(--muted); }
        .forgot-a { font-size: .82rem; color: var(--c4); text-decoration: none; font-weight: 500; }
        .forgot-a:hover { text-decoration: underline; }

        /* Submit */
        .btn-login {
            width: 100%; padding: 14px;
            background: var(--c5); color: var(--white);
            border: none; border-radius: 50px;
            font-family: 'Outfit', sans-serif;
            font-size: .95rem; font-weight: 500;
            cursor: pointer; letter-spacing: .02em;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 6px 24px rgba(74,48,32,.25);
            position: relative; overflow: hidden;
        }
        .btn-login::after {
            content: '';
            position: absolute; inset: 0;
            background: rgba(255,255,255,0);
            transition: background .2s;
        }
        .btn-login:hover { background: var(--c4); transform: translateY(-2px); box-shadow: 0 10px 32px rgba(74,48,32,.3); }

        /* Divider */
        .divider { display: flex; align-items: center; gap: 14px; margin: 22px 0; }
        .div-line { flex: 1; height: 1px; background: rgba(212,184,150,.3); }
        .div-txt { font-size: .72rem; color: var(--muted); }

        .footer-txt { text-align: center; font-size: .82rem; color: var(--muted); margin-bottom: 8px; }
        .footer-txt a { color: var(--c4); font-weight: 500; text-decoration: none; }
        .footer-txt a:hover { text-decoration: underline; }
        .back-a { display: block; text-align: center; font-size: .75rem; color: var(--c2); text-decoration: none; margin-top: 4px; }
        .back-a:hover { color: var(--c3); }

        /* Animasi */
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateX(16px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        .fa1 { animation: fadeSlide .4s .05s both; }
        .fa2 { animation: fadeSlide .4s .12s both; }
        .fa3 { animation: fadeSlide .4s .19s both; }
        .fa4 { animation: fadeSlide .4s .26s both; }
        .fa5 { animation: fadeSlide .4s .33s both; }

        @media (max-width: 860px) {
            .left { display: none; }
            .right { padding: 40px 24px; background: var(--c0); }
        }
    </style>
</head>
<body>

<!-- ══ KIRI ══ -->
<div class="left">
    <!-- SVG Artwork -->
    <svg class="art-bg" viewBox="0 0 600 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <!-- Base warm dark -->
        <rect width="600" height="900" fill="#3A2010"/>

        <!-- Lingkaran besar background -->
        <circle cx="480" cy="180" r="320" fill="#4A2E14" opacity=".7"/>
        <circle cx="80"  cy="700" r="250" fill="#3D2510" opacity=".6"/>

        <!-- Garis melengkung dekorasi -->
        <path d="M0 200 Q150 120 300 200 Q450 280 600 200" fill="none" stroke="#C8956A" stroke-width=".8" opacity=".25"/>
        <path d="M0 220 Q150 140 300 220 Q450 300 600 220" fill="none" stroke="#C8956A" stroke-width=".5" opacity=".15"/>
        <path d="M0 500 Q200 420 400 500 Q500 540 600 500" fill="none" stroke="#C8956A" stroke-width=".8" opacity=".2"/>

        <!-- Lingkaran outline -->
        <circle cx="300" cy="200" r="180" fill="none" stroke="#D4A870" stroke-width=".6" opacity=".2"/>
        <circle cx="300" cy="200" r="240" fill="none" stroke="#D4A870" stroke-width=".4" opacity=".12"/>
        <circle cx="300" cy="200" r="300" fill="none" stroke="#D4A870" stroke-width=".3" opacity=".08"/>

        <!-- Titik-titik grid halus -->
        <g opacity=".12" fill="#D4B896">
            <circle cx="60"  cy="320" r="1.5"/>
            <circle cx="120" cy="320" r="1.5"/>
            <circle cx="180" cy="320" r="1.5"/>
            <circle cx="240" cy="320" r="1.5"/>
            <circle cx="60"  cy="380" r="1.5"/>
            <circle cx="120" cy="380" r="1.5"/>
            <circle cx="180" cy="380" r="1.5"/>
            <circle cx="240" cy="380" r="1.5"/>
            <circle cx="60"  cy="440" r="1.5"/>
            <circle cx="120" cy="440" r="1.5"/>
            <circle cx="180" cy="440" r="1.5"/>
            <circle cx="240" cy="440" r="1.5"/>
            <circle cx="300" cy="320" r="1.5"/>
            <circle cx="360" cy="320" r="1.5"/>
            <circle cx="300" cy="380" r="1.5"/>
            <circle cx="360" cy="380" r="1.5"/>
            <circle cx="300" cy="440" r="1.5"/>
            <circle cx="360" cy="440" r="1.5"/>
        </g>

        <!-- Shape abstrak kanan atas -->
        <ellipse cx="520" cy="100" rx="90" ry="130" fill="#C8956A" opacity=".12" transform="rotate(-25 520 100)"/>
        <ellipse cx="520" cy="100" rx="60" ry="90"  fill="#D4A870" opacity=".1"  transform="rotate(-25 520 100)"/>

        <!-- Shape kiri bawah -->
        <ellipse cx="60" cy="820" rx="110" ry="80" fill="#A06840" opacity=".18" transform="rotate(15 60 820)"/>

        <!-- Garis vertikal tipis -->
        <line x1="540" y1="0" x2="540" y2="900" stroke="#D4B896" stroke-width=".4" opacity=".1"/>
        <line x1="560" y1="0" x2="560" y2="900" stroke="#D4B896" stroke-width=".2" opacity=".06"/>
    </svg>

    <div class="left-overlay"></div>

    <div class="left-content">
        <!-- Brand -->
        <a href="{{ url('/') }}" class="left-brand">
            <div class="left-brand-dot">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
            </div>
            <span class="left-brand-name">SiAlum</span>
        </a>

        <!-- Bottom text -->
        <div class="left-bottom">
            <div class="left-quote">
                "Setiap alumni<br>adalah <em>cerita</em><br>yang patut diingat."
            </div>
            <p class="left-desc">
                Platform pengelolaan data alumni SMP yang terpusat, rapi, dan mudah diakses oleh seluruh tim sekolah Anda.
            </p>
            <div class="left-stats">
                <div>
                    <div class="lstat-val">1.2K+</div>
                    <div class="lstat-lbl">Alumni</div>
                </div>
                <div>
                    <div class="lstat-val">10+</div>
                    <div class="lstat-lbl">Sekolah</div>
                </div>
                <div>
                    <div class="lstat-val">30 hr</div>
                    <div class="lstat-lbl">Trial Gratis</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ══ KANAN ══ -->
<div class="right">
    <div class="form-wrap">

        <div class="form-eyebrow fa1">
            <span class="form-eyebrow-dot"></span> Portal Alumni SMP
        </div>

        <h1 class="form-title fa2">Selamat<br>Datang.</h1>
        <p class="form-sub fa3">Masuk ke akun sekolah Anda untuk mengelola data alumni.</p>

        @if(session('status'))
            <div class="alert alert-s fa3">✓ {{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-e fa3">⚠ {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="fg fa3">
                <label class="flabel" for="email">Alamat Email</label>
                <div class="finput-wrap">
                    <span class="finput-icon">
                        <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/></svg>
                    </span>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="nama@sekolah.sch.id"
                           class="finput {{ $errors->has('email') ? 'err' : '' }}"
                           required autofocus>
                </div>
                @error('email')<div class="err-msg">{{ $message }}</div>@enderror
            </div>

            <!-- Password -->
            <div class="fg fa4">
                <label class="flabel" for="password">Password</label>
                <div class="finput-wrap">
                    <span class="finput-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••"
                           class="finput {{ $errors->has('password') ? 'err' : '' }}"
                           required>
                    <button type="button" class="toggle-btn" id="toggleBtn" onclick="togglePass()">
                        <svg id="eyeIcon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                @error('password')<div class="err-msg">{{ $message }}</div>@enderror
            </div>

            <!-- Remember & forgot -->
            <div class="form-middle fa4">
                <label class="check-wrap">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-a">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn-login fa5">Masuk ke Portal</button>
        </form>

        <div class="divider fa5">
            <span class="div-line"></span><span class="div-txt">atau</span><span class="div-line"></span>
        </div>

        <p class="footer-txt fa5">Sekolah baru? <a href="{{ route('permohonan-sekolah.public.create') }}">Daftar sekarang</a></p>
        <a href="{{ url('/') }}" class="back-a">← Kembali ke Beranda</a>
    </div>
</div>

<script>
function togglePass() {
    const p = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (p.type === 'password') {
        p.type = 'text';
        icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        p.type = 'password';
        icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}
</script>
</body>
</html>