<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiAlum — Sistem Informasi Alumni</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --cream:   #FAF6F0;
            --warm:    #EDE0D0;
            --brown-l: #D4B896;
            --brown:   #B08060;
            --brown-d: #856040;
            --dark:    #4A3020;
            --text:    #2D1A0A;
            --muted:   #907060;
            --white:   #FFFFFF;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text); overflow-x: hidden; }

        nav {
            position: fixed; top: 0; width: 100%; z-index: 100;
            padding: 20px 60px;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(253,248,243,0.88); backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(212,184,150,.25);
            transition: box-shadow .3s;
        }
        nav.scrolled { box-shadow: 0 4px 30px rgba(74,48,32,.08); }
        .nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .nav-logo { width: 38px; height: 38px; border-radius: 10px; background: var(--brown); display: flex; align-items: center; justify-content: center; }
        .nav-logo svg { width: 20px; height: 20px; fill: var(--white); }
        .nav-brand-name { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700; color: var(--dark); }
        .nav-links { display: flex; align-items: center; gap: 36px; list-style: none; }
        .nav-links a { text-decoration: none; font-size: .9rem; font-weight: 500; color: var(--muted); transition: color .2s; }
        .nav-links a:hover { color: var(--dark); }
        .btn-nav { padding: 9px 24px; border-radius: 50px; background: var(--brown); color: var(--white) !important; font-weight: 500; font-size: .875rem; transition: background .2s, transform .15s; }
        .btn-nav:hover { background: var(--brown-d) !important; transform: translateY(-1px); }

        #hero { min-height: 100vh; display: flex; align-items: center; padding: 120px 60px 80px; position: relative; overflow: hidden; }
        .hero-circle { position: absolute; border-radius: 50%; background: radial-gradient(circle, rgba(212,184,150,.3), transparent 70%); pointer-events: none; }
        .hero-circle-1 { width: 600px; height: 600px; top: -100px; right: -100px; }
        .hero-circle-2 { width: 350px; height: 350px; bottom: 0; left: -80px; }
        .hero-inner { max-width: 1100px; margin: 0 auto; width: 100%; display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
        .hero-tag { display: inline-flex; align-items: center; gap: 8px; background: var(--warm); border: 1px solid var(--brown-l); color: var(--brown-d); font-size: .8rem; font-weight: 500; padding: 6px 16px; border-radius: 50px; margin-bottom: 24px; }
        .hero-tag span { width: 6px; height: 6px; border-radius: 50%; background: var(--brown); }
        .hero-title { font-family: 'Playfair Display', serif; font-size: clamp(2.4rem, 4vw, 3.6rem); line-height: 1.15; font-weight: 700; color: var(--dark); margin-bottom: 20px; }
        .hero-title em { font-style: italic; color: var(--brown); }
        .hero-desc { font-size: 1rem; line-height: 1.75; color: var(--muted); max-width: 460px; margin-bottom: 36px; }
        .hero-actions { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
        .btn-primary { padding: 14px 32px; border-radius: 50px; background: var(--brown); color: var(--white); font-weight: 500; font-size: .95rem; text-decoration: none; border: none; cursor: pointer; transition: background .2s, transform .15s, box-shadow .2s; box-shadow: 0 4px 20px rgba(176,128,96,.35); }
        .btn-primary:hover { background: var(--brown-d); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(176,128,96,.45); }
        .btn-ghost { padding: 14px 28px; border-radius: 50px; border: 1.5px solid var(--brown-l); color: var(--brown-d); font-size: .95rem; font-weight: 500; text-decoration: none; background: transparent; transition: all .2s; }
        .btn-ghost:hover { background: var(--warm); border-color: var(--brown); }

        .hero-visual { position: relative; display: flex; justify-content: center; }
        .hero-card { background: var(--white); border-radius: 24px; padding: 32px; box-shadow: 0 20px 60px rgba(74,48,32,.13); width: 100%; max-width: 380px; animation: floatCard 5s ease-in-out infinite; }
        @keyframes floatCard { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .card-avatar { width: 36px; height: 36px; border-radius: 50%; border: 2px solid var(--white); background: var(--brown-l); display: flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 600; color: var(--dark); margin-left: -8px; }
        .card-avatar:first-child { margin-left: 0; }
        .card-avatar-row { display: flex; }
        .card-badge { background: #FFF3E8; color: var(--brown-d); font-size: .75rem; font-weight: 600; padding: 4px 12px; border-radius: 50px; }
        .card-stat-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
        .card-stat { background: var(--cream); border-radius: 14px; padding: 16px; }
        .card-stat-num { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--dark); }
        .card-stat-label { font-size: .75rem; color: var(--muted); margin-top: 2px; }
        .card-trial-box { background: linear-gradient(135deg, var(--brown), var(--brown-d)); border-radius: 14px; padding: 16px; color: var(--white); }
        .card-trial-box .tl { font-size: .78rem; opacity: .75; margin-bottom: 4px; }
        .card-trial-box .tn { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700; }
        .card-trial-box .ts { font-size: .75rem; opacity: .7; margin-top: 2px; }

        #stats { background: var(--dark); padding: 48px 60px; }
        .stats-inner { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; text-align: center; }
        .stat-num { font-family: 'Playfair Display', serif; font-size: 2.4rem; font-weight: 700; color: var(--brown-l); }
        .stat-lbl { font-size: .85rem; color: rgba(255,255,255,.6); margin-top: 4px; }

        #fitur { padding: 100px 60px; }
        .section-inner { max-width: 1100px; margin: 0 auto; }
        .section-tag { display: inline-block; background: var(--warm); border: 1px solid var(--brown-l); color: var(--brown-d); font-size: .78rem; font-weight: 600; padding: 5px 16px; border-radius: 50px; margin-bottom: 16px; letter-spacing: .05em; text-transform: uppercase; }
        .section-title { font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 3vw, 2.6rem); font-weight: 700; color: var(--dark); margin-bottom: 12px; line-height: 1.2; }
        .section-desc { font-size: .95rem; color: var(--muted); max-width: 520px; line-height: 1.7; margin-bottom: 56px; }
        .fitur-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .fitur-card { background: var(--white); border-radius: 20px; padding: 32px; border: 1px solid rgba(212,184,150,.3); transition: transform .25s, box-shadow .25s; }
        .fitur-card:hover { transform: translateY(-6px); box-shadow: 0 16px 48px rgba(74,48,32,.1); }
        .fitur-icon { width: 52px; height: 52px; border-radius: 14px; background: var(--warm); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; font-size: 1.4rem; }
        .fitur-name { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 600; color: var(--dark); margin-bottom: 10px; }
        .fitur-desc { font-size: .875rem; color: var(--muted); line-height: 1.65; }

        #lisensi { padding: 100px 60px; background: var(--warm); }
        .lisensi-inner { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center; }
        .plan-card { background: var(--white); border-radius: 24px; padding: 40px; box-shadow: 0 12px 48px rgba(74,48,32,.1); border: 1px solid rgba(212,184,150,.3); }
        .plan-name { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: var(--dark); }
        .plan-price { font-family: 'Playfair Display', serif; font-size: 2.8rem; font-weight: 700; color: var(--brown); margin-top: 8px; }
        .plan-price span { font-size: 1rem; font-weight: 400; color: var(--muted); }
        .plan-divider { height: 1px; background: rgba(212,184,150,.4); margin: 24px 0; }
        .plan-list { list-style: none; display: flex; flex-direction: column; gap: 14px; }
        .plan-list li { display: flex; align-items: flex-start; gap: 12px; font-size: .9rem; color: var(--text); line-height: 1.5; }
        .plan-list li::before { content: '✓'; flex-shrink: 0; width: 20px; height: 20px; border-radius: 50%; background: var(--warm); color: var(--brown-d); font-weight: 700; font-size: .75rem; display: flex; align-items: center; justify-content: center; margin-top: 1px; }
        .plan-note { margin-top: 20px; background: #F9F4EE; border: 1px solid rgba(212,184,150,.5); border-radius: 12px; padding: 14px 16px; font-size: .8rem; color: var(--brown-d); line-height: 1.5; }
        .btn-full { display: block; width: 100%; margin-top: 28px; padding: 15px; border-radius: 50px; text-align: center; background: var(--brown); color: var(--white); font-weight: 500; font-size: .95rem; text-decoration: none; transition: background .2s, transform .15s; }
        .btn-full:hover { background: var(--brown-d); transform: translateY(-2px); }

        #cara { padding: 100px 60px; }
        .cara-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-top: 56px; }
        .cara-card { position: relative; padding: 32px 24px; background: var(--white); border-radius: 20px; border: 1px solid rgba(212,184,150,.3); }
        .cara-num { font-family: 'Playfair Display', serif; font-size: 3rem; font-weight: 700; color: rgba(212,184,150,.5); line-height: 1; margin-bottom: 16px; }
        .cara-title { font-weight: 600; font-size: .95rem; color: var(--dark); margin-bottom: 8px; }
        .cara-desc { font-size: .85rem; color: var(--muted); line-height: 1.6; }
        .cara-arrow { position: absolute; top: 50%; right: -14px; transform: translateY(-50%); width: 28px; height: 28px; border-radius: 50%; background: var(--brown-l); color: var(--dark); display: flex; align-items: center; justify-content: center; font-size: .8rem; z-index: 1; }
        .cara-card:last-child .cara-arrow { display: none; }

        #cta { padding: 100px 60px; background: linear-gradient(135deg, var(--dark), var(--brown-d)); text-align: center; position: relative; overflow: hidden; }
        #cta::before { content: ''; position: absolute; width: 500px; height: 500px; border-radius: 50%; background: rgba(255,255,255,.04); top: -200px; right: -100px; pointer-events: none; }
        .cta-title { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 4vw, 3rem); font-weight: 700; color: var(--white); margin-bottom: 16px; }
        .cta-desc { font-size: 1rem; color: rgba(255,255,255,.7); max-width: 480px; margin: 0 auto 36px; line-height: 1.7; }
        .btn-white { display: inline-block; padding: 15px 40px; border-radius: 50px; background: var(--white); color: var(--dark); font-weight: 600; font-size: .95rem; text-decoration: none; transition: transform .2s, box-shadow .2s; box-shadow: 0 4px 24px rgba(0,0,0,.15); }
        .btn-white:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(0,0,0,.2); }

        footer { background: var(--dark); padding: 48px 60px; border-top: 1px solid rgba(255,255,255,.08); }
        .footer-inner { max-width: 1100px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; }
        .footer-brand { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--brown-l); font-weight: 600; }
        .footer-copy { font-size: .8rem; color: rgba(255,255,255,.4); }

        .fade-up { opacity: 0; transform: translateY(28px); transition: opacity .6s ease, transform .6s ease; }
        .fade-up.visible { opacity: 1; transform: translateY(0); }

        @media (max-width: 900px) {
            nav { padding: 16px 24px; } .nav-links { display: none; }
            #hero { padding: 100px 24px 60px; } .hero-inner { grid-template-columns: 1fr; } .hero-visual { display: none; }
            #stats { padding: 40px 24px; } .stats-inner { grid-template-columns: 1fr 1fr; gap: 24px; }
            #fitur, #lisensi, #cara, #cta { padding: 60px 24px; }
            .fitur-grid { grid-template-columns: 1fr; } .lisensi-inner { grid-template-columns: 1fr; gap: 40px; }
            .cara-grid { grid-template-columns: 1fr 1fr; } footer { padding: 32px 24px; }
            .footer-inner { flex-direction: column; gap: 12px; text-align: center; }
        }
    </style>
