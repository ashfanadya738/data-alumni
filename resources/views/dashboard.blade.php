@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<style>
    /* ══ DASHBOARD MOCHA - TEMA WARNA COKLAT SENADA ══ */
    :root {
        --c0:#F5EFE6;     /* soft cream */
        --c1:#E8DCCC;     /* nude cream */
        --c2:#C9A87C;     /* caramel */
        --c3:#B2805A;     /* mocha utama */
        --c4:#8B5E3C;     /* coklat tua */
        --c5:#4A2A1A;     /* darkest brown */
        --muted:#9B7B60;  /* muted mocha */
        --white:#FFFFFF;
        --accent:#D4A373;  /* aksen hangat */
        --success:#6A994E;
        --warning:#E9C46A;
        --gold:#C9A87C;    /* emas mocha untuk aksen */
    }

    * {
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    .dash { display:flex; flex-direction:column; gap:28px; }

    /* HEADER DENGAN GRADIEN COKLAT */
    .dash-header {
        background: linear-gradient(135deg, var(--c5) 0%, var(--c4) 100%);
        border-radius:24px; padding:28px 32px;
        display:flex; align-items:center; justify-content:space-between;
        gap:20px; flex-wrap:wrap;
        box-shadow: 0 12px 32px rgba(74,48,32,.15);
        position:relative; overflow:hidden;
    }
    .dash-header::before {
        content:''; position:absolute;
        width:350px; height:350px; border-radius:50%;
        background:rgba(255,215,180,.05);
        top:-120px; right:-80px; pointer-events:none;
    }
    .dash-header::after {
        content:''; position:absolute;
        width:200px; height:200px; border-radius:50%;
        background:rgba(255,215,180,.04);
        bottom:-70px; left:140px; pointer-events:none;
    }
    .dash-header-text { position:relative; z-index:1; }
    .dash-header-greeting {
        font-size:.7rem; color:rgba(255,255,255,.6);
        text-transform:uppercase; letter-spacing:.1em; margin-bottom:6px;
        font-weight:500;
    }
    .dash-header-title {
        font-family:'Cormorant Garamond', serif;
        font-size:2rem; font-weight:600; color:#fff; line-height:1.2;
        margin-bottom:6px;
    }
    .dash-header-title em { font-style:italic; color:var(--c2); font-weight:500; }
    .dash-header-date { font-size:.75rem; color:rgba(255,255,255,.5); letter-spacing:.3px; }
    .dash-header-btn {
        position:relative; z-index:1;
        display:inline-flex; align-items:center; gap:8px;
        padding:10px 24px; border-radius:40px;
        background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.2);
        color:#fff; text-decoration:none; font-size:.8rem; font-weight:500;
        transition:all .25s; backdrop-filter:blur(6px);
    }
    .dash-header-btn:hover { background:rgba(255,255,255,.2); color:#fff; transform:translateY(-2px); gap:12px; }

    /* BANNER PREMIUM - TEMA COKLAT SENADA */
    .premium-wrapper {
        background: linear-gradient(135deg, #5C3A2A 0%, #3D2317 100%);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
        border: 1px solid rgba(201,168,124,0.4);
    }
    .premium-header {
        padding: 16px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        transition: background 0.2s;
        background: rgba(0,0,0,0.2);
    }
    .premium-header:hover {
        background: rgba(201,168,124,0.1);
    }
    .premium-title {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 1rem;
        font-weight: 700;
        color: var(--c2);
    }
    .premium-title i {
        font-size: 1.4rem;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        color: var(--c2);
    }
    .premium-desc-small {
        font-size: 0.7rem;
        color: rgba(255,255,255,0.65);
        margin-left: 44px;
        letter-spacing: 0.3px;
    }
    .premium-toggle {
        background: rgba(201,168,124,0.2);
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--c2);
        transition: all 0.2s;
    }
    .premium-toggle:hover {
        background: rgba(201,168,124,0.4);
        transform: scale(1.05);
    }
    .premium-body {
        padding: 0 24px 24px 24px;
        transition: all 0.3s ease;
    }
    .premium-body.collapsed {
        display: none;
    }
    .premium-paket-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin: 18px 0 20px;
    }
    @media(max-width: 700px) {
        .premium-paket-grid { grid-template-columns: repeat(2, 1fr); }
    }
    .premium-paket-item {
        background: rgba(255,255,255,0.06);
        border-radius: 16px;
        padding: 12px 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.25s;
        border: 1px solid rgba(201,168,124,0.3);
        backdrop-filter: blur(2px);
    }
    .premium-paket-item:hover {
        background: rgba(201,168,124,0.15);
        transform: translateY(-3px);
        border-color: var(--c2);
    }
    .premium-paket-item.selected {
        background: rgba(201,168,124,0.25);
        border-color: var(--c2);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .premium-paket-nama {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        color: rgba(255,255,255,0.7);
        margin-bottom: 6px;
        letter-spacing: 0.5px;
    }
    .premium-paket-harga {
        font-size: 1rem;
        font-weight: 800;
        color: var(--c2);
    }
    .premium-paket-period {
        font-size: 0.55rem;
        color: rgba(255,255,255,0.5);
    }
    .premium-paket-hemat {
        font-size: 0.55rem;
        font-weight: 600;
        color: #D4A373;
        margin-top: 6px;
        background: rgba(0,0,0,0.3);
        display: inline-block;
        padding: 2px 8px;
        border-radius: 20px;
    }
    .premium-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 12px;
        border-radius: 50px;
        background: linear-gradient(95deg, var(--c3), var(--c4));
        color: white;
        border: none;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 700;
        transition: all 0.2s;
        letter-spacing: 0.3px;
    }
    .premium-btn:hover {
        background: linear-gradient(95deg, var(--c2), var(--c3));
        transform: translateY(-2px);
        gap: 14px;
        box-shadow: 0 6px 14px rgba(0,0,0,0.2);
    }
    .premium-badge {
        background: rgba(201,168,124,0.25);
        padding: 4px 10px;
        border-radius: 30px;
        font-size: 0.65rem;
        margin-left: 12px;
        font-weight: normal;
        color: var(--c2);
    }

    /* STATS CARD */
    .stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
    @media(max-width:900px){ .stats-row{ grid-template-columns:repeat(2,1fr); } }
    @media(max-width:600px){ .stats-row{ grid-template-columns:1fr; } }

    .stat-card {
        background:var(--white); border-radius:20px; padding:22px;
        border:1px solid rgba(201,168,124,.25);
        box-shadow:0 4px 16px rgba(74,48,32,.05);
        transition:transform .25s, box-shadow .25s;
        border-left:4px solid;
        position:relative; overflow:hidden;
    }
    .stat-card:hover { transform:translateY(-5px); box-shadow:0 12px 28px rgba(74,48,32,.1); }
    .stat-card.s1 { border-left-color:var(--c3); }
    .stat-card.s2 { border-left-color:var(--success); }
    .stat-card.s3 { border-left-color:#7C9F7A; }

    .stat-top { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:12px; }
    .stat-lbl { font-size:.7rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.08em; }
    .stat-ico {
        width:42px; height:42px; border-radius:14px;
        display:flex; align-items:center; justify-content:center; font-size:1rem;
    }
    .s1 .stat-ico { background:rgba(178,128,90,.12); color:var(--c3); }
    .s2 .stat-ico { background:rgba(106,153,78,.12); color:var(--success); }
    .s3 .stat-ico { background:rgba(124,159,122,.12); color:#5C7C5A; }
    .stat-val {
        font-family:'Cormorant Garamond',serif;
        font-size:2.3rem; font-weight:700; color:var(--c5); line-height:1;
        margin-bottom:6px;
    }
    .stat-sub { font-size:.75rem; color:var(--muted); }
    .stat-link {
        display:inline-flex; align-items:center; gap:6px;
        font-size:.75rem; font-weight:600; color:var(--c3);
        text-decoration:none; margin-top:12px;
        transition:gap .2s;
    }
    .stat-link:hover { gap:10px; color:var(--c4); }

    /* ACTIVITY */
    .activity-row { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
    @media(max-width:768px){ .activity-row{ grid-template-columns:1fr; } }

    .act-card {
        background:var(--white); border-radius:20px; padding:20px;
        border:1px solid rgba(201,168,124,.2);
        display:flex; align-items:center; gap:18px;
        box-shadow:0 4px 16px rgba(74,48,32,.04);
        transition:transform .25s;
    }
    .act-card:hover { transform:translateY(-3px); background: #FEFCF8; }
    .act-ico {
        width:52px; height:52px; border-radius:16px; flex-shrink:0;
        display:flex; align-items:center; justify-content:center;
        font-size:1.2rem; color:#fff;
    }
    .act-ico.i1 { background:linear-gradient(145deg, var(--c3), var(--c4)); }
    .act-ico.i2 { background:linear-gradient(145deg, #6C9EBF, #4A7C9C); }
    .act-ico.i3 { background:linear-gradient(145deg, #9BB87A, #7C9F5A); }
    .act-lbl { font-size:.7rem; color:var(--muted); font-weight:500; margin-bottom:4px; }
    .act-val  { font-family:'Cormorant Garamond',serif; font-size:2rem; font-weight:700; color:var(--c5); line-height:1; }
    .act-sub  { font-size:.68rem; color:var(--muted); margin-top:2px; }

    /* MAIN GRID */
    .main-grid { display:grid; grid-template-columns:1fr 340px; gap:28px; }
    @media(max-width:1100px){ .main-grid{ grid-template-columns:1fr; } }

    /* CARD GLOBAL */
    .card {
        background:var(--white); border-radius:20px;
        border:1px solid rgba(201,168,124,.2);
        box-shadow:0 4px 16px rgba(74,48,32,.04);
        overflow:hidden;
    }
    .card-head {
        padding:18px 24px; border-bottom:1px solid rgba(201,168,124,.2);
        display:flex; align-items:center; justify-content:space-between;
        background:var(--c0);
    }
    .card-head-title {
        font-family:'Cormorant Garamond',serif;
        font-size:1.1rem; font-weight:600; color:var(--c5);
        display:flex; align-items:center; gap:10px;
    }
    .card-head-title i { color:var(--c3); font-size:1rem; }
    .card-body { padding:24px; }

    /* CHART */
    .chart-wrap { height:280px; position:relative; }

    /* LISENSI CARD - MOCHA VIBE */
    .lisensi-card {
        border-radius:16px; padding:20px;
        position:relative; overflow:hidden;
        margin-bottom:16px;
    }
    .lisensi-card.aktif {
        background: linear-gradient(135deg, #E8F0E5, #D4E2CB);
        border:1px solid #A7C393;
    }
    .lisensi-card.expired {
        background: linear-gradient(135deg, #F6E6E6, #F0D8D8);
        border:1px solid #E2B6B6;
    }
    .lisensi-card.trial {
        background: linear-gradient(135deg, var(--c1), #F3EDE3);
        border:1px solid var(--c2);
    }
    .lisensi-label { font-size:.65rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; margin-bottom:6px; opacity:.7; }
    .lisensi-kode { font-family:ui-monospace,monospace; font-size:1rem; font-weight:700; color:var(--c5); margin-bottom:12px; }
    .lisensi-info { display:flex; gap:18px; flex-wrap:wrap; margin-top:8px; }
    .lisensi-info-item { font-size:.7rem; }
    .lisensi-info-label { color:var(--muted); display:block; margin-bottom:2px; }
    .lisensi-info-val { font-weight:600; color:var(--c5); }
    .lisensi-badge {
        display:inline-flex; align-items:center; gap:6px;
        padding:4px 14px; border-radius:50px; font-size:.7rem; font-weight:700;
        margin-bottom:12px;
    }
    .lisensi-badge.aktif { background:#2C5F2D; color:#fff; }
    .lisensi-badge.expired { background:#9B2C2C; color:#fff; }
    .lisensi-badge.trial { background:var(--c4); color:#fff; }
    .sisa-hari {
        font-family:'Cormorant Garamond',serif;
        font-size:2.2rem; font-weight:700; color:var(--c5); line-height:1;
    }

    /* ALUMNI TABLE */
    .alumni-table { width:100%; border-collapse:collapse; }
    .alumni-table thead tr th {
        padding:.7rem 1rem; text-align:left;
        font-size:.7rem; font-weight:600; color:var(--muted);
        text-transform:uppercase; letter-spacing:.05em;
        background:var(--c0); border-bottom:1px solid rgba(201,168,124,.2);
    }
    .alumni-table tbody tr td {
        padding:.9rem 1rem; font-size:.8rem; color:var(--c5);
        border-bottom:1px solid rgba(201,168,124,.1);
    }
    .alumni-table tbody tr:last-child td { border-bottom:none; }
    .alumni-table tbody tr:hover td { background:var(--c0); }

    .badge-sm {
        display:inline-flex; align-items:center;
        padding:3px 10px; border-radius:50px; font-size:.65rem; font-weight:600;
    }
    .badge-lk { background:rgba(108,158,191,.12); color:#3A6C8C; }
    .badge-pr { background:rgba(191,108,148,.12); color:#A04878; }
    .badge-angk { background:var(--c1); color:var(--c4); }

    .empty-state { text-align:center; padding:36px 20px; }
    .empty-state i { font-size:2rem; color:var(--c2); display:block; margin-bottom:12px; opacity:.6; }
    .empty-state p { font-size:.8rem; color:var(--muted); margin:0; }

    /* TOMBOL */
    .btn-mocha {
        background: var(--c3);
        color: white;
        border: none;
        transition: all 0.2s;
    }
    .btn-mocha:hover {
        background: var(--c4);
        transform: translateY(-2px);
    }

    /* JENJANG LEGEND */
    .jenjang-legend-item {
        display:flex; align-items:center; gap:10px;
        padding:8px 10px; border-radius:10px;
        transition: background .2s;
        cursor: default;
    }
    .jenjang-legend-item:hover { background: var(--c0); }
    .jenjang-legend-dot {
        width:12px; height:12px; border-radius:4px; flex-shrink:0;
    }
    .jenjang-legend-name {
        flex:1; font-size:.78rem; color:var(--c5); font-weight:500;
    }
    .jenjang-legend-count {
        font-size:.75rem; color:var(--muted); font-weight:600; min-width:28px; text-align:right;
    }
    .jenjang-legend-pct {
        font-size:.7rem; color:var(--c3); font-weight:700;
        min-width:42px; text-align:right;
    }
</style>

<div class="dash">

    {{-- HEADER MOCHA --}}
    <div class="dash-header">
        <div class="dash-header-text">
            @php
                $jenis = auth()->user()->jenis_pengguna ?? '';
                $roleLabel = match($jenis) {
                    'admin_smp'          => 'Admin SMP',
                    'guru_smp'           => 'Guru SMP',
                    'admin_sekolah_luar' => 'Admin Sekolah',
                    default              => 'Admin',
                };
            @endphp
            <div class="dash-header-greeting">{{ $roleLabel }} · SiAlum Mocha</div>
            <h1 class="dash-header-title">
                Selamat Datang, <em>{{ auth()->user()->nama_pengguna ?? 'Admin' }}</em>
            </h1>
            <div class="dash-header-date">{{ now()->translatedFormat('l, d F Y') }}</div>
        </div>
        <a href="{{ route('alumni.index') }}" class="dash-header-btn">
            <i class="fas fa-user-graduate"></i> Lihat Alumni
        </a>
    </div>

    {{-- ⭐ BANNER PREMIUM LANGGANAN - TEMA COKLAT SENADA (COLLAPSIBLE) --}}
    @php
        $showPremiumBanner = true;
        if(isset($aiLangganan) && $aiLangganan && ($aiLangganan->status === 'aktif' || $aiLangganan->status === 'trial')) {
            $showPremiumBanner = false;
        }
    @endphp

    @if($showPremiumBanner)
    <div class="premium-wrapper">
        <div class="premium-header" onclick="togglePremiumBanner()">
            <div style="display:flex; flex-direction:column; gap:5px;">
                <div class="premium-title">
                    <i class="fas fa-crown"></i> 👑 PREMIUM • FITUR AI UNTUK SEKOLAH ANDA
                    <span class="premium-badge">LANGGANAN SEKARANG</span>
                </div>
                <div class="premium-desc-small">
                    Analisis cerdas, rekomendasi karir alumni, & laporan otomatis. Klik untuk lihat paket ↓
                </div>
            </div>
            <div class="premium-toggle" id="premiumToggleIcon">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
        <div class="premium-body" id="premiumBody">
            <div class="premium-paket-grid">
                @php
                    $paketBanner = [
                        ['id'=>'bulanan',    'nama'=>'Bulanan',   'harga'=>'Rp50rb', 'period'=>'/30 hari', 'hemat'=>''],
                        ['id'=>'tiga_bulan', 'nama'=>'3 Bulan',   'harga'=>'Rp135rb', 'period'=>'/90 hari', 'hemat'=>'Hemat 10%'],
                        ['id'=>'enam_bulan', 'nama'=>'6 Bulan',   'harga'=>'Rp240rb', 'period'=>'/180 hari', 'hemat'=>'Hemat 20%'],
                        ['id'=>'tahunan',    'nama'=>'Tahunan',   'harga'=>'Rp450rb', 'period'=>'/365 hari', 'hemat'=>'Hemat 25%'],
                    ];
                @endphp
                @foreach($paketBanner as $p)
                <div class="premium-paket-item {{ $p['id'] === 'tiga_bulan' ? 'selected' : '' }}"
                     data-paket-id="{{ $p['id'] }}"
                     onclick="event.stopPropagation(); pilihPaketPremium('{{ $p['id'] }}')">
                    <div class="premium-paket-nama">{{ $p['nama'] }}</div>
                    <div class="premium-paket-harga">{{ $p['harga'] }}</div>
                    <div class="premium-paket-period">{{ $p['period'] }}</div>
                    @if($p['hemat'])
                    <div class="premium-paket-hemat">{{ $p['hemat'] }}</div>
                    @endif
                </div>
                @endforeach
            </div>
            <input type="hidden" id="bannerSelectedPaket" value="tiga_bulan">
            <button class="premium-btn" onclick="event.stopPropagation(); bayarDariPremium()">
                <i class="fas fa-gem"></i> AKTIVASI PREMIUM SEKARANG
            </button>
        </div>
    </div>
    @endif

    {{-- STATS UTAMA --}}
    <div class="stats-row">
        <div class="stat-card s1">
            <div class="stat-top">
                <span class="stat-lbl">Total Alumni</span>
                <div class="stat-ico"><i class="fas fa-user-graduate"></i></div>
            </div>
            <div class="stat-val">{{ number_format($totalAlumni ?? 0) }}</div>
            <div class="stat-sub">Tersimpan dalam sistem</div>
            <a href="{{ route('alumni.index') }}" class="stat-link">
                Kelola <i class="fas fa-arrow-right" style="font-size:.65rem;"></i>
            </a>
        </div>

        <div class="stat-card s2">
            <div class="stat-top">
                <span class="stat-lbl">Laki - laki</span>
                <div class="stat-ico"><i class="fas fa-users"></i></div>
            </div>
            <div class="stat-val">{{ $totalLakiLaki ?? 0 }}</div>
            <div class="stat-sub">Total Keseluruhan</div>
            <a href="{{ route('alumni.index') }}" class="stat-link">
                Kelola <i class="fas fa-arrow-right" style="font-size:.65rem;"></i>
            </a>
        </div>

        <div class="stat-card s3">
            <div class="stat-top">
                <span class="stat-lbl">Perempuan</span>
                <div class="stat-ico"><i class="fas fa-layer-group"></i></div>
            </div>
            <div class="stat-val">{{ $totalPerempuan ?? 0 }}</div>
            <div class="stat-sub">Total Keseluruhan</div>
            <a href="{{ route('alumni.index') }}" class="stat-link">
                Filter <i class="fas fa-arrow-right" style="font-size:.65rem;"></i>
            </a>
        </div>
    </div>

    {{-- ══ GRAFIK DONUT JENJANG LANJUT ══ --}}
    <div class="card">
        <div class="card-head">
            <span class="card-head-title">
                <i class="fas fa-graduation-cap"></i> Distribusi Kelanjutan Studi Alumni
            </span>
            <span style="font-size:.7rem; color:var(--muted);" id="jenjangTotalLabel"></span>
        </div>
        <div class="card-body">
            @if(isset($jenjangLanjut) && $jenjangLanjut->count() > 0)
            <div style="display:grid; grid-template-columns:280px 1fr; gap:32px; align-items:center;">

                {{-- DONUT CHART --}}
                <div style="position:relative; height:260px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <canvas id="jenjangChart"></canvas>
                    <div style="position:absolute; text-align:center; pointer-events:none;">
                        <div style="font-family:'Cormorant Garamond',serif; font-size:2.2rem; font-weight:700; color:var(--c5); line-height:1;" id="donutCenterVal">
                            {{ $jenjangLanjut->sum('total') }}
                        </div>
                        <div style="font-size:.65rem; color:var(--muted); text-transform:uppercase; letter-spacing:.08em;">Alumni</div>
                    </div>
                </div>

                {{-- LEGEND --}}
                <div style="display:flex; flex-direction:column; gap:4px;" id="jenjangLegend"></div>

            </div>

            {{-- RESPONSIVE: mobile stack --}}
            <style>
                @media(max-width:640px) {
                    #jenjangChartWrap { grid-template-columns: 1fr !important; }
                }
            </style>

            @else
            <div class="empty-state">
                <i class="fas fa-chart-pie"></i>
                <p>Belum ada data kelanjutan studi alumni tersimpan</p>
            </div>
            @endif
        </div>
    </div>

    {{-- MAIN GRID --}}
    <div class="main-grid">

        {{-- KIRI: CHART + TABEL ALUMNI --}}
        <div style="display:flex;flex-direction:column;gap:24px;">

            {{-- GRAFIK PER BULAN --}}
            <div class="card">
                <div class="card-head">
                    <span class="card-head-title"><i class="fas fa-chart-line"></i> Tren Alumni per Bulan ({{ date('Y') }})</span>
                </div>
                <div class="card-body">
                    <div class="chart-wrap">
                        <canvas id="alumniChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- TABEL ALUMNI TERBARU --}}
            <div class="card">
                <div class="card-head">
                    <span class="card-head-title"><i class="fas fa-user-graduate"></i> Alumni Terbaru</span>
                    <span style="font-size:.7rem;color:var(--muted);">{{ count($alumniTerbaru ?? []) }} entri</span>
                </div>
                <div style="overflow-x:auto;">
                    <table class="alumni-table">
                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>NISN</th>
                                <th>Angkatan</th>
                                <th>JK</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($alumniTerbaru ?? [] as $alumni)
                            <tr>
                                <td style="font-weight:500;">{{ $alumni->nama_lengkap }}</td>
                                <td style="font-family:monospace; font-size:.75rem;">{{ $alumni->nisn }}</td>
                                <td><span class="badge-sm badge-angk">{{ $alumni->angkatan }}</span></td>
                                <td>
                                    @if(strtolower($alumni->jenis_kelamin ?? '') === 'l')
                                        <span class="badge-sm badge-lk"><i class="fas fa-mars"></i> L</span>
                                    @else
                                        <span class="badge-sm badge-pr"><i class="fas fa-venus"></i> P</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fas fa-user-graduate"></i>
                                        <p>Belum ada data alumni tersimpan</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div style="padding:12px 24px;background:var(--c0);border-top:1px solid rgba(201,168,124,.15);">
                    <a href="{{ route('alumni.index') }}" class="stat-link">
                        Lihat Semua Alumni <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- KANAN: LISENSI + INFO SEKOLAH --}}
        <div style="display:flex;flex-direction:column;gap:24px;">

            {{-- STATUS LISENSI --}}
            <div class="card">
                <div class="card-head">
                    <span class="card-head-title"><i class="fas fa-key"></i> Status Lisensi & Premium</span>
                </div>
                <div class="card-body">
                    @if(isset($lisensi) && $lisensi)
                        @php
                            $isAktif  = $lisensi->isAktif();
                            $sisaHari = $lisensi->sisaHari();
                            $tipe     = $lisensi->tipe_lisensi;
                        @endphp

                        <div class="lisensi-card {{ $isAktif ? ($tipe === 'trial' ? 'trial' : 'aktif') : 'expired' }}">
                            <div class="lisensi-label">Lisensi {{ ucfirst($tipe) }}</div>
                            <span class="lisensi-badge {{ $isAktif ? ($tipe === 'trial' ? 'trial' : 'aktif') : 'expired' }}">
                                <i class="fas {{ $isAktif ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                {{ $isAktif ? 'Aktif' : 'Kadaluarsa' }}
                            </span>
                            <div class="lisensi-kode">{{ $lisensi->kode_lisensi }}</div>
                            <div class="lisensi-info">
                                <div class="lisensi-info-item">
                                    <span class="lisensi-info-label">Mulai</span>
                                    <span class="lisensi-info-val">{{ $lisensi->tanggal_mulai->format('d/m/Y') }}</span>
                                </div>
                                <div class="lisensi-info-item">
                                    <span class="lisensi-info-label">Berakhir</span>
                                    <span class="lisensi-info-val">{{ $lisensi->tanggal_expired->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>

                        @if($isAktif)
                        <div style="text-align:center;padding:8px 0 0;">
                            <div style="font-size:.7rem;color:var(--muted);">Sisa masa aktif</div>
                            <div class="sisa-hari">{{ $sisaHari }}</div>
                            <div style="font-size:.7rem;color:var(--muted);">hari lagi</div>
                            <div style="height:6px;background:rgba(201,168,124,.25);border-radius:6px;margin-top:14px;overflow:hidden;">
                                @php
                                    $totalHari = $lisensi->tanggal_mulai->diffInDays($lisensi->tanggal_expired);
                                    $persen    = $totalHari > 0 ? min(100, ($sisaHari / $totalHari) * 100) : 0;
                                    $barColor  = $persen > 50 ? '#6A994E' : ($persen > 20 ? 'var(--c3)' : '#DC2626');
                                @endphp
                                <div style="height:100%;width:{{ $persen }}%;background:{{ $barColor }};border-radius:6px;"></div>
                            </div>
                        </div>
                        @else
                        <a href="{{ route('lisensi.aktivasi') }}" class="btn-mocha" style="display:flex;align-items:center;justify-content:center;gap:8px;padding:11px;border-radius:40px;background:var(--c4);color:#fff;text-decoration:none;font-size:.8rem;font-weight:600;margin-top:8px;">
                            <i class="fas fa-key"></i> Aktivasi Lisensi
                        </a>
                        @endif

                    @else
                        <div class="empty-state" style="padding:24px;">
                            <i class="fas fa-key"></i>
                            <p>Belum ada lisensi aktif</p>
                        </div>
                        <a href="{{ route('lisensi.aktivasi') }}" class="btn-mocha" style="display:flex;align-items:center;justify-content:center;gap:8px;padding:11px;border-radius:40px;background:var(--c4);color:#fff;text-decoration:none;">
                            <i class="fas fa-key"></i> Aktivasi Lisensi
                        </a>
                    @endif
                </div>
            </div>

            {{-- INFO SEKOLAH --}}
            <div class="card">
                <div class="card-head">
                    <span class="card-head-title"><i class="fas fa-school"></i> Profil Sekolah</span>
                </div>
                <div class="card-body">
                    @if(isset($sekolah) && $sekolah)
                        <div style="display:flex;flex-direction:column;gap:14px;">
                            <div>
                                <div style="font-size:.65rem;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px;">Nama Sekolah</div>
                                <div style="font-weight:700;color:var(--c5);font-size:.95rem;">{{ $sekolah->nama_sekolah }}</div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                                <div>
                                    <div style="font-size:.65rem;color:var(--muted);text-transform:uppercase;">NPSN</div>
                                    <div style="font-family:monospace;font-size:.8rem;font-weight:600;">{{ $sekolah->npsn_sekolah ?? '-' }}</div>
                                </div>
                                <div>
                                    <div style="font-size:.65rem;color:var(--muted);text-transform:uppercase;">Jenjang</div>
                                    <div style="font-size:.8rem;font-weight:600;">{{ $sekolah->jenjang_sekolah ?? '-' }}</div>
                                </div>
                                <div>
                                    <div style="font-size:.65rem;color:var(--muted);text-transform:uppercase;">Status</div>
                                    <span style="display:inline-flex;padding:2px 10px;border-radius:40px;font-size:.65rem;font-weight:600;background:{{ ($sekolah->status_sekolah ?? '') === 'NEGERI' ? '#EAF7E6' : '#FEF5D5' }};color:{{ ($sekolah->status_sekolah ?? '') === 'NEGERI' ? '#2B6E2F' : '#B25F00' }};">
                                        {{ $sekolah->status_sekolah ?? '-' }}
                                    </span>
                                </div>
                                <div>
                                    <div style="font-size:.65rem;color:var(--muted);text-transform:uppercase;">Kepala Sekolah</div>
                                    <div style="font-size:.75rem;font-weight:500;">{{ $sekolah->kepala_sekolah ?? '-' }}</div>
                                </div>
                            </div>
                            @if($sekolah->alamat_sekolah ?? false)
                            <div>
                                <div style="font-size:.65rem;color:var(--muted);text-transform:uppercase;">Alamat</div>
                                <div style="font-size:.74rem;color:var(--c5);line-height:1.5;">{{ Str::limit($sekolah->alamat_sekolah, 90) }}</div>
                            </div>
                            @endif
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-school"></i>
                            <p>Data sekolah belum dilengkapi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// ========== GRAFIK PER BULAN ==========
const ctx = document.getElementById('alumniChart');
if (ctx) {
    const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const dataBulan = @json($alumniPerBulan ?? array_fill(0, 12, 0));

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Jumlah Alumni Masuk',
                data: dataBulan,
                backgroundColor: 'rgba(178,128,90,0.35)',
                borderColor: '#B2805A',
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: 'rgba(139,94,60,0.5)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { font: { size: 11 } } },
                tooltip: { callbacks: { label: (ctx) => `${ctx.raw} alumni` } }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(201,168,124,.15)' }, ticks: { color: '#8B6B4F', stepSize: 1 } },
                x: { grid: { display: false }, ticks: { color: '#8B6B4F' } }
            }
        }
    });
}

// ========== GRAFIK DONUT JENJANG LANJUT ==========
const jenjangCtx = document.getElementById('jenjangChart');
if (jenjangCtx) {
    const jenjangData = @json($jenjangLanjut ?? collect());

    const labels = jenjangData.map(d => d.jenjang_selanjutnya);
    const values = jenjangData.map(d => d.total);
    const total  = values.reduce((a, b) => a + b, 0);

    // Palet warna mocha-senada + variatif
    const palette = [
        '#B2805A', // mocha utama
        '#6A994E', // hijau
        '#4A7C9C', // biru
        '#D4A373', // aksen hangat
        '#8B5E3C', // coklat tua
        '#A04878', // ungu rose
        '#7C9F5A', // hijau muda
        '#C9A87C', // caramel
        '#5C7C5A', // hijau tua
        '#9B7B60', // muted mocha
    ];

    // Update label total di header
    const totalLabel = document.getElementById('jenjangTotalLabel');
    if (totalLabel) totalLabel.textContent = total + ' data tercatat';

    new Chart(jenjangCtx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: palette.slice(0, labels.length),
                borderWidth: 3,
                borderColor: '#FFFFFF',
                hoverOffset: 12,
                hoverBorderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(74,42,26,.92)',
                    titleColor: '#C9A87C',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: (ctx) => {
                            const pct = ((ctx.raw / total) * 100).toFixed(1);
                            return `  ${ctx.raw} alumni  (${pct}%)`;
                        }
                    }
                }
            },
            animation: {
                animateScale: true,
                animateRotate: true,
                duration: 800,
                easing: 'easeInOutQuart'
            }
        }
    });

    // Render legend manual
    const legendEl = document.getElementById('jenjangLegend');
    if (legendEl) {
        jenjangData.forEach((d, i) => {
            const pct = total > 0 ? ((d.total / total) * 100).toFixed(1) : '0.0';
            const color = palette[i] ?? '#ccc';
            const item = document.createElement('div');
            item.className = 'jenjang-legend-item';
            item.innerHTML = `
                <div class="jenjang-legend-dot" style="background:${color};"></div>
                <div class="jenjang-legend-name">${d.jenjang_selanjutnya}</div>
                <div class="jenjang-legend-count">${d.total}</div>
                <div class="jenjang-legend-pct">${pct}%</div>
            `;
            legendEl.appendChild(item);
        });
    }
}

// ========== COLLAPSIBLE BANNER PREMIUM ==========
let bannerCollapsed = localStorage.getItem('premiumBannerCollapsed') === 'true';

function togglePremiumBanner() {
    bannerCollapsed = !bannerCollapsed;
    const body = document.getElementById('premiumBody');
    const icon = document.getElementById('premiumToggleIcon');

    if (bannerCollapsed) {
        body.classList.add('collapsed');
        icon.innerHTML = '<i class="fas fa-chevron-up"></i>';
    } else {
        body.classList.remove('collapsed');
        icon.innerHTML = '<i class="fas fa-chevron-down"></i>';
    }
    localStorage.setItem('premiumBannerCollapsed', bannerCollapsed);
}

document.addEventListener('DOMContentLoaded', function() {
    const body = document.getElementById('premiumBody');
    const icon = document.getElementById('premiumToggleIcon');
    if (body && icon) {
        if (bannerCollapsed) {
            body.classList.add('collapsed');
            icon.innerHTML = '<i class="fas fa-chevron-up"></i>';
        } else {
            body.classList.remove('collapsed');
            icon.innerHTML = '<i class="fas fa-chevron-down"></i>';
        }
    }
});

// ========== PILIH PAKET DI BANNER ==========
function pilihPaketPremium(paketId) {
    document.querySelectorAll('.premium-paket-item').forEach(el => {
        el.classList.toggle('selected', el.dataset.paketId === paketId);
    });
    document.getElementById('bannerSelectedPaket').value = paketId;
}

// ========== PROSES BAYAR DARI BANNER ==========
function bayarDariPremium() {
    const paket = document.getElementById('bannerSelectedPaket').value;
    if (!paket) {
        alert('Pilih paket langganan premium terlebih dahulu!');
        return;
    }

    const btn = document.querySelector('.premium-btn');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyiapkan pembayaran...';

    fetch('{{ route('ai_langganan.snap_token') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ paket: paket }),
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw data;
        return data;
    })
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        if (data.token) {
            snap.pay(data.token, {
                onSuccess: function(result) { window.location.href = '{{ route('ai_langganan.finish') }}?order_id=' + result.order_id; },
                onPending: function(result) { alert('Menunggu pembayaran, silakan selesaikan transaksi.'); location.reload(); },
                onError:   function(result) { alert('Pembayaran gagal! Coba lagi.'); location.reload(); }
            });
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        let msg = err.error || err.message || "Gagal memproses langganan.";
        if (err.errors && err.errors.paket) msg = "Paket tidak valid!";
        alert(msg);
    });
}
</script>
@endsection