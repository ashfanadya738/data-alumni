<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sekolah — SiAlum</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Outfit:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --c0: #FAF6F0; --c1: #EDE0D0; --c2: #D4B896;
            --c3: #B08060; --c4: #856040; --c5: #4A3020;
            --text: #2D1A0A; --muted: #907060; --white: #FFFFFF;
        }
        body { font-family: 'Outfit', sans-serif; background: var(--c0); color: var(--text); min-height: 100vh; }
        .topbar { background: var(--c5); padding: 16px 48px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .brand-dot { width: 32px; height: 32px; border-radius: 8px; background: var(--c3); display: flex; align-items: center; justify-content: center; }
        .brand-dot svg { width: 16px; height: 16px; fill: #fff; }
        .brand-name { font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; font-weight: 600; color: #fff; }
        .topbar-back { font-size: .8rem; color: rgba(255,255,255,.45); text-decoration: none; transition: color .2s; }
        .topbar-back:hover { color: var(--c2); }
        .page { max-width: 700px; margin: 0 auto; padding: 52px 24px 80px; }
        .page-head { text-align: center; margin-bottom: 40px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 7px; background: var(--c1); border: 1px solid var(--c2); color: var(--c4); font-size: .72rem; font-weight: 500; padding: 5px 14px; border-radius: 50px; margin-bottom: 14px; }
        .eyebrow-dot { width: 5px; height: 5px; border-radius: 50%; background: var(--c3); }
        .page-title { font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; font-weight: 600; color: var(--c5); line-height: 1.15; margin-bottom: 8px; }
        .page-title em { font-style: italic; color: var(--c3); }
        .page-desc { font-size: .875rem; color: var(--muted); line-height: 1.6; }

        /* STEPPER — sekarang 3 step */
        .stepper { display: flex; align-items: center; justify-content: center; margin-bottom: 40px; }
        .step-item { display: flex; align-items: center; gap: 10px; }
        .step-num { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: .85rem; font-weight: 600; border: 2px solid var(--c2); color: var(--muted); background: var(--white); transition: all .3s; flex-shrink: 0; }
        .step-num.active { background: var(--c3); border-color: var(--c3); color: var(--white); }
        .step-num.done { background: var(--c5); border-color: var(--c5); color: var(--white); font-size: .7rem; }
        .step-lbl { font-size: .85rem; font-weight: 500; color: var(--muted); transition: color .3s; }
        .step-lbl.active { color: var(--c5); font-weight: 600; }
        .step-connector { width: 60px; height: 2px; background: rgba(212,184,150,.3); margin: 0 10px; flex-shrink: 0; transition: background .3s; }
        .step-connector.done { background: var(--c4); }

        .card { background: var(--white); border-radius: 24px; padding: 48px; box-shadow: 0 12px 48px rgba(74,48,32,.09); border: 1px solid rgba(212,184,150,.2); }
        .panel { display: none; }
        .panel.active { display: block; animation: panelIn .3s ease; }
        @keyframes panelIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
        .panel-title { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 600; color: var(--c5); margin-bottom: 4px; }
        .panel-desc { font-size: .85rem; color: var(--muted); line-height: 1.6; margin-bottom: 28px; }
        .info-box { background: var(--c0); border: 1px solid rgba(212,184,150,.4); border-radius: 14px; padding: 16px 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 28px; }
        .info-lbl { font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: 2px; }
        .info-val { font-size: .875rem; font-weight: 500; color: var(--c5); }
        .sec-lbl { font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--c3); padding-bottom: 8px; margin-bottom: 18px; border-bottom: 1px solid rgba(212,184,150,.3); }
        .fg { margin-bottom: 18px; }
        .fg-row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .flabel { display: block; font-size: .75rem; font-weight: 500; color: var(--c5); margin-bottom: 6px; }
        .flabel .opt { font-weight: 400; color: var(--muted); font-size: .7rem; }
        .finput, .fselect { width: 100%; padding: 11px 16px; border: 1.5px solid rgba(212,184,150,.35); border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: .9rem; color: var(--text); background: var(--c0); transition: border-color .2s, box-shadow .2s, background .2s; appearance: none; }
        .finput:focus, .fselect:focus { outline: none; border-color: var(--c3); box-shadow: 0 0 0 3px rgba(176,128,96,.1); background: var(--white); }
        .finput:read-only { background: var(--c1); color: var(--muted); cursor: default; }
        .finput.err, .fselect.err { border-color: #D94040; }
        .fselect-wrap { position: relative; }
        .fselect-wrap::after { content: '▾'; position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; font-size: .75rem; }
        .pass-wrap { position: relative; }
        .pass-wrap .finput { padding-right: 44px; }
        .pass-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 0; opacity: .4; transition: opacity .2s; }
        .pass-toggle:hover { opacity: .7; }
        .pass-toggle svg { width: 17px; height: 17px; stroke: var(--c5); fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; display: block; }
        .fhint { font-size: .72rem; color: var(--muted); margin-top: 5px; line-height: 1.5; }
        .ferr  { font-size: .72rem; color: #C0392B; margin-top: 4px; }
        .strength-bar { display: flex; gap: 4px; margin-top: 8px; }
        .strength-seg { flex: 1; height: 3px; border-radius: 2px; background: rgba(212,184,150,.3); transition: background .3s; }
        .strength-seg.s1 { background: #E05050; } .strength-seg.s2 { background: #E07020; }
        .strength-seg.s3 { background: #C8A030; } .strength-seg.s4 { background: #50A060; }
        .strength-txt { font-size: .68rem; color: var(--muted); margin-top: 3px; }
        .panel-divider { height: 1px; background: rgba(212,184,150,.25); margin: 28px 0; }
        .btn-row { display: flex; align-items: center; justify-content: space-between; margin-top: 32px; padding-top: 24px; border-top: 1px solid rgba(212,184,150,.2); }
        .btn-back { padding: 11px 28px; border-radius: 50px; border: 1.5px solid var(--c2); color: var(--c4); font-size: .875rem; font-weight: 500; background: transparent; cursor: pointer; font-family: 'Outfit', sans-serif; transition: all .2s; }
        .btn-back:hover { background: var(--c1); }
        .btn-next { padding: 11px 32px; border-radius: 50px; background: var(--c3); color: var(--white); border: none; font-size: .875rem; font-weight: 500; cursor: pointer; font-family: 'Outfit', sans-serif; transition: background .2s, transform .15s, box-shadow .2s; box-shadow: 0 4px 16px rgba(176,128,96,.28); }
        .btn-next:hover { background: var(--c4); transform: translateY(-1px); }
        .btn-submit { padding: 12px 40px; border-radius: 50px; background: var(--c5); color: var(--white); border: none; font-size: .9rem; font-weight: 500; cursor: pointer; font-family: 'Outfit', sans-serif; transition: background .2s, transform .15s, box-shadow .2s; box-shadow: 0 6px 24px rgba(74,48,32,.22); }
        .btn-submit:hover { background: var(--c4); transform: translateY(-1px); }
        .alert { padding: 12px 16px; border-radius: 12px; font-size: .82rem; margin-bottom: 24px; }
        .alert-e { background: #FEF0EE; border: 1px solid #F4B8B0; color: #A1200F; }
        .alert-s { background: #EDFAF1; border: 1px solid #A8E6BF; color: #1A6B38; }

        /* ══ STEP 3: PILIH CARA MULAI ══ */
        .pilihan-wrap {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 8px;
        }
        .pilihan-card {
            border: 2px solid rgba(212,184,150,.3);
            border-radius: 20px;
            padding: 28px 22px;
            cursor: pointer;
            transition: all .25s;
            position: relative;
            overflow: hidden;
            text-align: center;
            background: var(--white);
        }
        .pilihan-card:hover {
            border-color: var(--c3);
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(176,128,96,.15);
        }
        .pilihan-card.selected {
            border-color: var(--c4);
            background: var(--c0);
            box-shadow: 0 8px 32px rgba(74,48,32,.12);
        }
        .pilihan-card.selected::before {
            content: '✓';
            position: absolute;
            top: 12px; right: 14px;
            width: 22px; height: 22px;
            background: var(--c4);
            color: #fff;
            border-radius: 50%;
            font-size: .65rem;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
        }
        .pilihan-icon {
            font-size: 2.2rem;
            margin-bottom: 12px;
            display: block;
        }
        .pilihan-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--c5);
            margin-bottom: 6px;
        }
        .pilihan-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 50px;
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-bottom: 10px;
        }
        .pilihan-badge.trial { background: var(--c1); color: var(--c4); }
        .pilihan-badge.langganan { background: #FEF9C3; color: #854D0E; }
        .pilihan-desc {
            font-size: .78rem;
            color: var(--muted);
            line-height: 1.6;
        }
        .pilihan-note {
            font-size: .7rem;
            margin-top: 10px;
            color: var(--muted);
        }
        .pilihan-note.warn { color: #C0392B; }
        .pilihan-note.ok { color: #1A6B38; font-weight: 500; }

        /* ══ MODAL PAKET LANGGANAN ══ */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(30,12,5,.6);
            backdrop-filter: blur(6px);
            z-index: 200;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-overlay.open { display: flex; animation: fadeIn .25s ease; }
        @keyframes fadeIn { from { opacity:0; } to { opacity:1; } }
        .modal-box {
            background: var(--white);
            border-radius: 28px;
            padding: 40px;
            max-width: 560px;
            width: 100%;
            position: relative;
            box-shadow: 0 32px 80px rgba(30,12,5,.25);
            animation: slideUp .3s ease;
        }
        @keyframes slideUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .modal-close {
            position: absolute;
            top: 16px; right: 16px;
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--c1);
            border: none;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
            color: var(--c4);
            transition: background .2s;
        }
        .modal-close:hover { background: var(--c2); }
        .modal-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.55rem;
            font-weight: 600;
            color: var(--c5);
            margin-bottom: 4px;
        }
        .modal-desc { font-size: .82rem; color: var(--muted); margin-bottom: 24px; }

        /* Toggle Bulanan/Tahunan */
        .periode-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .periode-label { font-size: .82rem; color: var(--muted); font-weight: 500; }
        .periode-label.active { color: var(--c5); font-weight: 600; }
        .toggle-switch {
            width: 48px; height: 26px;
            background: var(--c3);
            border-radius: 50px;
            border: none;
            cursor: pointer;
            position: relative;
            transition: background .2s;
        }
        .toggle-switch::after {
            content: '';
            position: absolute;
            width: 20px; height: 20px;
            border-radius: 50%;
            background: #fff;
            top: 3px; left: 3px;
            transition: transform .25s;
        }
        .toggle-switch.tahunan::after { transform: translateX(22px); }
        .toggle-switch.tahunan { background: var(--c5); }
        .hemat-badge {
            background: #DCFCE7;
            color: #166534;
            font-size: .6rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 50px;
        }

        /* Grid Paket */
        .paket-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        .paket-item {
            border: 2px solid rgba(212,184,150,.3);
            border-radius: 16px;
            padding: 18px 16px;
            cursor: pointer;
            transition: all .2s;
            position: relative;
            overflow: hidden;
        }
        .paket-item:hover { border-color: var(--c3); transform: translateY(-2px); }
        .paket-item.selected { border-color: var(--c4); background: var(--c0); }
        .paket-item.selected::after {
            content: '✓';
            position: absolute;
            top: 8px; right: 10px;
            width: 18px; height: 18px;
            background: var(--c4);
            color: #fff;
            border-radius: 50%;
            font-size: .55rem;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
        }
        .paket-item.populer::before {
            content: '⭐ TERPOPULER';
            position: absolute;
            top: 0; left: 0; right: 0;
            background: var(--c4);
            color: #fff;
            font-size: .55rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-align: center;
            padding: 4px;
        }
        .paket-item.populer { padding-top: 28px; border-color: var(--c3); }
        .paket-nama { font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: 4px; }
        .paket-harga { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 600; color: var(--c5); line-height: 1.1; }
        .paket-period { font-size: .65rem; color: var(--muted); }
        .paket-hemat { font-size: .62rem; font-weight: 600; color: #166534; margin-top: 4px; background: #DCFCE7; display: inline-block; padding: 1px 6px; border-radius: 4px; }

        .modal-info {
            background: var(--c0);
            border: 1px solid rgba(212,184,150,.4);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: .78rem;
            color: var(--muted);
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .modal-info strong { color: var(--c5); }

        .btn-bayar {
            width: 100%;
            padding: 14px;
            border-radius: 50px;
            background: linear-gradient(135deg, var(--c4), var(--c5));
            color: #fff;
            border: none;
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Outfit', sans-serif;
            transition: all .2s;
            box-shadow: 0 6px 24px rgba(74,48,32,.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-bayar:hover { transform: translateY(-1px); box-shadow: 0 10px 32px rgba(74,48,32,.3); }
        .btn-bayar:disabled { opacity: .6; cursor: not-allowed; transform: none; }

        /* Step 3 btn */
        .btn-lanjut-trial {
            padding: 12px 36px;
            border-radius: 50px;
            background: var(--c5);
            color: var(--white);
            border: none;
            font-size: .9rem;
            font-weight: 500;
            cursor: pointer;
            font-family: 'Outfit', sans-serif;
            transition: all .2s;
            box-shadow: 0 4px 16px rgba(74,48,32,.2);
        }
        .btn-lanjut-trial:hover { background: var(--c4); transform: translateY(-1px); }
        .btn-lanjut-trial:disabled { opacity: .5; cursor: not-allowed; }

        @media (max-width: 600px) {
            .topbar { padding: 14px 20px; } .page { padding: 32px 16px 60px; }
            .card { padding: 28px 20px; } .fg-row { grid-template-columns: 1fr; }
            .step-lbl { display: none; } .step-connector { width: 40px; }
            .pilihan-wrap { grid-template-columns: 1fr; }
            .paket-grid { grid-template-columns: 1fr 1fr; }
            .modal-box { padding: 28px 20px; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <a href="{{ url('/') }}" class="brand">
        <div class="brand-dot"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg></div>
        <span class="brand-name">SiAlum</span>
    </a>
    <a href="{{ url('/') }}" class="topbar-back">← Kembali ke Beranda</a>
</div>

<div class="page">
    <div class="page-head">
        <div class="eyebrow"><span class="eyebrow-dot"></span> Pendaftaran Sekolah</div>
        <h1 class="page-title">Daftarkan <em>Sekolah</em> Anda</h1>
        <p class="page-desc">Isi formulir berikut untuk mengajukan permohonan bergabung dengan SiAlum.</p>
    </div>

    {{-- STEPPER 3 LANGKAH --}}
    <div class="stepper">
        <div class="step-item">
            <div class="step-num active" id="sn1">1</div>
            <span class="step-lbl active" id="sl1">Info Sekolah</span>
        </div>
        <div class="step-connector" id="sc1"></div>
        <div class="step-item">
            <div class="step-num" id="sn2">2</div>
            <span class="step-lbl" id="sl2">Akun Admin</span>
        </div>
        <div class="step-connector" id="sc2"></div>
        <div class="step-item">
            <div class="step-num" id="sn3">3</div>
            <span class="step-lbl" id="sl3">Cara Mulai</span>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-e">⚠ {{ $errors->first() }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-s">✓ {{ session('success') }}</div>
    @endif

    <form action="{{ route('permohonan-sekolah.public.store') }}" method="POST" id="mainForm">
        @csrf
        {{-- Hidden field untuk menandai tipe pendaftaran --}}
        <input type="hidden" name="tipe_daftar" id="tipe_daftar" value="trial">
        <input type="hidden" name="paket_langganan" id="paket_langganan" value="">

        {{-- ════════════════════════════════
             STEP 1 — INFO SEKOLAH & LOKASI
        ════════════════════════════════ --}}
        <div class="panel active" id="p1">
            <div class="card">
                <div class="panel-title">Informasi Sekolah</div>
                <p class="panel-desc">Lengkapi data sekolah, lokasi, dan kontak resmi sekolah.</p>

                <div class="info-box">
                    <div><div class="info-lbl">Kode Permohonan</div><div class="info-val">Otomatis dibuat sistem</div></div>
                    <div><div class="info-lbl">Tanggal Permohonan</div><div class="info-val">{{ date('d M Y') }}</div></div>
                </div>

                <div class="sec-lbl">Data Sekolah</div>

                <div class="fg">
                    <label class="flabel">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" id="f_nama"
                           value="{{ old('nama_sekolah') }}"
                           placeholder="Contoh: SMP Negeri 1 Jakarta"
                           class="finput {{ $errors->has('nama_sekolah') ? 'err' : '' }}">
                    @error('nama_sekolah')<div class="ferr">{{ $message }}</div>@enderror
                </div>

                <div class="fg">
                    <label class="flabel">Jenjang Sekolah</label>
                    <input type="text" class="finput" value="SMP (Sekolah Menengah Pertama)" readonly>
                    <input type="hidden" name="jenjang_sekolah" value="SMP">
                </div>

                <div class="panel-divider"></div>
                <div class="sec-lbl">Lokasi Sekolah</div>

                <div class="fg">
                    <label class="flabel">Provinsi</label>
                    <div class="fselect-wrap">
                        <select name="provinsiID" id="provinsiID" class="fselect {{ $errors->has('provinsiID') ? 'err' : '' }}">
                            <option value="">-- Pilih Provinsi --</option>
                            @foreach($provinsi as $prov)
                                <option value="{{ $prov->provinsiID }}" {{ old('provinsiID') == $prov->provinsiID ? 'selected' : '' }}>{{ $prov->nama_provinsi }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('provinsiID')<div class="ferr">{{ $message }}</div>@enderror
                </div>

                <div class="fg">
                    <label class="flabel">Kabupaten / Kota</label>
                    <div class="fselect-wrap">
                        <select name="kabupatenID" id="kabupatenID" class="fselect {{ $errors->has('kabupatenID') ? 'err' : '' }}">
                            <option value="">-- Pilih Provinsi terlebih dahulu --</option>
                        </select>
                    </div>
                    @error('kabupatenID')<div class="ferr">{{ $message }}</div>@enderror
                </div>

                <div class="fg-row">
                    <div class="fg">
                        <label class="flabel">Kecamatan <span class="opt">(Opsional)</span></label>
                        <div class="fselect-wrap">
                            <select name="kecamatanID" id="kecamatanID" class="fselect">
                                <option value="">-- Pilih Kabupaten dulu --</option>
                            </select>
                        </div>
                    </div>
                    <div class="fg">
                        <label class="flabel">Desa / Kelurahan <span class="opt">(Opsional)</span></label>
                        <div class="fselect-wrap">
                            <select name="desaID" id="desaID" class="fselect">
                                <option value="">-- Pilih Kecamatan dulu --</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="panel-divider"></div>
                <div class="sec-lbl">Kontak Resmi Sekolah</div>
        
                <div class="fg-row">
                    <div class="fg">
                        <label class="flabel">Email Sekolah</label>
                        <input type="email" name="email_kontak" id="f_emailSekolah"
                               value="{{ old('email_kontak') }}"
                               placeholder="info@sekolah.sch.id"
                               class="finput {{ $errors->has('email_kontak') ? 'err' : '' }}">
                        <p class="fhint">Email resmi / kontak sekolah</p>
                        @error('email_kontak')<div class="ferr">{{ $message }}</div>@enderror
                    </div>
                    <div class="fg">
                        <label class="flabel">Nomor Kontak Sekolah</label>
                        <input type="text" name="no_kontak" id="f_nokontak"
                               value="{{ old('no_kontak') }}"
                               placeholder="08xxxxxxxxxx"
                               class="finput {{ $errors->has('no_kontak') ? 'err' : '' }}">
                        <p class="fhint">Telepon / WhatsApp sekolah</p>
                        @error('no_kontak')<div class="ferr">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="btn-row">
                    <span></span>
                    <button type="button" class="btn-next" onclick="goStep2()">Lanjut — Buat Akun Admin →</button>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════
             STEP 2 — REGISTRASI AKUN ADMIN
        ════════════════════════════════ --}}
        <div class="panel" id="p2">
            <div class="card">
                <div class="panel-title">Buat Akun Admin</div>
                <p class="panel-desc">Akun ini digunakan untuk login ke sistem. Notifikasi persetujuan & kode lisensi akan dikirim ke email admin.</p>

                <div class="sec-lbl">Data Diri Admin</div>

                <div class="fg">
                    <label class="flabel">Nama Lengkap Admin</label>
                    <input type="text" name="nama_admin" id="f_namaAdmin"
                           value="{{ old('nama_admin') }}"
                           placeholder="Nama lengkap admin sekolah"
                           class="finput {{ $errors->has('nama_admin') ? 'err' : '' }}">
                    @error('nama_admin')<div class="ferr">{{ $message }}</div>@enderror
                </div>

                <div class="fg">
                    <label class="flabel">Email Admin</label>
                    <input type="email" name="email_admin" id="f_emailAdmin"
                           value="{{ old('email_admin') }}"
                           placeholder="admin@gmail.com"
                           class="finput {{ $errors->has('email_admin') ? 'err' : '' }}">
                    <p class="fhint">📧 Untuk <strong>login</strong> & menerima <strong>notifikasi persetujuan + kode lisensi</strong><br>Boleh berbeda dari email sekolah</p>
                    @error('email_admin')<div class="ferr">{{ $message }}</div>@enderror
                </div>

                <div class="panel-divider"></div>
                <div class="sec-lbl">Buat Password</div>

                <div class="fg">
                    <label class="flabel">Password</label>
                    <div class="pass-wrap">
                        <input type="password" name="password" id="f_pass"
                               placeholder="Minimal 8 karakter"
                               class="finput {{ $errors->has('password') ? 'err' : '' }}"
                               oninput="checkStrength(this.value)">
                        <button type="button" class="pass-toggle" onclick="togglePass('f_pass','eye1')">
                            <svg id="eye1" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="strength-bar">
                        <div class="strength-seg" id="seg1"></div><div class="strength-seg" id="seg2"></div>
                        <div class="strength-seg" id="seg3"></div><div class="strength-seg" id="seg4"></div>
                    </div>
                    <div class="strength-txt" id="strengthTxt"></div>
                    @error('password')<div class="ferr">{{ $message }}</div>@enderror
                </div>

                <div class="fg">
                    <label class="flabel">Konfirmasi Password</label>
                    <div class="pass-wrap">
                        <input type="password" name="password_confirmation" id="f_passConf"
                               placeholder="Ulangi password"
                               class="finput"
                               oninput="checkMatch()">
                        <button type="button" class="pass-toggle" onclick="togglePass('f_passConf','eye2')">
                            <svg id="eye2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="fhint" id="matchMsg"></div>
                </div>

                <div class="btn-row">
                    <button type="button" class="btn-back" onclick="goStep1()">← Kembali</button>
                    <button type="button" class="btn-next" onclick="goStep3()">Lanjut — Pilih Cara Mulai →</button>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════
             STEP 3 — PILIH CARA MULAI
        ════════════════════════════════ --}}
        <div class="panel" id="p3">
            <div class="card">
                <div class="panel-title">Pilih Cara Mulai</div>
                <p class="panel-desc">Hampir selesai! Pilih bagaimana Anda ingin memulai menggunakan SiAlum.</p>

                <div class="pilihan-wrap">
                    {{-- PILIHAN TRIAL --}}
                    <div class="pilihan-card selected" id="card-trial" onclick="pilihTipe('trial')">
                        <span class="pilihan-icon">🎯</span>
                        <div class="pilihan-title">Coba Gratis</div>
                        <span class="pilihan-badge trial">Trial 30 Hari</span>
                        <p class="pilihan-desc">Coba semua fitur SiAlum secara gratis. Tidak perlu kartu kredit.</p>
                        <p class="pilihan-note warn">⏳ Perlu persetujuan superadmin terlebih dahulu</p>
                    </div>

                    {{-- PILIHAN BERLANGGANAN --}}
                    <div class="pilihan-card" id="card-langganan" onclick="pilihTipe('langganan')">
                        <span class="pilihan-icon">⚡</span>
                        <div class="pilihan-title">Berlangganan</div>
                        <span class="pilihan-badge langganan">Langsung Aktif</span>
                        <p class="pilihan-desc">Pilih paket & bayar sekarang. Akun langsung aktif tanpa menunggu.</p>
                        <p class="pilihan-note ok">✓ Aktivasi instan setelah pembayaran</p>
                    </div>
                </div>

                {{-- INFO berdasarkan pilihan --}}
                <div id="info-trial" style="margin-top:16px; background:var(--c0); border:1px solid rgba(212,184,150,.4); border-radius:12px; padding:14px 18px; font-size:.78rem; color:var(--muted); line-height:1.7;">
                    📋 <strong style="color:var(--c5);">Alur Trial:</strong> Permohonan dikirim → Superadmin review (1-2 hari kerja) → Jika disetujui, kode lisensi & akses dikirim ke email admin.
                </div>
                <div id="info-langganan" style="display:none; margin-top:16px; background:#FFFBEB; border:1px solid #FDE68A; border-radius:12px; padding:14px 18px; font-size:.78rem; color:#78350F; line-height:1.7;">
                    ⚡ <strong>Alur Berlangganan:</strong> Klik tombol di bawah → Pilih paket → Bayar via Midtrans → Akun langsung aktif + kode lisensi dikirim otomatis ke email admin.
                </div>

                <div class="btn-row">
                    <button type="button" class="btn-back" onclick="goStep2()">← Kembali</button>
                    <button type="button" class="btn-lanjut-trial" id="btn-lanjut" onclick="handleLanjut()">
                        ✦ Kirim Permohonan Trial
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>

{{-- ══════════════════════════════════════
     MODAL PILIH PAKET LANGGANAN
══════════════════════════════════════ --}}
<div class="modal-overlay" id="modalLangganan">
    <div class="modal-box">
        <button class="modal-close" onclick="tutupModal()">✕</button>

        <div class="modal-title">Pilih Paket Langganan</div>
        <p class="modal-desc">Semua paket sudah termasuk semua fitur SiAlum. Pilih durasi yang paling sesuai.</p>

        {{-- Toggle Bulanan / Tahunan --}}
        <div class="periode-toggle">
            <span class="periode-label active" id="lbl-bulanan">Bulanan</span>
            <button type="button" class="toggle-switch" id="togglePeriode" onclick="togglePeriode()"></button>
            <span class="periode-label" id="lbl-tahunan">Tahunan</span>
            <span class="hemat-badge">Hemat s/d 25%</span>
        </div>

        {{-- Grid Paket --}}
        <div class="paket-grid" id="paketGrid">
            {{-- Diisi via JS --}}
        </div>

        <div class="modal-info">
            📧 Setelah pembayaran berhasil, <strong>kode lisensi & akses login</strong> akan dikirim otomatis ke email admin yang Anda daftarkan. Akun langsung aktif tanpa menunggu persetujuan.
        </div>

        <button type="button" class="btn-bayar" id="btnBayar" onclick="prosesLangganan()">
            <span id="btnBayarText">💳 Bayar & Aktifkan Sekarang</span>
        </button>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<script>
// ═══════════════════════════════════════
// DATA PAKET
// ═══════════════════════════════════════
const paketData = {
    bulanan: [
        { id: 'bulanan',    nama: '1 Bulan',   harga: 'Rp 50.000',  raw: 50000,  period: '/30 hari',  hemat: '',        populer: false },
        { id: 'tiga_bulan', nama: '3 Bulan',   harga: 'Rp 135.000', raw: 135000, period: '/90 hari',  hemat: 'Hemat 10%', populer: true  },
        { id: 'enam_bulan', nama: '6 Bulan',   harga: 'Rp 240.000', raw: 240000, period: '/180 hari', hemat: 'Hemat 20%', populer: false },
        { id: 'tahunan',    nama: '12 Bulan',  harga: 'Rp 450.000', raw: 450000, period: '/365 hari', hemat: 'Hemat 25%', populer: false },
    ]
};

let modePeriode = 'bulanan';
let selectedPaket = 'tiga_bulan';
let tipeDaftar = 'trial';

// ═══════════════════════════════════════
// STEP NAVIGATION
// ═══════════════════════════════════════
function setStep(step) {
    for (let i = 1; i <= 3; i++) {
        document.getElementById('p' + i).classList.remove('active');
        const sn = document.getElementById('sn' + i);
        const sl = document.getElementById('sl' + i);
        sn.classList.remove('active', 'done');
        sl.classList.remove('active');
        if (i < step) {
            sn.classList.add('done');
            sn.textContent = '✓';
        } else if (i === step) {
            sn.classList.add('active');
            sn.textContent = i;
            sl.classList.add('active');
        } else {
            sn.textContent = i;
        }
        if (i < 3) {
            const sc = document.getElementById('sc' + i);
            sc.classList.toggle('done', i < step);
        }
    }
    document.getElementById('p' + step).classList.add('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function goStep2() {
    const nama         = document.getElementById('f_nama').value.trim();
    const prov         = document.getElementById('provinsiID').value;
    const kab          = document.getElementById('kabupatenID').value;
    const emailSekolah = document.getElementById('f_emailSekolah').value.trim();
    const nokontak     = document.getElementById('f_nokontak').value.trim();

    if (!nama)         { alert('Nama sekolah wajib diisi!'); document.getElementById('f_nama').focus(); return; }
    if (!prov)         { alert('Provinsi wajib dipilih!'); return; }
    if (!kab)          { alert('Kabupaten / Kota wajib dipilih!'); return; }
    if (!emailSekolah) { alert('Email sekolah wajib diisi!'); document.getElementById('f_emailSekolah').focus(); return; }
    if (!nokontak)     { alert('Nomor kontak sekolah wajib diisi!'); document.getElementById('f_nokontak').focus(); return; }

    setStep(2);
}

function goStep1() { setStep(1); }

function goStep3() {
    const namaAdmin  = document.getElementById('f_namaAdmin').value.trim();
    const emailAdmin = document.getElementById('f_emailAdmin').value.trim();
    const pass       = document.getElementById('f_pass').value;
    const passConf   = document.getElementById('f_passConf').value;

    if (!namaAdmin)  { alert('Nama admin wajib diisi!'); document.getElementById('f_namaAdmin').focus(); return; }
    if (!emailAdmin) { alert('Email admin wajib diisi!'); document.getElementById('f_emailAdmin').focus(); return; }
    if (!pass)       { alert('Password wajib diisi!'); document.getElementById('f_pass').focus(); return; }
    if (pass.length < 8) { alert('Password minimal 8 karakter!'); document.getElementById('f_pass').focus(); return; }
    if (pass !== passConf) { alert('Password dan konfirmasi password tidak cocok!'); document.getElementById('f_passConf').focus(); return; }

    setStep(3);
}

// ═══════════════════════════════════════
// PILIHAN TRIAL / LANGGANAN
// ═══════════════════════════════════════
function pilihTipe(tipe) {
    tipeDaftar = tipe;
    document.getElementById('tipe_daftar').value = tipe;

    document.getElementById('card-trial').classList.toggle('selected', tipe === 'trial');
    document.getElementById('card-langganan').classList.toggle('selected', tipe === 'langganan');

    document.getElementById('info-trial').style.display    = tipe === 'trial'     ? 'block' : 'none';
    document.getElementById('info-langganan').style.display = tipe === 'langganan' ? 'block' : 'none';

    const btn = document.getElementById('btn-lanjut');
    if (tipe === 'trial') {
        btn.textContent = '✦ Kirim Permohonan Trial';
    } else {
        btn.textContent = '⚡ Pilih Paket & Bayar →';
    }
}

function handleLanjut() {
    if (tipeDaftar === 'trial') {
        document.getElementById('mainForm').submit();
    } else {
        bukaModal();
    }
}

// ═══════════════════════════════════════
// MODAL PAKET
// ═══════════════════════════════════════
function bukaModal() {
    renderPaket();
    document.getElementById('modalLangganan').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function tutupModal() {
    document.getElementById('modalLangganan').classList.remove('open');
    document.body.style.overflow = '';
}

function togglePeriode() {
    modePeriode = modePeriode === 'bulanan' ? 'tahunan' : 'bulanan';
    const btn = document.getElementById('togglePeriode');
    btn.classList.toggle('tahunan', modePeriode === 'tahunan');
    document.getElementById('lbl-bulanan').classList.toggle('active', modePeriode === 'bulanan');
    document.getElementById('lbl-tahunan').classList.toggle('active', modePeriode === 'tahunan');
    renderPaket();
}

function renderPaket() {
    const paket = paketData.bulanan; // bisa dikembangkan untuk tahunan
    const grid = document.getElementById('paketGrid');
    grid.innerHTML = paket.map(p => `
        <div class="paket-item ${p.populer ? 'populer' : ''} ${selectedPaket === p.id ? 'selected' : ''}"
             onclick="pilihPaket('${p.id}')">
            <div class="paket-nama">${p.nama}</div>
            <div class="paket-harga">${p.harga}</div>
            <div class="paket-period">${p.period}</div>
            ${p.hemat ? `<div class="paket-hemat">${p.hemat}</div>` : ''}
        </div>
    `).join('');
}

function pilihPaket(id) {
    selectedPaket = id;
    document.getElementById('paket_langganan').value = id;
    renderPaket();
}

// ═══════════════════════════════════════
// PROSES LANGGANAN — Submit form dulu, lalu Midtrans
// ═══════════════════════════════════════
function prosesLangganan() {
    if (!selectedPaket) { alert('Silakan pilih paket terlebih dahulu!'); return; }

    document.getElementById('paket_langganan').value = selectedPaket;
    document.getElementById('tipe_daftar').value = 'langganan';

    const btn = document.getElementById('btnBayar');
    btn.disabled = true;
    document.getElementById('btnBayarText').textContent = '⏳ Memproses pendaftaran...';

    // Kumpulkan data form
    const formData = new FormData(document.getElementById('mainForm'));

    // Step 1: Submit form pendaftaran dulu (mendapat order_id / snap_token)
   fetch('{{ route("permohonan-sekolah.public.snap_token") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw data;
        return data;
    })
    .then(data => {
        if (data.snap_token) {
            document.getElementById('btnBayarText').textContent = '💳 Bayar & Aktifkan Sekarang';
            btn.disabled = false;

            // Step 2: Buka Midtrans Snap
            snap.pay(data.snap_token, {
                onSuccess: function(result) {
                    tutupModal();
                    // Redirect ke halaman sukses
                    window.location.href = '{{ route("permohonan-sekolah.public.sukses") }}?order_id=' + result.order_id + '&status=langganan';
                },
                onPending: function(result) {
                    tutupModal();
                    alert('Pembayaran pending. Silakan selesaikan pembayaran Anda.');
                    window.location.href = '{{ route("permohonan-sekolah.public.sukses") }}?order_id=' + result.order_id + '&status=pending';
                },
                onError: function(result) {
                    btn.disabled = false;
                    document.getElementById('btnBayarText').textContent = '💳 Bayar & Aktifkan Sekarang';
                    alert('Pembayaran gagal. Silakan coba lagi.');
                },
                onClose: function() {
                    btn.disabled = false;
                    document.getElementById('btnBayarText').textContent = '💳 Bayar & Aktifkan Sekarang';
                }
            });
        } else {
            throw { message: 'Snap token tidak ditemukan.' };
        }
    })
    .catch(err => {
        btn.disabled = false;
        document.getElementById('btnBayarText').textContent = '💳 Bayar & Aktifkan Sekarang';
        let msg = err.message || err.error || 'Terjadi kesalahan. Silakan coba lagi.';
        if (err.errors) {
            const firstKey = Object.keys(err.errors)[0];
            msg = err.errors[firstKey][0];
        }
        alert('❌ ' + msg);
    });
}

// Tutup modal kalau klik overlay
document.getElementById('modalLangganan').addEventListener('click', function(e) {
    if (e.target === this) tutupModal();
});

// ═══════════════════════════════════════
// PASSWORD HELPERS
// ═══════════════════════════════════════
function checkStrength(val) {
    const segs = ['seg1','seg2','seg3','seg4'].map(id => document.getElementById(id));
    const txt  = document.getElementById('strengthTxt');
    segs.forEach(s => s.className = 'strength-seg');
    let score = 0;
    if (val.length >= 8) score++; if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++; if (/[^A-Za-z0-9]/.test(val)) score++;
    const labels = ['','Lemah','Cukup','Kuat','Sangat kuat'];
    const cls    = ['','s1','s2','s3','s4'];
    for (let i = 0; i < score; i++) segs[i].classList.add(cls[score]);
    txt.textContent = val.length > 0 ? labels[score] : '';
}

function checkMatch() {
    const p = document.getElementById('f_pass').value;
    const c = document.getElementById('f_passConf').value;
    const el = document.getElementById('matchMsg');
    if (!c) { el.textContent = ''; return; }
    el.style.color = p === c ? '#1A6B38' : '#C0392B';
    el.textContent = p === c ? '✓ Password cocok' : '✗ Password tidak cocok';
}

function togglePass(inputId, iconId) {
    const inp = document.getElementById(inputId), icon = document.getElementById(iconId);
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        inp.type = 'password';
        icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}

// ═══════════════════════════════════════
// DROPDOWN WILAYAH
// ═══════════════════════════════════════
$(document).ready(function() {
    function loadDropdown(url, data, target, placeholder, oldVal) {
        $(target).html('<option value="">Memuat...</option>');
        $.get(url, data, function(res) {
            let opts = `<option value="">${placeholder}</option>`;
            res.forEach(item => {
                const keys = Object.keys(item);
                opts += `<option value="${item[keys[0]]}" ${oldVal == item[keys[0]] ? 'selected' : ''}>${item[keys[1]]}</option>`;
            });
            $(target).html(opts);
        }).fail(() => $(target).html(`<option value="">Gagal memuat</option>`));
    }

    $('#provinsiID').change(function() {
        const id = $(this).val();
        $('#kabupatenID').html('<option value="">-- Pilih Provinsi terlebih dahulu --</option>');
        $('#kecamatanID').html('<option value="">-- Pilih Kabupaten dulu --</option>');
        $('#desaID').html('<option value="">-- Pilih Kecamatan dulu --</option>');
        if (id) loadDropdown('{{ route("indoregion.kabupaten") }}', {provinsiID: id}, '#kabupatenID', '-- Pilih Kabupaten --', '{{ old("kabupatenID") }}');
    });
    $('#kabupatenID').change(function() {
        const id = $(this).val();
        $('#kecamatanID').html('<option value="">-- Pilih Kabupaten dulu --</option>');
        $('#desaID').html('<option value="">-- Pilih Kecamatan dulu --</option>');
        if (id) loadDropdown('{{ route("indoregion.kecamatan") }}', {kabupatenID: id}, '#kecamatanID', '-- Pilih Kecamatan (Opsional) --', '{{ old("kecamatanID") }}');
    });
    $('#kecamatanID').change(function() {
        const id = $(this).val();
        $('#desaID').html('<option value="">-- Pilih Kecamatan dulu --</option>');
        if (id) loadDropdown('{{ route("indoregion.desa") }}', {kecamatanID: id}, '#desaID', '-- Pilih Desa (Opsional) --', '{{ old("desaID") }}');
    });

    @if(old('provinsiID'))
        $('#provinsiID').val('{{ old("provinsiID") }}').trigger('change');
        @if(old('kabupatenID'))
            setTimeout(() => { $('#kabupatenID').val('{{ old("kabupatenID") }}').trigger('change');
                @if(old('kecamatanID'))
                    setTimeout(() => { $('#kecamatanID').val('{{ old("kecamatanID") }}').trigger('change');
                        @if(old('desaID')) setTimeout(() => $('#desaID').val('{{ old("desaID") }}'), 600); @endif
                    }, 600);
                @endif
            }, 600);
        @endif
    @endif

    // Kalau ada error di step 2, langsung ke step 2
    @if($errors->has('nama_admin') || $errors->has('email_admin') || $errors->has('password'))
        setStep(2);
    @endif
});
</script>
</body>
</html>