</head>
<body>

{{-- ═══ PALET C: MOCHA NUDE 🤎 ═══ --}}

<nav id="navbar">
    <a href="#" class="nav-brand">
        <div class="nav-logo"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg></div>
        <span class="nav-brand-name">SiAlum</span>
    </a>
    <ul class="nav-links">
        <li><a href="#fitur">Fitur</a></li>
        <li><a href="#lisensi">Lisensi</a></li>
        <li><a href="#cara">Cara Daftar</a></li>
        <li><a href="{{ route('login') }}">Masuk</a></li>
        <li><a href="{{ route('permohonan-sekolah.public.create') }}" class="btn-nav">Daftar Sekarang</a></li>
    </ul>
</nav>

<section id="hero">
    <div class="hero-circle hero-circle-1"></div>
    <div class="hero-circle hero-circle-2"></div>
    <div class="hero-inner">
        <div>
            <div class="hero-tag"><span></span> Platform Alumni SMP Terpercaya</div>
            <h1 class="hero-title">Kelola Data Alumni<br><em>Lebih Mudah,</em><br>Lebih Rapi.</h1>
            <p class="hero-desc">SiAlum membantu sekolah menengah pertama mengelola data alumni, orang tua, dan jaringan sekolah dalam satu platform yang terintegrasi.</p>
            <div class="hero-actions">
                <a href="{{ route('permohonan-sekolah.public.create') }}" class="btn-primary">✦ Daftar Sekarang — Gratis 30 Hari</a>
                <a href="#fitur" class="btn-ghost">Lihat Fitur →</a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-card">
                <div class="card-header">
                    <div class="card-avatar-row">
                        <div class="card-avatar">A</div><div class="card-avatar">B</div><div class="card-avatar">C</div>
                    </div>
                    <div class="card-badge">● Aktif</div>
                </div>
                <div class="card-stat-row">
                    <div class="card-stat"><div class="card-stat-num">1.2k</div><div class="card-stat-label">Total Alumni</div></div>
                    <div class="card-stat"><div class="card-stat-num">48</div><div class="card-stat-label">Angkatan</div></div>
                    <div class="card-stat"><div class="card-stat-num">3</div><div class="card-stat-label">Sekolah</div></div>
                    <div class="card-stat"><div class="card-stat-num">98%</div><div class="card-stat-label">Data Lengkap</div></div>
                </div>
                <div class="card-trial-box">
                    <div class="tl">Trial Aktif</div>
                    <div class="tn">30 Hari Gratis</div>
                    <div class="ts">Mulai hari ini — tanpa kartu kredit</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="stats">
    <div class="stats-inner">
        <div class="fade-up"><div class="stat-num">10+</div><div class="stat-lbl">Sekolah Bergabung</div></div>
        <div class="fade-up" style="transition-delay:.1s"><div class="stat-num">5.000+</div><div class="stat-lbl">Data Alumni Terkelola</div></div>
        <div class="fade-up" style="transition-delay:.2s"><div class="stat-num">30 Hari</div><div class="stat-lbl">Trial Gratis</div></div>
        <div class="fade-up" style="transition-delay:.3s"><div class="stat-num">100%</div><div class="stat-lbl">Berbasis Web</div></div>
    </div>
