<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rekap Data Alumni – {{ $namaSekolah }}</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&family=DM+Mono:wght@400&display=swap');

* { margin: 0; padding: 0; box-sizing: border-box; }

:root {
    --ink:          #1a1410;
    --ink-mid:      #5c4a38;
    --ink-soft:     #a08878;
    --cream:        #faf8f4;
    --cream-dark:   #f0ece4;
    --border:       #d8cfc0;
    --accent:       #2b4a3a;
    --accent-light: #e8f0ec;
    --accent-mid:   #5a8a70;
    --blue-soft:    #e8eff8;
    --blue-text:    #1e4080;
    --pink-soft:    #f8eaf0;
    --pink-text:    #8a2060;
}

html, body {
    font-family: 'DM Sans', sans-serif;
    font-size: 10px;
    color: var(--ink);
    background: #ffffff;
    min-height: 100vh;
}

/* ─── TOOLBAR (hanya layar) ─── */
.toolbar {
    padding: 12px 24px;
    background: white;
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 100;
    white-space: nowrap;
}

.toolbar-brand {
    font-family: 'Playfair Display', serif;
    font-size: 15px;
    color: var(--accent);
    font-weight: 600;
    margin-right: 8px;
    display: inline-block;
    vertical-align: middle;
}

.btn {
    padding: 7px 18px;
    border-radius: 6px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    border: 1px solid var(--border);
    background: white;
    color: var(--ink);
    text-decoration: none;
    display: inline-block;
    vertical-align: middle;
    margin-right: 6px;
}

.btn:hover { background: var(--cream); }

.btn-primary {
    background: var(--accent);
    color: white;
    border-color: var(--accent);
}
.btn-primary:hover { background: #1e3629; }

.toolbar-info {
    float: right;
    font-size: 11px;
    color: var(--ink-soft);
    line-height: 32px;
}

/* ─── WRAPPER KERTAS ─── */
.page-wrap {
    display: flex;
    justify-content: center;
    padding: 0;
}

/* ─── KERTAS ─── */
.paper {
    width: 100%;
    max-width: 794px;
    min-height: 1123px;
    background: #fdf9f4;
    padding: 48px 52px 52px;
    position: relative;
}

.paper::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--accent) 0%, var(--accent-mid) 60%, #8ab89a 100%);
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact;
}

/* ─── HEADER ─── */
.header-tbl {
    width: 100%;
    border-collapse: collapse;
    padding-bottom: 20px;
    border-bottom: 1.5px solid var(--border);
    margin-bottom: 20px;
}

.header-tbl td { vertical-align: top; }

.brand {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    font-weight: 600;
    color: var(--accent);
    letter-spacing: -0.5px;
    line-height: 1;
}

.brand-sub {
    font-size: 9px;
    font-weight: 400;
    color: var(--ink-soft);
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-top: 5px;
}

.doc-title {
    font-family: 'Playfair Display', serif;
    font-size: 16px;
    font-weight: 600;
    color: var(--ink);
    text-align: right;
}

.doc-meta {
    font-size: 10px;
    color: var(--ink-soft);
    line-height: 1.9;
    margin-top: 5px;
    text-align: right;
}

.doc-meta b { color: var(--ink-mid); font-weight: 600; }

/* ─── INFO STRIP ─── */
.info-strip {
    width: 100%;
    border-collapse: collapse;
    background: var(--accent-light);
    border: 1px solid #c8dcd2;
    border-radius: 6px;
    margin-bottom: 18px;
    font-size: 10px;
    color: var(--accent);
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact;
}

.info-strip td { padding: 8px 14px; }
.info-strip b { font-weight: 600; }

/* ─── SUMMARY CARDS ─── */
.summary-tbl {
    width: 100%;
    border-collapse: separate;
    border-spacing: 7px 0;
    margin-bottom: 22px;
    table-layout: fixed;
}

.sum-card {
    background: var(--cream);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 13px 10px;
    text-align: center;
    width: 20%;
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact;
}

