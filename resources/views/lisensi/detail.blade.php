{{-- resources/views/lisensi/detail.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Detail Lisensi')
@section('breadcrumb', 'Detail Lisensi')

@section('content')
<style>
:root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
*{box-sizing:border-box;}

.show-wrap{max-width:1100px;margin:0 auto;display:flex;flex-direction:column;gap:20px;padding:24px 0 48px;}

/* ── HEADER ── */
.show-head{background:var(--white);border-radius:18px;padding:28px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 16px rgba(74,48,32,.07);display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;}
.show-head-left{display:flex;align-items:center;gap:20px;flex:1;}
.show-avatar{width:80px;height:80px;border-radius:14px;background:linear-gradient(135deg,var(--c3),var(--c5));display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.75rem;flex-shrink:0;border:2px solid var(--c2);}
.show-name{font-family:'Cormorant Garamond',serif;font-size:1.7rem;font-weight:600;color:var(--c5);margin-bottom:8px;line-height:1.2;}
.show-badges{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:8px;}
.m-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:600;white-space:nowrap;}
.mb-aktif{background:#D1FAE5;color:#065F46;}
.mb-expired{background:#FEE2E2;color:#991B1B;}
.mb-nonaktif{background:rgba(144,112,96,.12);color:var(--c4);}
.mb-trial{background:rgba(139,92,246,.12);color:#5B21B6;}
.mb-tahunan{background:rgba(59,130,246,.12);color:#1D4ED8;}
.mb-2tahun{background:rgba(67,56,202,.12);color:#3730A3;}
.mb-kode{background:var(--c1);color:var(--c5);font-family:ui-monospace,monospace;}
.show-contacts{display:flex;flex-direction:column;gap:4px;}
.show-contact{display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--muted);}
.show-contact i{color:var(--c2);font-size:.75rem;width:14px;}

.show-head-actions{display:flex;gap:8px;flex-wrap:wrap;}
.btn-act{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:50px;font-size:.82rem;font-weight:500;text-decoration:none;border:none;cursor:pointer;transition:all .2s;font-family:inherit;white-space:nowrap;}
.btn-back{background:var(--c1);color:var(--c4);border:1px solid var(--c2);}
.btn-back:hover{background:var(--c2);}
.btn-perpanjang{background:var(--c3);color:var(--white);box-shadow:0 3px 12px rgba(176,128,96,.3);}
.btn-perpanjang:hover{background:var(--c4);transform:translateY(-1px);}
.btn-danger{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;}
.btn-danger:hover{background:#FECACA;}

/* ── GRID ── */
.show-grid{display:grid;grid-template-columns:1fr 300px;gap:20px;}

/* ── CARD ── */
.s-card{background:var(--white);border-radius:16px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 12px rgba(74,48,32,.06);overflow:hidden;margin-bottom:16px;}
.s-card:last-child{margin-bottom:0;}
.s-card-head{display:flex;align-items:center;gap:8px;padding:14px 20px;background:var(--c0);border-bottom:1px solid rgba(212,184,150,.2);}
.s-card-head i{color:var(--c3);font-size:.95rem;}
.s-card-head h3{font-family:'Cormorant Garamond',serif;font-size:1rem;font-weight:600;color:var(--c5);margin:0;}
.s-card-body{padding:20px;}

/* Info grid */
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.info-item{display:flex;flex-direction:column;gap:3px;}
.info-lbl{font-size:.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:.04em;}
.info-val{font-size:.875rem;font-weight:500;color:var(--c5);}
.info-val.mono{font-family:ui-monospace,monospace;color:var(--c3);}
.info-val.danger{color:#991B1B;}
.info-val.warning{color:#92400E;}
.info-val.success{color:#065F46;}

/* Status big */
.status-big{display:flex;align-items:center;justify-content:center;gap:10px;padding:20px;border-radius:12px;font-size:1.1rem;font-weight:600;margin-bottom:16px;}
.status-big i{font-size:1.3rem;}
.sb-aktif{background:#D1FAE5;color:#065F46;}
.sb-expired{background:#FEE2E2;color:#991B1B;}
.sb-nonaktif{background:var(--c1);color:var(--c4);}

/* Stat items */
.stat-item{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(212,184,150,.15);}
.stat-item:last-child{border-bottom:none;}
.stat-ico{width:36px;height:36px;border-radius:9px;background:var(--c1);display:flex;align-items:center;justify-content:center;color:var(--c3);font-size:.82rem;flex-shrink:0;}
.stat-lbl{font-size:.72rem;color:var(--muted);display:block;margin-bottom:2px;}
.stat-val{font-size:.85rem;font-weight:600;color:var(--c5);}

/* Contact info */
.contact-row{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(212,184,150,.15);}
.contact-row:last-child{border-bottom:none;}
.contact-row i{color:var(--c3);width:16px;font-size:.85rem;flex-shrink:0;}
.contact-row-lbl{font-size:.72rem;color:var(--muted);display:block;margin-bottom:1px;}
.contact-row-val{font-size:.85rem;font-weight:500;color:var(--c5);}

/* Sisa hari bar */
.sisa-bar-wrap{margin-top:10px;}
.sisa-bar-track{height:6px;background:var(--c1);border-radius:99px;overflow:hidden;margin-bottom:6px;}
.sisa-bar-fill{height:100%;border-radius:99px;transition:width .4s;}
.sisa-bar-lbl{font-size:.72rem;color:var(--muted);display:flex;justify-content:space-between;}

/* Action row */
.action-row{display:flex;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid rgba(212,184,150,.2);}
.btn-full-perpanjang{flex:1;padding:11px;border-radius:50px;background:var(--c3);color:var(--white);border:none;font-size:.82rem;font-weight:600;cursor:pointer;font-family:inherit;box-shadow:0 3px 12px rgba(176,128,96,.3);transition:all .2s;display:flex;align-items:center;justify-content:center;gap:6px;}
.btn-full-perpanjang:hover{background:var(--c4);}
.btn-full-off{flex:1;padding:11px;border-radius:50px;background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;font-size:.82rem;font-weight:600;cursor:pointer;font-family:inherit;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:6px;}
.btn-full-off:hover{background:#FECACA;}

/* Quick btn */
.quick-btn{display:flex;align-items:center;gap:10px;width:100%;padding:12px 14px;background:var(--c0);border-radius:10px;text-decoration:none;color:var(--text);margin-bottom:8px;cursor:pointer;transition:all .2s;font-size:.82rem;font-family:inherit;border:1px solid rgba(212,184,150,.2);}
.quick-btn:last-child{margin-bottom:0;}
.quick-btn:hover{background:var(--c1);transform:translateX(4px);}
.quick-btn i{color:var(--c3);width:16px;}

/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(45,26,10,.45);z-index:200;backdrop-filter:blur(2px);align-items:center;justify-content:center;padding:16px;}
.modal-overlay.show{display:flex;}
.modal-box{background:var(--white);border-radius:18px;width:100%;max-width:440px;box-shadow:0 20px 60px rgba(74,48,32,.2);animation:mIn .2s ease;}
@keyframes mIn{from{transform:scale(.95);opacity:0;}to{transform:scale(1);opacity:1;}}
.modal-hd{padding:18px 22px;border-bottom:1px solid rgba(212,184,150,.25);background:var(--c0);border-radius:18px 18px 0 0;display:flex;align-items:center;justify-content:space-between;}
.modal-hd-title{font-size:.95rem;font-weight:600;color:var(--c5);display:flex;align-items:center;gap:8px;}
.modal-hd-title i{color:var(--c3);}
.modal-close{background:rgba(144,112,96,.12);border:none;color:var(--muted);width:30px;height:30px;border-radius:8px;cursor:pointer;font-size:.9rem;display:flex;align-items:center;justify-content:center;}
.modal-bd{padding:20px 22px;}
.form-lbl{display:block;font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;color:var(--c3);margin-bottom:8px;}
.form-ctrl{width:100%;border:1.5px solid rgba(212,184,150,.35);border-radius:10px;padding:10px 12px;font-size:.84rem;outline:none;background:var(--c0);color:var(--text);font-family:inherit;transition:border-color .2s;}
.form-ctrl:focus{border-color:var(--c3);background:var(--white);}
.form-group{margin-bottom:14px;}
.modal-ft{padding:0 22px 20px;display:flex;gap:10px;}
.btn-save{flex:2;background:var(--c3);color:#fff;border:none;padding:11px;border-radius:50px;font-size:.84rem;font-weight:600;cursor:pointer;font-family:inherit;box-shadow:0 3px 12px rgba(176,128,96,.3);transition:background .2s;}
.btn-save:hover{background:var(--c4);}
.btn-cancel{flex:1;background:transparent;color:var(--c4);border:1.5px solid var(--c2);padding:11px;border-radius:50px;font-size:.84rem;cursor:pointer;font-family:inherit;transition:background .2s;}
.btn-cancel:hover{background:var(--c1);}

/* Toast */
.toast{position:fixed;top:20px;right:20px;z-index:9999;padding:12px 20px;border-radius:10px;color:#fff;font-size:.875rem;font-weight:500;box-shadow:0 4px 20px rgba(0,0,0,.2);animation:toastIn .3s ease;}
@keyframes toastIn{from{opacity:0;transform:translateY(-10px);}to{opacity:1;transform:translateY(0);}}
.toast.success{background:var(--c4);}
.toast.error{background:#DC2626;}

@media(max-width:1000px){.show-grid{grid-template-columns:1fr;}}
@media(max-width:768px){.show-head{flex-direction:column;align-items:flex-start;}.show-head-left{flex-direction:column;}.show-head-actions{width:100%;}.info-grid{grid-template-columns:1fr;}}
</style>

@php
    $sisa       = $lisensi->sisaHari();
    $totalDurasi = $lisensi->tanggal_mulai && $lisensi->tanggal_expired
        ? $lisensi->tanggal_mulai->diffInDays($lisensi->tanggal_expired)
        : 365;
    $persen = $totalDurasi > 0 ? min(100, round($sisa / $totalDurasi * 100)) : 0;
    $barColor = $sisa <= 7 ? '#DC2626' : ($sisa <= 30 ? '#D97706' : '#16A34A');
    $tipeBadge = match($lisensi->tipe_lisensi) {
        'trial'   => 'mb-trial',
        'tahunan' => 'mb-tahunan',
        '2tahun'  => 'mb-2tahun',
        default   => 'mb-nonaktif',
    };
    $statusBadge = match($lisensi->status_lisensi) {
        'aktif'   => 'mb-aktif',
        'expired' => 'mb-expired',
        default   => 'mb-nonaktif',
    };
    $statusBig = match($lisensi->status_lisensi) {
        'aktif'   => 'sb-aktif',
        'expired' => 'sb-expired',
        default   => 'sb-nonaktif',
    };
    $statusIcon = match($lisensi->status_lisensi) {
        'aktif'   => 'fa-check-circle',
        'expired' => 'fa-times-circle',
        default   => 'fa-pause-circle',
    };
@endphp

<div class="show-wrap">

    {{-- HEADER --}}
    <div class="show-head">
        <div class="show-head-left">
            <div class="show-avatar"><i class="fas fa-id-card"></i></div>
            <div>
                <h1 class="show-name">{{ $lisensi->pengguna->nama_pengguna ?? 'Tanpa Nama' }}</h1>
                <div class="show-badges">
                    <span class="m-badge {{ $tipeBadge }}">{{ ucfirst($lisensi->tipe_lisensi) }}</span>
                    <span class="m-badge {{ $statusBadge }}">
                        <i class="fas {{ $statusIcon }}"></i> {{ ucfirst($lisensi->status_lisensi) }}
                    </span>
                    <span class="m-badge mb-kode">{{ $lisensi->kode_lisensi }}</span>
                </div>
                <div class="show-contacts">
                    @if($lisensi->pengguna?->email)
                        <div class="show-contact"><i class="fas fa-envelope"></i> {{ $lisensi->pengguna->email }}</div>
                    @endif
                    @if($lisensi->pengguna?->no_hp)
                        <div class="show-contact"><i class="fas fa-phone"></i> {{ $lisensi->pengguna->no_hp }}</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="show-head-actions">
        
            <a href="{{ route('superadmin.lisensi.index') }}" class="btn-act btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
    <div style="background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;padding:12px 16px;border-radius:10px;font-size:.84rem;display:flex;align-items:center;gap:8px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    {{-- GRID --}}
    <div class="show-grid">

        {{-- KIRI --}}
        <div>

            {{-- Info Lisensi --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-id-card"></i><h3>Informasi Lisensi</h3></div>
                <div class="s-card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-lbl">Kode Lisensi</span>
                            <span class="info-val mono">{{ $lisensi->kode_lisensi }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-lbl">Tipe Lisensi</span>
                            <span class="info-val">{{ ucfirst($lisensi->tipe_lisensi) }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-lbl">Tanggal Mulai</span>
                            <span class="info-val">{{ $lisensi->tanggal_mulai?->format('d F Y') ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-lbl">Tanggal Expired</span>
                            <span class="info-val {{ $lisensi->status_lisensi === 'expired' ? 'danger' : '' }}">
                                {{ $lisensi->tanggal_expired?->format('d F Y') ?? '-' }}
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-lbl">Sudah Diaktivasi</span>
                            <span class="info-val {{ $lisensi->sudah_diaktivasi ? 'success' : 'warning' }}">
                                {{ $lisensi->sudah_diaktivasi ? '✅ Ya' : '⏳ Belum' }}
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-lbl">Aktivasi Pada</span>
                            <span class="info-val">{{ $lisensi->aktivasi_at?->format('d F Y, H:i') ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-lbl">Dibuat Pada</span>
                            <span class="info-val">{{ $lisensi->created_at->format('d F Y') }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-lbl">Terakhir Update</span>
                            <span class="info-val">{{ $lisensi->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Info Pengguna --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-user"></i><h3>Data Admin Sekolah</h3></div>
                <div class="s-card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-lbl">Nama Pengguna</span>
                            <span class="info-val">{{ $lisensi->pengguna->nama_pengguna ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-lbl">Email</span>
                            <span class="info-val">{{ $lisensi->pengguna->email ?? '-' }}</span>
                        </div>
                        @if($lisensi->pengguna?->sekolah)
                        <div class="info-item" style="grid-column:span 2;">
                            <span class="info-lbl">Nama Sekolah</span>
                            <span class="info-val">{{ $lisensi->pengguna->sekolah->nama_sekolah ?? '-' }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        {{-- KANAN --}}
        <div>

            {{-- Status Card --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-chart-line"></i><h3>Status Lisensi</h3></div>
                <div class="s-card-body">
                    <div class="status-big {{ $statusBig }}">
                        <i class="fas {{ $statusIcon }}"></i>
                        {{ ucfirst($lisensi->status_lisensi) }}
                    </div>

                    @if($lisensi->status_lisensi === 'aktif')
                    <div class="sisa-bar-wrap">
                        <div class="sisa-bar-track">
                            <div class="sisa-bar-fill" style="width:{{ $persen }}%;background:{{ $barColor }};"></div>
                        </div>
                        <div class="sisa-bar-lbl">
                            <span style="color:{{ $barColor }};font-weight:600;">{{ $sisa }} hari tersisa</span>
                            <span>dari {{ $totalDurasi }} hari</span>
                        </div>
                    </div>
                    <div style="margin-top:14px;"></div>
                    @endif

                    <div class="stat-item">
                        <div class="stat-ico"><i class="fas fa-calendar-plus"></i></div>
                        <div>
                            <span class="stat-lbl">Mulai</span>
                            <span class="stat-val">{{ $lisensi->tanggal_mulai?->format('d M Y') ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-ico"><i class="fas fa-calendar-times"></i></div>
                        <div>
                            <span class="stat-lbl">Expired</span>
                            <span class="stat-val">{{ $lisensi->tanggal_expired?->format('d M Y') ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-ico"><i class="fas fa-clock"></i></div>
                        <div>
                            <span class="stat-lbl">Update Terakhir</span>
                            <span class="stat-val">{{ $lisensi->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    
                </div>
            </div>


         
        </div>
    </div>
</div>

{{-- Modal Perpanjang --}}
<div id="modalPerpanjang" class="modal-overlay"
     onclick="if(event.target===this)this.classList.remove('show')">
    <div class="modal-box">
        <div class="modal-hd">
            <span class="modal-hd-title"><i class="fas fa-redo"></i> Perpanjang Lisensi</span>
            <button class="modal-close"
                    onclick="document.getElementById('modalPerpanjang').classList.remove('show')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('superadmin.lisensi.perpanjang', $lisensi->id_lisensi) }}" method="POST">
            @csrf
            <div class="modal-bd">
                <div class="form-group">
                    <label class="form-lbl">Tipe Perpanjangan</label>
                    <select name="tipe_lisensi" required class="form-ctrl">
                        <option value="tahunan">Tahunan (1 tahun)</option>
                        <option value="2tahun">2 Tahun</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-lbl">Catatan (Opsional)</label>
                    <textarea name="catatan" rows="3" placeholder="Catatan perpanjangan..."
                              class="form-ctrl" style="resize:vertical;"></textarea>
                </div>
                <div style="margin-top:14px;padding:10px 14px;background:#FEF3C7;border:1px solid #FDE68A;border-radius:10px;font-size:.75rem;color:#92400E;">
                    <i class="fas fa-info-circle" style="margin-right:5px;"></i>
                    Notifikasi WhatsApp akan dikirim otomatis ke admin sekolah.
                </div>
            </div>
            <div class="modal-ft">
                <button type="submit" class="btn-save">
                    <i class="fas fa-paper-plane"></i> Perpanjang & Kirim WA
                </button>
                <button type="button" class="btn-cancel"
                        onclick="document.getElementById('modalPerpanjang').classList.remove('show')">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function nonaktifkan(id) {
    if (!confirm('Nonaktifkan lisensi ini?')) return;
    fetch(`/superadmin/lisensi/${id}/nonaktifkan`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
    })
    .then(r => r.ok ? location.reload() : showToast('error', 'Gagal menonaktifkan lisensi'))
    .catch(() => showToast('error', 'Terjadi kesalahan jaringan'));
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