</section>

<section id="fitur">
    <div class="section-inner">
        <div class="fade-up">
            <span class="section-tag">Fitur Unggulan</span>
            <h2 class="section-title">Semua yang Sekolah Anda Butuhkan</h2>
            <p class="section-desc">Dirancang khusus untuk pengelolaan alumni SMP dengan tampilan bersih dan mudah dioperasikan staf sekolah.</p>
        </div>
        <div class="fitur-grid">
            <div class="fitur-card fade-up"><div class="fitur-icon">🎓</div><div class="fitur-name">Data Alumni Lengkap</div><p class="fitur-desc">Simpan dan kelola profil alumni beserta riwayat pendidikan lanjutan, pekerjaan, dan informasi kontak secara terpusat.</p></div>
            <div class="fitur-card fade-up" style="transition-delay:.1s"><div class="fitur-icon">👨‍👩‍👧</div><div class="fitur-name">Data Orang Tua</div><p class="fitur-desc">Kelola informasi orang tua atau wali murid yang terhubung langsung dengan data alumni masing-masing.</p></div>
            <div class="fitur-card fade-up" style="transition-delay:.2s"><div class="fitur-icon">📊</div><div class="fitur-name">Laporan & Statistik</div><p class="fitur-desc">Visualisasi data alumni per tahun kelulusan, sebaran wilayah, dan jalur pendidikan lanjutan dalam grafik informatif.</p></div>
            <div class="fitur-card fade-up" style="transition-delay:.3s"><div class="fitur-icon">📥</div><div class="fitur-name">Import Data Excel</div><p class="fitur-desc">Upload data alumni secara massal menggunakan template Excel. Hemat waktu untuk sekolah yang sudah punya data existing.</p></div>
            <div class="fitur-card fade-up" style="transition-delay:.4s"><div class="fitur-icon">🔐</div><div class="fitur-name">Manajemen Pengguna</div><p class="fitur-desc">Atur hak akses berdasarkan peran: superadmin, admin sekolah, hingga guru dengan kontrol yang detail dan aman.</p></div>
            <div class="fitur-card fade-up" style="transition-delay:.5s"><div class="fitur-icon">🔔</div><div class="fitur-name">Notifikasi Real-time</div><p class="fitur-desc">Terima pemberitahuan langsung untuk permohonan masuk, perubahan data, dan pengingat masa lisensi.</p></div>
        </div>
    </div>
