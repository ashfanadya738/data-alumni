@extends('layouts.app')

@section('title', 'Dashboard Super Admin')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<style>
    :root {
        --c0:#FAF6F0; --c1:#EDE0D0; --c2:#D4B896;
        --c3:#B08060; --c4:#856040; --c5:#4A3020;
        --muted:#907060; --white:#FFFFFF;
    }

    .dash { display:flex; flex-direction:column; gap:24px; }

    .dash-header {
        background: linear-gradient(135deg, var(--c5) 0%, var(--c4) 100%);
        border-radius:18px; padding:28px 32px;
        display:flex; align-items:center; justify-content:space-between;
        gap:20px; flex-wrap:wrap;
        box-shadow: 0 8px 32px rgba(74,48,32,.2);
        position:relative; overflow:hidden;
    }
    .dash-header::before {
        content:''; position:absolute; width:300px; height:300px; border-radius:50%;
        background:rgba(255,255,255,.04); top:-100px; right:-60px; pointer-events:none;
    }
    .dash-header::after {
        content:''; position:absolute; width:180px; height:180px; border-radius:50%;
        background:rgba(255,255,255,.03); bottom:-60px; left:120px; pointer-events:none;
    }
    .dash-header-text { position:relative; z-index:1; }
    .dash-header-greeting { font-size:.78rem; color:rgba(255,255,255,.55); text-transform:uppercase; letter-spacing:.08em; margin-bottom:6px; }
    .dash-header-title { font-family:'Cormorant Garamond',serif; font-size:1.9rem; font-weight:600; color:#fff; line-height:1.15; margin-bottom:4px; }
    .dash-header-title em { font-style:italic; color:var(--c2); }
    .dash-header-date { font-size:.8rem; color:rgba(255,255,255,.45); }
    .dash-header-btn {
        position:relative; z-index:1;
        display:inline-flex; align-items:center; gap:8px;
        padding:11px 22px; border-radius:50px;
        background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2);
        color:#fff; text-decoration:none; font-size:.85rem; font-weight:500;
        transition:all .2s; backdrop-filter:blur(4px);
    }
    .dash-header-btn:hover { background:rgba(255,255,255,.2); color:#fff; transform:translateY(-1px); }

    .stats-row { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; }
    @media(max-width:1100px){ .stats-row{ grid-template-columns:repeat(2,1fr); } }
    @media(max-width:600px){ .stats-row{ grid-template-columns:1fr; } }

    .stat-card {
        background:var(--white); border-radius:16px; padding:22px;
        border:1px solid rgba(212,184,150,.2);
        box-shadow:0 2px 12px rgba(74,48,32,.06);
        transition:transform .25s, box-shadow .25s;
        border-left:4px solid; position:relative; overflow:hidden;
    }
    .stat-card:hover { transform:translateY(-4px); box-shadow:0 8px 28px rgba(74,48,32,.1); }
    .stat-card::after { content:''; position:absolute; width:80px; height:80px; border-radius:50%; opacity:.07; top:-20px; right:-20px; }
    .stat-card.s1 { border-left-color:var(--c3); } .stat-card.s1::after { background:var(--c3); }
    .stat-card.s2 { border-left-color:#A0C878; }   .stat-card.s2::after { background:#A0C878; }
    .stat-card.s3 { border-left-color:#78A8C8; }   .stat-card.s3::after { background:#78A8C8; }
    .stat-card.s4 { border-left-color:#C8A078; }   .stat-card.s4::after { background:#C8A078; }
    .stat-top { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:12px; }
    .stat-lbl { font-size:.7rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.06em; }
    .stat-ico { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:.95rem; }
    .s1 .stat-ico { background:rgba(176,128,96,.12); color:var(--c3); }
    .s2 .stat-ico { background:rgba(160,200,120,.12); color:#6A9840; }
    .s3 .stat-ico { background:rgba(120,168,200,.12); color:#4878A0; }
    .s4 .stat-ico { background:rgba(200,160,120,.12); color:#A06830; }
    .stat-val { font-family:'Cormorant Garamond',serif; font-size:2.2rem; font-weight:600; color:var(--c5); line-height:1; margin-bottom:6px; }
    .stat-sub { font-size:.75rem; color:var(--muted); }
    .stat-badge { display:inline-flex; align-items:center; gap:5px; background:var(--c1); color:var(--c4); font-size:.7rem; font-weight:600; padding:3px 10px; border-radius:50px; margin-top:8px; }
    .prog-bar { height:4px; background:rgba(212,184,150,.25); border-radius:4px; overflow:hidden; margin-top:10px; display:flex; }
    .prog-seg { height:100%; }
    .prog-warn { background:var(--c3); }
    .prog-ok   { background:#6AB070; }

    /* Charts area */
    .charts-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    @media(max-width:900px){ .charts-grid{ grid-template-columns:1fr; } }

    .main-grid { display:grid; grid-template-columns:1fr 340px; gap:24px; }
    @media(max-width:1100px){ .main-grid{ grid-template-columns:1fr; } }

    .card { background:var(--white); border-radius:16px; border:1px solid rgba(212,184,150,.2); box-shadow:0 2px 12px rgba(74,48,32,.06); overflow:hidden; }
    .card-head { padding:18px 22px; border-bottom:1px solid rgba(212,184,150,.2); display:flex; align-items:center; justify-content:space-between; background:var(--c0); }
    .card-head-title { font-family:'Cormorant Garamond',serif; font-size:1.05rem; font-weight:600; color:var(--c5); display:flex; align-items:center; gap:8px; }
    .card-head-title i { color:var(--c3); font-size:.95rem; }
    .card-body { padding:22px; }
    .chart-wrap { height:220px; position:relative; }

    /* Top sekolah */
    .top-row { display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px solid rgba(212,184,150,.15); }
    .top-row:last-child { border-bottom:none; }
    .top-rank { width:24px; height:24px; border-radius:6px; background:var(--c1); color:var(--c4); font-size:.7rem; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .top-rank.gold   { background:#FEF3C7; color:#B45309; }
    .top-rank.silver { background:#F3F4F6; color:#4B5563; }
    .top-rank.bronze { background:#FEF0E7; color:#9A3412; }
    .top-name { font-size:.82rem; font-weight:600; color:var(--c5); flex:1; margin:0 10px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .top-bar-wrap { width:100px; height:6px; background:rgba(212,184,150,.25); border-radius:3px; overflow:hidden; margin-right:10px; }
    .top-bar-fill { height:100%; border-radius:3px; background:linear-gradient(90deg, var(--c3), var(--c4)); }
    .top-count { font-size:.78rem; font-weight:700; color:var(--c4); min-width:28px; text-align:right; }

    /* Notif */
    .notif-wrap { max-height:460px; overflow-y:auto; }
    .notif-wrap::-webkit-scrollbar { width:4px; }
    .notif-wrap::-webkit-scrollbar-thumb { background:var(--c2); border-radius:2px; }
    .notif-item { padding:14px 18px; border-bottom:1px solid rgba(212,184,150,.15); transition:background .2s; position:relative; }
    .notif-item:last-child { border-bottom:none; }
    .notif-item:hover { background:var(--c0); }
    .notif-item.unread { background:#FFFDF8; }
    .notif-item.unread::before { content:''; position:absolute; left:0; top:0; bottom:0; width:3px; background:var(--c3); }
    .notif-title { font-size:.82rem; font-weight:600; color:var(--c5); margin-bottom:3px; }
    .notif-msg   { font-size:.75rem; color:var(--muted); line-height:1.5; margin-bottom:5px; }
    .notif-time  { font-size:.68rem; color:var(--c2); display:flex; align-items:center; gap:4px; margin-bottom:8px; }
    .notif-actions { display:flex; gap:6px; flex-wrap:wrap; }
    .btn-n { display:inline-flex; align-items:center; gap:4px; padding:5px 10px; border-radius:6px; border:none; cursor:pointer; font-size:.72rem; font-weight:600; font-family:'Outfit',sans-serif; transition:all .2s; text-decoration:none; }
    .btn-n.detail  { background:var(--c1); color:var(--c4); } .btn-n.detail:hover  { background:var(--c2); }
    .btn-n.approve { background:#D1FAE5; color:#065F46; }    .btn-n.approve:hover { background:#A7F3D0; }
    .btn-n.reject  { background:#FEE2E2; color:#991B1B; }    .btn-n.reject:hover  { background:#FECACA; }
    .empty-notif { text-align:center; padding:40px 20px; }
    .empty-notif i { font-size:2rem; color:var(--c2); margin-bottom:10px; display:block; }
    .empty-notif p { font-size:.8rem; color:var(--muted); }

    .role-list { list-style:none; }
    .role-item { display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px solid rgba(212,184,150,.2); }
    .role-item:last-child { border-bottom:none; }
    .role-name { font-size:.82rem; color:var(--c5); display:flex; align-items:center; gap:8px; }
    .role-count { font-size:.82rem; font-weight:600; color:var(--c4); background:var(--c1); padding:3px 12px; border-radius:50px; }

    .toast { position:fixed; top:20px; right:20px; z-index:9999; padding:12px 20px; border-radius:10px; color:#fff; font-size:.875rem; font-weight:500; box-shadow:0 4px 20px rgba(0,0,0,.2); animation: toastIn .3s ease; }
    @keyframes toastIn { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
    .toast.success { background:var(--c4); }
    .toast.error   { background:#DC2626; }

    .alasan-opt:hover { border-color:var(--c3) !important; background:#FAF6F0; }
    .alasan-opt:has(input:checked) { border-color:var(--c4) !important; background:rgba(176,128,96,.07); }
</style>

<div class="dash">

    {{-- HEADER --}}
    <div class="dash-header">
        <div class="dash-header-text">
            <div class="dash-header-greeting">Super Admin · SiAlum</div>
            <h1 class="dash-header-title">Selamat Datang, <em>{{ auth()->user()->nama_pengguna ?? 'Admin' }}</em></h1>
            <div class="dash-header-date">{{ now()->translatedFormat('l, d F Y') }}</div>
        </div>
        <a href="{{ route('permohonan-sekolah.index') }}" class="dash-header-btn">
            <i class="fas fa-envelope"></i> Lihat Permohonan
        </a>
    </div>

    {{-- STATS --}}
    <div class="stats-row">
        <div class="stat-card s1">
            <div class="stat-top"><span class="stat-lbl">Total Pengguna</span><div class="stat-ico"><i class="fas fa-users"></i></div></div>
            <div class="stat-val">{{ number_format($totalPengguna ?? 0) }}</div>
            <div class="stat-sub">Terdaftar di sistem</div>
        </div>
        <div class="stat-card s2">
            <div class="stat-top"><span class="stat-lbl">Total Sekolah</span><div class="stat-ico"><i class="fas fa-school"></i></div></div>
            <div class="stat-val">{{ number_format($totalSekolah ?? 0) }}</div>
            <div class="stat-sub">Terdaftar di sistem</div>
        </div>
        <div class="stat-card s3">
            <div class="stat-top"><span class="stat-lbl">Total Alumni</span><div class="stat-ico"><i class="fas fa-user-graduate"></i></div></div>
            <div class="stat-val">{{ number_format($totalAlumni ?? 0) }}</div>
            <div class="stat-sub">Tersebar di {{ $totalSekolah ?? 0 }} sekolah</div>
        </div>
        <div class="stat-card s4">
            <div class="stat-top"><span class="stat-lbl">Permohonan</span><div class="stat-ico"><i class="fas fa-file-alt"></i></div></div>
            <div class="stat-val">{{ number_format($totalPermohonan ?? 0) }}</div>
            <span class="stat-badge"><i class="fas fa-clock"></i> {{ $permohonanStatus['pending'] ?? 0 }} Pending</span>
            @php
                $tot = $totalPermohonan ?? 0;
                $pp  = $tot > 0 ? (($permohonanStatus['pending'] ?? 0) / $tot * 100) : 0;
                $ap  = $tot > 0 ? (($permohonanStatus['disetujui'] ?? 0) / $tot * 100) : 0;
            @endphp
            <div class="prog-bar">
                <div class="prog-seg prog-warn" style="width:{{ $pp }}%"></div>
                <div class="prog-seg prog-ok"   style="width:{{ $ap }}%"></div>
            </div>
        </div>
    </div>

    {{-- CHARTS ROW --}}
    <div class="charts-grid">
        {{-- Chart Alumni per Bulan --}}
        <div class="card">
            <div class="card-head">
                <span class="card-head-title"><i class="fas fa-user-graduate"></i> Alumni Masuk per Bulan</span>
                <span style="font-size:.72rem;color:var(--muted);">12 bulan terakhir</span>
            </div>
            <div class="card-body">
                <div class="chart-wrap"><canvas id="alumniChart"></canvas></div>
            </div>
        </div>

        {{-- Chart Sekolah Daftar per Bulan --}}
        <div class="card">
            <div class="card-head">
                <span class="card-head-title"><i class="fas fa-school"></i> Sekolah Daftar per Bulan</span>
                <span style="font-size:.72rem;color:var(--muted);">12 bulan terakhir</span>
            </div>
            <div class="card-body">
                <div class="chart-wrap"><canvas id="sekolahChart"></canvas></div>
            </div>
        </div>
    </div>

    {{-- MAIN GRID --}}
    <div class="main-grid">

        {{-- KIRI: Top Sekolah + Komposisi --}}
        <div style="display:flex;flex-direction:column;gap:16px;">

            {{-- Top 5 Sekolah Alumni Terbanyak --}}
            <div class="card">
                <div class="card-head">
                    <span class="card-head-title"><i class="fas fa-trophy"></i> Top 5 Sekolah Alumni Terbanyak</span>
                </div>
                <div class="card-body">
                    @php $maxAlumni = $topSekolah->max('total') ?: 1; @endphp
                    @forelse($topSekolah as $i => $s)
                    <div class="top-row">
                        <div class="top-rank {{ $i === 0 ? 'gold' : ($i === 1 ? 'silver' : ($i === 2 ? 'bronze' : '')) }}">
                            {{ $i + 1 }}
                        </div>
                        <div class="top-name" title="{{ $s->nama_sekolah }}">{{ $s->nama_sekolah }}</div>
                        <div class="top-bar-wrap">
                            <div class="top-bar-fill" style="width:{{ round($s->total / $maxAlumni * 100) }}%"></div>
                        </div>
                        <div class="top-count">{{ number_format($s->total) }}</div>
                    </div>
                    @empty
                    <p style="font-size:.82rem;color:var(--muted);text-align:center;padding:20px 0;">Belum ada data alumni</p>
                    @endforelse
                </div>
            </div>

            {{-- Komposisi Pengguna --}}
            <div class="card">
                <div class="card-head">
                    <span class="card-head-title"><i class="fas fa-users-cog"></i> Komposisi Pengguna</span>
                </div>
                <div class="card-body">
                    <ul class="role-list">
                        @forelse($penggunaByRole ?? [] as $r => $cnt)
                        <li class="role-item">
                            <span class="role-name">
                                @switch($r)
                                    @case('superadmin')         <i class="fas fa-user-shield" style="color:var(--c3)"></i> Super Admin @break
                                    @case('admin_smp')          <i class="fas fa-user-tie" style="color:#78A8C8"></i> Admin SMP @break
                                    @case('guru_smp')           <i class="fas fa-chalkboard-teacher" style="color:#A0C878"></i> Guru SMP @break
                                    @case('admin_sekolah_luar') <i class="fas fa-user-cog" style="color:#C8A078"></i> Admin Sekolah Luar @break
                                    @default <i class="fas fa-user" style="color:var(--muted)"></i> {{ $r }}
                                @endswitch
                            </span>
                            <span class="role-count">{{ number_format($cnt) }}</span>
                        </li>
                        @empty
                        <li class="role-item"><span class="role-name" style="color:var(--muted)">Tidak ada data</span></li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- KANAN: Notifikasi --}}
        <div class="card">
            <div class="card-head">
                <span class="card-head-title"><i class="fas fa-bell"></i> Notifikasi</span>
                @if($unreadCount > 0)
                    <span style="background:var(--c3);color:#fff;font-size:.68rem;font-weight:600;padding:3px 10px;border-radius:50px;">{{ $unreadCount }} baru</span>
                @endif
            </div>
            <div class="notif-wrap">
                @forelse($notifications as $notif)
                    <div class="notif-item {{ $notif->read_at ? '' : 'unread' }}">
                        <div class="notif-title">{{ $notif->data['judul'] ?? 'Permohonan Sekolah Baru' }}</div>
                        <div class="notif-msg">{{ $notif->data['pesan'] ?? 'Menunggu persetujuan' }}</div>
                        <div class="notif-time"><i class="far fa-clock"></i> {{ $notif->created_at->diffForHumans() }}</div>
                        <div class="notif-actions">
                            <a href="{{ route('permohonan-sekolah.show', $notif->data['permohonan_id'] ?? 0) }}" class="btn-n detail">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <button onclick="approvePermohonan({{ $notif->data['permohonan_id'] ?? 0 }})" class="btn-n approve">
                                <i class="fas fa-check"></i> Setujui
                            </button>
                            <button onclick="openRejectPanel({{ $notif->data['permohonan_id'] ?? 0 }}, '{{ addslashes($notif->data['nama_sekolah'] ?? '') }}')" class="btn-n reject">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="empty-notif">
                        <i class="fas fa-bell-slash"></i>
                        <p>Tidak ada notifikasi baru</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

{{-- REJECT SLIDE PANEL --}}
<div id="rejectOverlay"
     style="display:none;position:fixed;inset:0;background:rgba(45,26,10,.45);z-index:200;backdrop-filter:blur(2px);"
     onclick="closeRejectPanel()"></div>

<div id="rejectPanel"
     style="position:fixed;top:0;right:0;height:100vh;width:420px;max-width:100vw;
            background:#fff;z-index:201;box-shadow:-8px 0 40px rgba(74,48,32,.18);
            transform:translateX(100%);transition:transform .35s cubic-bezier(.4,0,.2,1);
            display:flex;flex-direction:column;overflow:hidden;">

    <div style="padding:22px 24px 18px;background:var(--c5);flex-shrink:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
            <span style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;font-weight:600;color:#fff;">Tolak Permohonan</span>
            <button onclick="closeRejectPanel()"
                    style="background:rgba(255,255,255,.1);border:none;color:rgba(255,255,255,.7);
                           width:32px;height:32px;border-radius:8px;cursor:pointer;font-size:1rem;
                           display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="rejectSchoolName" style="font-size:.78rem;color:rgba(255,255,255,.5);"></div>
    </div>

    <div style="flex:1;overflow-y:auto;padding:24px;">
        <div style="margin-bottom:20px;">
            <label style="display:block;font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;color:var(--c3);margin-bottom:10px;">Pilih Alasan Penolakan</label>
            <div style="display:flex;flex-direction:column;gap:8px;">
                @php
                $alasanOptions = [
                    'Data sekolah tidak lengkap atau tidak valid',
                    'Lokasi sekolah tidak termasuk wilayah yang dilayani',
                    'Jenjang sekolah tidak sesuai (bukan SMP)',
                    'Email atau nomor kontak tidak dapat diverifikasi',
                    'Sekolah sudah terdaftar sebelumnya dengan nama berbeda',
                    'Dokumen pendukung tidak memenuhi syarat',
                ];
                @endphp
                @foreach($alasanOptions as $opt)
                <label class="alasan-opt"
                       style="display:flex;align-items:flex-start;gap:10px;padding:10px 14px;
                              border:1.5px solid rgba(212,184,150,.35);border-radius:10px;
                              cursor:pointer;transition:all .2s;font-size:.82rem;color:var(--text);">
                    <input type="radio" name="alasan_reject" value="{{ $opt }}"
                           style="margin-top:2px;accent-color:var(--c4);cursor:pointer;flex-shrink:0;">
                    {{ $opt }}
                </label>
                @endforeach
                <label class="alasan-opt"
                       style="display:flex;align-items:flex-start;gap:10px;padding:10px 14px;
                              border:1.5px solid rgba(212,184,150,.35);border-radius:10px;
                              cursor:pointer;transition:all .2s;font-size:.82rem;color:var(--text);">
                    <input type="radio" name="alasan_reject" value="lainnya"
                           style="margin-top:2px;accent-color:var(--c4);cursor:pointer;flex-shrink:0;"
                           onchange="toggleAlasanLain(this)">
                    Lainnya (tulis sendiri)
                </label>
                <textarea id="alasanLainInput" placeholder="Tulis alasan penolakan..."
                          style="display:none;width:100%;padding:10px 14px;border:1.5px solid var(--c3);
                                 border-radius:10px;font-family:'Outfit',sans-serif;font-size:.82rem;
                                 color:var(--text);background:#FAF6F0;resize:vertical;min-height:80px;outline:none;"></textarea>
            </div>
        </div>
        <div>
            <label style="display:block;font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;color:var(--c3);margin-bottom:8px;">
                Catatan Tambahan <span style="color:var(--muted);font-weight:400;text-transform:none;">(Opsional)</span>
            </label>
            <textarea id="catatanInput" placeholder="Tambahkan catatan untuk pemohon..."
                      style="width:100%;padding:12px 14px;border:1.5px solid rgba(212,184,150,.35);
                             border-radius:10px;font-family:'Outfit',sans-serif;font-size:.82rem;
                             color:var(--text);background:#FAF6F0;resize:vertical;min-height:100px;
                             outline:none;line-height:1.6;transition:border-color .2s;"
                      onfocus="this.style.borderColor='var(--c3)'"
                      onblur="this.style.borderColor='rgba(212,184,150,.35)'"></textarea>
        </div>
        <div style="margin-top:16px;padding:12px 14px;background:#FEF3C7;border:1px solid #FDE68A;border-radius:10px;font-size:.75rem;color:#92400E;line-height:1.5;">
            <i class="fas fa-info-circle" style="margin-right:5px;"></i>
            Email notifikasi beserta alasan penolakan akan dikirim otomatis ke pemohon.
        </div>
    </div>

    <div style="padding:16px 24px;border-top:1px solid rgba(212,184,150,.2);background:#FAF6F0;display:flex;gap:10px;flex-shrink:0;">
        <button onclick="closeRejectPanel()"
                style="flex:1;padding:11px;border-radius:50px;border:1.5px solid var(--c2);background:transparent;color:var(--c4);font-size:.85rem;font-weight:500;cursor:pointer;font-family:'Outfit',sans-serif;">
            Batal
        </button>
        <button id="submitRejectBtn" onclick="submitReject()"
                style="flex:2;padding:11px;border-radius:50px;border:none;background:#DC2626;color:#fff;font-size:.85rem;font-weight:600;cursor:pointer;font-family:'Outfit',sans-serif;box-shadow:0 4px 16px rgba(220,38,38,.3);">
            <i class="fas fa-times-circle"></i> Tolak & Kirim Email
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@push('scripts')
<script>
// ── Shared chart defaults ──────────────────────────────
const GRID_COLOR  = 'rgba(212,184,150,.2)';
const TICK_COLOR  = '#907060';
const chartOpts   = (yMax) => ({
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        y: {
            beginAtZero: true,
            suggestedMax: yMax,
            grid: { color: GRID_COLOR },
            ticks: { color: TICK_COLOR, precision: 0 }
        },
        x: {
            grid: { display: false },
            ticks: { color: TICK_COLOR, maxRotation: 45, font: { size: 10 } }
        }
    }
});

// ── Data dari controller ───────────────────────────────
const bulanLabels   = {!! json_encode(array_values($labelBulan ?? [])) !!};
const alumniData    = {!! json_encode(array_values($alumniPerBulan ?? [])) !!};
const sekolahData   = {!! json_encode(array_values($sekolahPerBulan ?? [])) !!};

// ── Grafik Alumni per Bulan ────────────────────────────
const ctxAlumni = document.getElementById('alumniChart');
if (ctxAlumni) {
    new Chart(ctxAlumni, {
        type: 'line',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Alumni',
                data: alumniData,
                borderColor: '#B08060',
                backgroundColor: 'rgba(176,128,96,.08)',
                tension: 0.4, fill: true,
                pointBackgroundColor: '#B08060',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4, pointHoverRadius: 6
            }]
        },
        options: chartOpts(Math.max(...alumniData, 5))
    });
}

// ── Grafik Sekolah Daftar per Bulan ───────────────────
const ctxSekolah = document.getElementById('sekolahChart');
if (ctxSekolah) {
    new Chart(ctxSekolah, {
        type: 'bar',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Sekolah',
                data: sekolahData,
                backgroundColor: 'rgba(120,168,200,.65)',
                borderColor: '#78A8C8',
                borderWidth: 1.5,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: chartOpts(Math.max(...sekolahData, 5))
    });
}

// ── Approve ────────────────────────────────────────────
function approvePermohonan(id) {
    if (!id || !confirm('Setujui permohonan ini?')) return;
    fetch(`/permohonan-sekolah/${id}/approve`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(r => { if (!r.ok) return r.json().then(e => Promise.reject(e)); return r.json(); })
    .then(d => { showToast(d.success ? 'success' : 'error', d.message); if (d.success) setTimeout(() => location.reload(), 1500); })
    .catch(e  => showToast('error', e?.message || 'Terjadi kesalahan jaringan'));
}

// ── Reject Panel ───────────────────────────────────────
let _rejectId = null;

function openRejectPanel(id, name) {
    _rejectId = id;
    document.getElementById('rejectSchoolName').textContent = name || '';
    document.querySelectorAll('input[name="alasan_reject"]').forEach(r => r.checked = false);
    document.getElementById('alasanLainInput').style.display = 'none';
    document.getElementById('alasanLainInput').value = '';
    document.getElementById('catatanInput').value = '';
    document.getElementById('rejectOverlay').style.display = 'block';
    setTimeout(() => document.getElementById('rejectPanel').style.transform = 'translateX(0)', 10);
    document.body.style.overflow = 'hidden';
}

function closeRejectPanel() {
    document.getElementById('rejectPanel').style.transform = 'translateX(100%)';
    setTimeout(() => document.getElementById('rejectOverlay').style.display = 'none', 350);
    document.body.style.overflow = '';
}

function toggleAlasanLain(el) {
    const ta = document.getElementById('alasanLainInput');
    if (el.checked && el.value === 'lainnya') { ta.style.display = 'block'; ta.focus(); }
    else { ta.style.display = 'none'; }
}

function submitReject() {
    const selected = document.querySelector('input[name="alasan_reject"]:checked');
    if (!selected) { alert('Pilih alasan penolakan terlebih dahulu!'); return; }
    let alasan = selected.value;
    if (alasan === 'lainnya') {
        alasan = document.getElementById('alasanLainInput').value.trim();
        if (!alasan) { alert('Tulis alasan penolakan!'); return; }
    }
    const catatan = document.getElementById('catatanInput').value.trim();
    const btn = document.getElementById('submitRejectBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

    fetch(`/permohonan-sekolah/${_rejectId}/reject`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ alasan, catatan })
    })
    .then(r => r.json())
    .then(d => {
        closeRejectPanel();
        showToast(d.success ? 'success' : 'error', d.message || (d.success ? 'Permohonan ditolak' : 'Gagal'));
        if (d.success) setTimeout(() => location.reload(), 1500);
    })
    .catch(() => showToast('error', 'Terjadi kesalahan jaringan'))
    .finally(() => { btn.disabled = false; btn.innerHTML = '<i class="fas fa-times-circle"></i> Tolak & Kirim Email'; });
}

function showToast(type, msg) {
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transition = 'opacity .4s'; setTimeout(() => t.remove(), 400); }, 3000);
}
</script>
@endpush
@endsection