.sum-card.accent {
    background: #2b4a3a !important;
    border-color: #2b4a3a !important;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}

.sum-num {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 600;
    color: var(--ink);
    line-height: 1;
    display: block;
}

.sum-card.accent .sum-num { color: #ffffff !important; }

.sum-lbl {
    font-size: 8.5px;
    color: var(--ink-soft);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-top: 5px;
    display: block;
}

.sum-card.accent .sum-lbl { color: rgba(255,255,255,0.7) !important; }

/* ─── SECTION TITLE ─── */
.section-title {
    font-size: 8.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    color: var(--ink-soft);
    margin-bottom: 8px;
    padding-bottom: 6px;
    border-bottom: 1px solid var(--border);
}

/* ─── TABLE ─── */
.tbl-wrap { margin-bottom: 28px; }

.tbl {
    width: 100%;
    border-collapse: collapse;
}

.tbl thead tr {
    background: var(--accent);
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact;
}

.tbl thead th {
    padding: 9px 10px;
    color: rgba(255,255,255,0.9);
    font-size: 8px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    text-align: left;
    white-space: nowrap;
}

.tbl thead th.c { text-align: center; }

.tbl tbody tr { border-bottom: 1px solid var(--cream-dark); }
.tbl tbody tr:nth-child(even) { background: var(--cream); }
.tbl tbody tr:last-child { border-bottom: 1.5px solid var(--border); }

.tbl tbody td {
    padding: 8px 10px;
    vertical-align: middle;
    color: var(--ink);
}

.tbl tbody td.c { text-align: center; }

.nisn {
    font-family: 'DM Mono', monospace;
    font-size: 8.5px;
    color: var(--ink-soft);
}

.nama {
    font-weight: 600;
    font-size: 10.5px;
    color: var(--ink);
}

.badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 8px;
    font-weight: 600;
    letter-spacing: 0.04em;
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact;
}

.badge-l        { background: var(--blue-soft); color: var(--blue-text); }
.badge-p        { background: var(--pink-soft); color: var(--pink-text); }
.badge-angkatan { background: var(--cream-dark); color: var(--ink-mid); border: 1px solid var(--border); }

.muted { color: var(--ink-soft); font-size: 9.5px; }

.empty-row td {
    text-align: center;
    padding: 28px;
    color: var(--ink-soft);
    font-size: 11px;
    font-style: italic;
}

/* ─── FOOTER ─── */
.footer-tbl {
    width: 100%;
    border-collapse: collapse;
    padding-top: 20px;
    border-top: 1px solid var(--border);
    margin-top: 4px;
}

.footer-tbl td { vertical-align: bottom; }

.foot-notes { font-size: 8.5px; color: var(--ink-soft); line-height: 2.1; }

.sign-box { text-align: center; width: 180px; }
.sign-label { font-size: 9px; color: var(--ink-mid); line-height: 1.7; margin-bottom: 54px; }
.sign-line {
    border-top: 1px solid var(--ink);
    padding-top: 5px;
    font-size: 9px;
    font-weight: 600;
    color: var(--ink-mid);
    letter-spacing: 0.04em;
}

/* ─── PRINT OVERRIDES ─── */
@media print {
    html, body { background: white; }
    .toolbar   { display: none !important; }
    .page-wrap { padding: 0; }
    .paper {
        width: 100%;
        box-shadow: none;
        padding: 30px 36px 40px;
        min-height: unset;
    }
}
</style>
</head>
<body>

{{-- ═══ TOOLBAR (tidak ikut cetak) ═══ --}}
<div class="toolbar">
    <span class="toolbar-brand">SiAlum</span>
    <button class="btn btn-primary" onclick="window.print()">
        &#128438; Cetak Dokumen
    </button>
    <a class="btn" href="{{ url()->previous() }}">&#8592; Kembali</a>
    <span class="toolbar-info">{{ $alumni->count() }} data alumni &bull; {{ $namaSekolah }}</span>
</div>

{{-- ═══ HALAMAN CETAK ═══ --}}
<div class="page-wrap">
<div class="paper">

    {{-- HEADER --}}
    <table class="header-tbl">
        <tr>
            <td style="width:50%;">
                <div class="brand">SiAlum</div>
                <div class="brand-sub">Sistem Informasi Alumni</div>
            </td>
            <td style="width:50%; text-align:right;">
                <div class="doc-title">Rekap Data Alumni</div>
                <div class="doc-meta">
                    Sekolah: <b>{{ $namaSekolah }}</b><br>
                    Dicetak: {{ $dicetak }}<br>
                    Oleh: <b>{{ Auth::user()->nama_pengguna ?? Auth::user()->name }}</b>
                </div>
            </td>
        </tr>
    </table>

    {{-- INFO STRIP --}}
    <table class="info-strip">
        <tr>
            <td>Dokumen ini digenerate otomatis oleh sistem SiAlum dan bersifat resmi.</td>
            <td style="text-align:right;">Total data: <b>{{ $alumni->count() }} alumni</b></td>
        </tr>
    </table>

    {{-- SUMMARY CARDS --}}
    @php
        $laki      = $alumni->where('jenis_kelamin', 'Laki-laki')->count();
        $perempuan = $alumni->where('jenis_kelamin', 'Perempuan')->count();
        $angkatan  = $alumni->pluck('angkatan')->unique()->count();
        $tahunList = $alumni->pluck('tahun_lulus')->unique()->sort()->values();
        $tahunRange = $tahunList->count() > 1
            ? $tahunList->first() . '–' . $tahunList->last()
            : ($tahunList->first() ?? '—');
    @endphp

    <table class="summary-tbl">
        <tr>
        <td class="sum-card accent">
            <span class="sum-num">{{ $alumni->count() }}</span>
            <span class="sum-lbl">Total Alumni</span>
        </td>
        <td class="sum-card">
            <span class="sum-num">{{ $laki }}</span>
            <span class="sum-lbl">Laki-laki</span>
        </td>
        <td class="sum-card">
            <span class="sum-num">{{ $perempuan }}</span>
            <span class="sum-lbl">Perempuan</span>
        </td>
        <td class="sum-card">
            <span class="sum-num">{{ $angkatan }}</span>
            <span class="sum-lbl">Angkatan</span>
        </td>
        <td class="sum-card">
            <span class="sum-num" style="font-size: {{ strlen((string)$tahunRange) > 4 ? '14px' : '22px' }};">
                {{ $tahunRange }}
            </span>
            <span class="sum-lbl">Tahun Lulus</span>
        </td>
        </tr>
    </table>

    {{-- TABLE --}}
    <div class="section-title">Data Alumni</div>
    <div class="tbl-wrap">
        <table class="tbl">
            <thead>
                <tr>
                    <th class="c" style="width:28px;">No</th>
                    <th style="width:88px;">NISN</th>
                    <th>Nama Lengkap</th>
                    <th class="c" style="width:54px;">Kelamin</th>
                    <th class="c" style="width:58px;">Angkatan</th>
                    <th class="c" style="width:58px;">Thn Lulus</th>
                    <th style="width:96px;">No. Telepon</th>
                    <th>Email</th>
                    <th style="width:88px;">Jenjang</th>
                    @if(Auth::user()->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN)
                    <th style="width:100px;">Sekolah</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($alumni as $i => $a)
                <tr>
                    <td class="c" style="color:var(--ink-soft);font-size:9px;">{{ $i + 1 }}</td>
                    <td><span class="nisn">{{ $a->nisn }}</span></td>
                    <td><span class="nama">{{ $a->nama_lengkap }}</span></td>
                    <td class="c">
                        <span class="badge {{ $a->jenis_kelamin === 'Laki-laki' ? 'badge-l' : 'badge-p' }}">
                            {{ $a->jenis_kelamin === 'Laki-laki' ? 'L' : 'P' }}
                        </span>
                    </td>
                    <td class="c">
                        <span class="badge badge-angkatan">{{ $a->angkatan }}</span>
                    </td>
                    <td class="c muted">{{ $a->tahun_lulus }}</td>
                    <td class="muted">{{ $a->no_telp ?? '—' }}</td>
                    <td class="muted" style="font-size:9px;">{{ $a->email }}</td>
                    <td style="font-size:9.5px;">{{ $a->jenjang_selanjutnya ?? '—' }}</td>
                    @if(Auth::user()->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN)
                    <td class="muted">{{ $a->createdBy?->sekolah?->nama_sekolah ?? '—' }}</td>
                    @endif
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="{{ Auth::user()->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN ? 10 : 9 }}">
                        Tidak ada data alumni yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- FOOTER --}}
    <table class="footer-tbl">
        <tr>
            <td class="foot-notes">
                * Dokumen dicetak dari Sistem Informasi Alumni (SiAlum)<br>
                * Data bersumber dari database resmi sekolah<br>
                * Dicetak pada {{ $dicetak }}
            </td>
            <td style="text-align:center; width:190px;">
                <div class="sign-label">Mengetahui,<br>Kepala Sekolah</div>
                <div class="sign-line">( ________________________ )</div>
            </td>
        </tr>
    </table>

</div>{{-- .paper --}}
</div>{{-- .page-wrap --}}

</body>
</html>