</section>

<section id="lisensi">
    <div class="lisensi-inner">
        <div class="fade-up">
            <span class="section-tag">Lisensi & Trial</span>
            <h2 class="section-title">Coba Gratis<br>30 Hari Penuh</h2>
            <p class="section-desc" style="margin-bottom:32px;">Tidak perlu bayar di awal. Daftar sekolah Anda, dapatkan kode lisensi trial via email, dan nikmati semua fitur selama 30 hari.</p>
            <ul style="list-style:none;display:flex;flex-direction:column;gap:14px;">
                <li style="display:flex;gap:12px;align-items:flex-start;"><span style="color:var(--brown);font-weight:700;margin-top:1px;">✦</span><span style="font-size:.9rem;color:var(--muted);line-height:1.6;">Kode lisensi dikirim otomatis ke email saat permohonan disetujui</span></li>
                <li style="display:flex;gap:12px;align-items:flex-start;"><span style="color:var(--brown);font-weight:700;margin-top:1px;">✦</span><span style="font-size:.9rem;color:var(--muted);line-height:1.6;">Trial berlaku 30 hari sejak aktivasi kode lisensi</span></li>
                <li style="display:flex;gap:12px;align-items:flex-start;"><span style="color:var(--brown);font-weight:700;margin-top:1px;">✦</span><span style="font-size:.9rem;color:var(--muted);line-height:1.6;">Seluruh fitur aktif penuh selama masa trial</span></li>
                <li style="display:flex;gap:12px;align-items:flex-start;"><span style="color:var(--brown);font-weight:700;margin-top:1px;">✦</span><span style="font-size:.9rem;color:var(--muted);line-height:1.6;">Setelah trial berakhir, hubungi admin untuk perpanjangan</span></li>
            </ul>
        </div>
        <div class="fade-up" style="transition-delay:.2s">
            <div class="plan-card">
                <div class="plan-name">Trial Plan</div>
                <div class="plan-price">Rp 0 <span>/ 30 hari pertama</span></div>
                <div class="plan-divider"></div>
                <ul class="plan-list">
                    <li>Akses semua fitur tanpa batasan</li>
                    <li>Kelola data alumni, orang tua & sekolah</li>
                    <li>Import data via Excel</li>
                    <li>Laporan & statistik lengkap</li>
                    <li>Manajemen pengguna multi-role</li>
                    <li>Notifikasi real-time</li>
                    <li>Dukungan teknis via email</li>
                </ul>
                <div class="plan-note">⏰ <strong>Pengingat otomatis</strong> dikirim H-7 sebelum masa trial berakhir.</div>
                <a href="{{ route('permohonan-sekolah.public.create') }}" class="btn-full">Mulai Trial Gratis →</a>
            </div>
        </div>
    </div>
</section>

<section id="cara">
    <div class="section-inner">
        <div class="fade-up">
            <span class="section-tag">Cara Daftar</span>
            <h2 class="section-title">4 Langkah Mudah Mulai Menggunakan SiAlum</h2>
        </div>
        <div class="cara-grid">
            <div class="cara-card fade-up"><div class="cara-num">01</div><div class="cara-title">Ajukan Permohonan</div><p class="cara-desc">Isi formulir permohonan pendaftaran sekolah dengan data sekolah Anda secara lengkap.</p><div class="cara-arrow">→</div></div>
            <div class="cara-card fade-up" style="transition-delay:.1s"><div class="cara-num">02</div><div class="cara-title">Tunggu Persetujuan</div><p class="cara-desc">Tim admin memverifikasi dan menyetujui permohonan Anda dalam 1×24 jam.</p><div class="cara-arrow">→</div></div>
            <div class="cara-card fade-up" style="transition-delay:.2s"><div class="cara-num">03</div><div class="cara-title">Cek Email Anda</div><p class="cara-desc">Akun login dan kode lisensi trial 30 hari dikirim otomatis ke email Anda.</p><div class="cara-arrow">→</div></div>
            <div class="cara-card fade-up" style="transition-delay:.3s"><div class="cara-num">04</div><div class="cara-title">Aktifkan & Mulai</div><p class="cara-desc">Login, masukkan kode lisensi, dan langsung kelola data alumni sekolah Anda!</p></div>
        </div>
    </div>
</section>

<section id="cta">
    <div class="fade-up">
        <h2 class="cta-title">Siap Bergabung?</h2>
        <p class="cta-desc">Daftarkan sekolah Anda sekarang dan rasakan kemudahan mengelola data alumni selama 30 hari gratis.</p>
        <a href="{{ route('permohonan-sekolah.public.create') }}" class="btn-white">✦ Daftar Sekolah Sekarang</a>
    </div>
</section>

<footer>
    <div class="footer-inner">
        <div class="footer-brand">SiAlum — Sistem Informasi Alumni</div>
        <div class="footer-copy">© {{ date('Y') }} SiAlum. Hak cipta dilindungi.</div>
    </div>
</footer>

<script>
    window.addEventListener('scroll', () => { document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 20); });
    const observer = new IntersectionObserver((entries) => { entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); }); }, { threshold: 0.12 });
    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>
</body>
</html>