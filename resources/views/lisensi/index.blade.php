{{-- resources/views/lisensi/index.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Manajemen Lisensi')
@section('breadcrumb', 'Lisensi')

@section('content')
<style>
:root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
*{box-sizing:border-box;}

/* ── Stat Grid ── */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
.stat-card{background:var(--white);border-radius:16px;border:1px solid rgba(212,184,150,.2);padding:16px 18px;display:flex;align-items:center;gap:14px;box-shadow:0 2px 12px rgba(74,48,32,.06);}
.stat-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;}
.stat-num{font-size:1.5rem;font-weight:700;line-height:1;color:var(--text);}
.stat-lbl{font-size:.72rem;color:var(--muted);margin-top:3px;}

/* ── Search/Filter Bar ── */
.sfbar{background:var(--white);border-radius:16px;padding:14px 18px;margin-bottom:20px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 12px rgba(74,48,32,.06);display:flex;flex-wrap:wrap;gap:10px;align-items:center;}
.sfbar-search{flex:1;min-width:220px;position:relative;}
.sfbar-search i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--c2);font-size:.85rem;}
.sfbar-input{width:100%;padding:10px 36px 10px 40px;border:1.5px solid rgba(212,184,150,.35);border-radius:12px;font-size:.875rem;color:var(--text);background:var(--c0);transition:border-color .2s,box-shadow .2s;font-family:inherit;}
.sfbar-input:focus{outline:none;border-color:var(--c3);box-shadow:0 0 0 3px rgba(176,128,96,.1);background:var(--white);}
.sfbar-select{padding:10px 30px 10px 12px;border:1.5px solid rgba(212,184,150,.35);border-radius:12px;font-size:.82rem;color:var(--text);background:var(--c0) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23907060' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 10px center;cursor:pointer;transition:border-color .2s;min-width:140px;appearance:none;font-family:inherit;}
.sfbar-select:focus{outline:none;border-color:var(--c3);}
.btn-act{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:50px;border:none;font-size:.82rem;font-weight:500;cursor:pointer;text-decoration:none;transition:all .2s;white-space:nowrap;font-family:inherit;}
.btn-primary{background:var(--c3);color:var(--white);box-shadow:0 3px 12px rgba(176,128,96,.3);}
.btn-primary:hover{background:var(--c4);transform:translateY(-1px);color:var(--white);}
.btn-sec{background:var(--c1);color:var(--c4);border:1px solid var(--c2);}
.btn-sec:hover{background:var(--c2);}

/* ── Table Card ── */
.m-card{background:var(--white);border-radius:18px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 16px rgba(74,48,32,.07);overflow:hidden;}
.m-head{padding:16px 24px;border-bottom:1px solid rgba(212,184,150,.2);background:var(--c0);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
.m-title{font-size:1rem;font-weight:600;color:var(--c5);display:flex;align-items:center;gap:8px;}
.m-title i{color:var(--c3);}
.m-foot{padding:12px 24px;border-top:1px solid rgba(212,184,150,.15);background:var(--c0);}
.m-table-wrap{overflow-x:auto;}
.m-table{width:100%;border-collapse:collapse;}
.m-table thead{background:var(--c1);border-bottom:2px solid var(--c2);}
.m-table th{padding:11px 16px;font-size:.7rem;font-weight:600;color:var(--c4);text-transform:uppercase;letter-spacing:.07em;text-align:left;white-space:nowrap;}
.m-table tbody tr{border-bottom:1px solid rgba(212,184,150,.15);transition:background .15s;}
.m-table tbody tr:last-child{border-bottom:none;}
.m-table tbody tr:hover{background:var(--c0);}
.m-table td{padding:12px 16px;font-size:.875rem;color:var(--text);vertical-align:middle;}
.text-center{text-align:center;}

/* ── Cells ── */
.row-num{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;background:var(--c1);color:var(--muted);font-size:.72rem;font-weight:600;}
.kode-pill{font-family:ui-monospace,monospace;font-size:.78rem;font-weight:700;color:var(--c4);background:var(--c1);padding:3px 10px;border-radius:6px;}
.user-name{font-weight:600;color:var(--c5);font-size:.875rem;}
.user-email{font-size:.75rem;color:var(--muted);margin-top:2px;}

/* ── Badges ── */
.m-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:600;white-space:nowrap;}
.mb-aktif{background:#D1FAE5;color:#065F46;}
.mb-expired{background:#FEE2E2;color:#991B1B;}
.mb-nonaktif{background:rgba(144,112,96,.12);color:var(--c4);}
.mb-trial{background:rgba(139,92,246,.12);color:#5B21B6;}
.mb-tahunan{background:rgba(59,130,246,.12);color:#1D4ED8;}
.mb-2tahun{background:rgba(67,56,202,.12);color:#3730A3;}

/* ── Sisa hari ── */
.hari-ok{color:#16A34A;font-weight:600;font-size:.82rem;}
.hari-warn{color:#D97706;font-weight:600;font-size:.82rem;}
.hari-danger{color:#DC2626;font-weight:700;font-size:.82rem;}

/* ── Action buttons ── */
.m-actions{display:flex;gap:5px;justify-content:center;}
.m-btn{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;border:none;cursor:pointer;font-size:.78rem;text-decoration:none;transition:all .2s;}
.mb-view{background:var(--c1);color:var(--c4);}
.mb-view:hover{background:var(--c2);transform:scale(1.1);}
.mb-off{background:#FEE2E2;color:#DC2626;}
.mb-off:hover{background:#FECACA;transform:scale(1.1);}

/* ── Empty ── */
.m-empty{text-align:center;padding:52px 20px;}
.m-empty i{font-size:2.5rem;color:var(--c2);display:block;margin-bottom:14px;}
.m-empty h3{font-size:1.1rem;font-weight:600;color:var(--c5);margin-bottom:6px;}
.m-empty p{font-size:.85rem;color:var(--muted);}

/* ── Pagination ── */
.m-pag-wrap{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;}
.m-pag-info{font-size:.78rem;color:var(--muted);}
.m-pag{display:flex;gap:5px;}
.m-pag-btn{min-width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;border:1.5px solid rgba(212,184,150,.3);background:var(--white);color:var(--muted);cursor:pointer;font-size:.78rem;transition:all .2s;padding:0 6px;font-family:inherit;}
.m-pag-btn:hover:not(.disabled):not(.active){border-color:var(--c3);color:var(--c4);}
.m-pag-btn.active{background:var(--c4);border-color:var(--c4);color:var(--white);}
.m-pag-btn.disabled{opacity:.35;cursor:not-allowed;pointer-events:none;}

/* ── Toast ── */
.toast{position:fixed;top:20px;right:20px;z-index:9999;padding:12px 20px;border-radius:10px;color:#fff;font-size:.875rem;font-weight:500;box-shadow:0 4px 20px rgba(0,0,0,.2);animation:toastIn .3s ease;}
@keyframes toastIn{from{opacity:0;transform:translateY(-10px);}to{opacity:1;transform:translateY(0);}}
.toast.success{background:var(--c4);}
.toast.error{background:#DC2626;}

/* ── Modal ── */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(45,26,10,.45);z-index:200;backdrop-filter:blur(2px);align-items:center;justify-content:center;padding:16px;}
.modal-overlay.show{display:flex;}
.modal-box{background:var(--white);border-radius:18px;width:100%;max-width:460px;box-shadow:0 20px 60px rgba(74,48,32,.2);animation:mIn .2s ease;}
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

@media(max-width:900px){.stat-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:600px){.sfbar{flex-direction:column;}.sfbar-search{width:100%;}}
</style>

<div style="padding:24px;">

    @if(session('success'))
    <div style="background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:.84rem;display:flex;align-items:center;gap:8px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

   

    {{-- Stat Cards --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(176,128,96,.12);">
                <i class="fas fa-id-card" style="color:var(--c3);font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-num">{{ $stats['total'] }}</div>
                <div class="stat-lbl">Total Lisensi</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#D1FAE5;">
                <i class="fas fa-check-circle" style="color:#065F46;font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-num" style="color:#065F46;">{{ $stats['aktif'] }}</div>
                <div class="stat-lbl">Aktif</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#FEE2E2;">
                <i class="fas fa-times-circle" style="color:#991B1B;font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-num" style="color:#991B1B;">{{ $stats['expired'] }}</div>
                <div class="stat-lbl">Expired</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#FEF3C7;">
                <i class="fas fa-exclamation-triangle" style="color:#92400E;font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-num" style="color:#92400E;">{{ $stats['hampir'] }}</div>
                <div class="stat-lbl">Hampir Expired</div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="sfbar">
        <div class="sfbar-search">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput"
                   placeholder="Cari nama pengguna, email, atau kode lisensi..."
                   class="sfbar-input"
                   value="{{ request('search') }}">
        </div>
        <select id="filterStatus" class="sfbar-select">
            <option value="">Semua Status</option>
            <option value="aktif"    @selected(request('status')=='aktif')>Aktif</option>
            <option value="expired"  @selected(request('status')=='expired')>Expired</option>
            <option value="nonaktif" @selected(request('status')=='nonaktif')>Nonaktif</option>
        </select>
        <select id="filterTipe" class="sfbar-select">
            <option value="">Semua Tipe</option>
            <option value="trial">Trial</option>
            <option value="tahunan">Tahunan</option>
            <option value="2tahun">2 Tahun</option>
        </select>
        <select id="limitData" class="sfbar-select">
            <option value="10">10 data</option>
            <option value="15" selected>15 data</option>
            <option value="25">25 data</option>
            <option value="50">50 data</option>
        </select>
    </div>

    {{-- Table Card --}}
    <div class="m-card">
        <div class="m-head">
            <span class="m-title"><i class="fas fa-id-card"></i> Data Lisensi Sekolah</span>
            <span id="badgeTotal" style="font-size:.72rem;color:var(--muted);">{{ $lisensies->total() }} total</span>
        </div>

        <div class="m-table-wrap">
            <table class="m-table" id="tblLisensi">
                <thead>
                    <tr>
                        <th style="width:46px;">No</th>
                        <th>Admin / Pengguna</th>
                        <th style="width:140px;">Kode Lisensi</th>
                        <th style="width:90px;">Tipe</th>
                        <th style="width:100px;">Expired</th>
                        <th style="width:90px;">Sisa Hari</th>
                        <th style="width:90px;">Status</th>
                        <th style="width:90px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tblBody">
                    @forelse($lisensies as $index => $l)
                    @php $sisa = $l->sisaHari(); @endphp
                    <tr data-status="{{ $l->status_lisensi }}"
                        data-tipe="{{ $l->tipe_lisensi }}"
                        data-search="{{ strtolower(($l->pengguna->nama_pengguna ?? '').' '.($l->pengguna->email ?? '').' '.$l->kode_lisensi) }}">
                        <td class="text-center">
                            <span class="row-num">{{ $lisensies->firstItem() + $index }}</span>
                        </td>
                        <td>
                            <div class="user-name">{{ $l->pengguna->nama_pengguna ?? '-' }}</div>
                            <div class="user-email">{{ $l->pengguna->email ?? '' }}</div>
                        </td>
                        <td><span class="kode-pill">{{ $l->kode_lisensi }}</span></td>
                        <td>
                            @php $tc = match($l->tipe_lisensi) {
                                'trial'   => 'mb-trial',
                                'tahunan' => 'mb-tahunan',
                                '2tahun'  => 'mb-2tahun',
                                default   => 'mb-nonaktif',
                            }; @endphp
                            <span class="m-badge {{ $tc }}">{{ ucfirst($l->tipe_lisensi) }}</span>
                        </td>
                        <td style="font-size:.82rem;color:var(--muted);">
                            {{ $l->tanggal_expired?->format('d M Y') ?? '-' }}
                        </td>
                        <td>
                            @if($l->status_lisensi !== 'aktif')
                                <span style="color:var(--muted);font-size:.82rem;">—</span>
                            @elseif($sisa <= 7)
                                <span class="hari-danger">{{ $sisa }} hari</span>
                            @elseif($sisa <= 30)
                                <span class="hari-warn">{{ $sisa }} hari</span>
                            @else
                                <span class="hari-ok">{{ $sisa }} hari</span>
                            @endif
                        </td>
                        <td>
                            @php $sc = match($l->status_lisensi) {
                                'aktif'    => 'mb-aktif',
                                'expired'  => 'mb-expired',
                                default    => 'mb-nonaktif',
                            }; @endphp
                            <span class="m-badge {{ $sc }}">
                                <i class="fas fa-{{ $l->status_lisensi === 'aktif' ? 'check-circle' : ($l->status_lisensi === 'expired' ? 'times-circle' : 'pause-circle') }}"></i>
                                {{ ucfirst($l->status_lisensi) }}
                            </span>
                        </td>
                        <td>
                            <div class="m-actions">
                                <a href="{{ route('superadmin.lisensi.detail', $l->id_lisensi) }}"
                                   class="m-btn mb-view" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="8">
                            <div class="m-empty">
                                <i class="fas fa-id-card"></i>
                                <h3>Belum ada data lisensi</h3>
                                <p>Tambahkan lisensi untuk sekolah yang terdaftar</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-foot">
            <div class="m-pag-wrap">
                <span class="m-pag-info" id="pagInfo"></span>
                <nav class="m-pag" id="pagNav"></nav>
            </div>
        </div>
    </div>

</div>

{{-- Modal Tambah Lisensi --}}
<div id="modalTambah" class="modal-overlay" onclick="if(event.target===this)this.classList.remove('show')">
    <div class="modal-box">
        <div class="modal-hd">
            <span class="modal-hd-title"><i class="fas fa-plus-circle"></i> Tambah Lisensi Baru</span>
            <button class="modal-close" onclick="document.getElementById('modalTambah').classList.remove('show')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('superadmin.lisensi.store') }}" method="POST">
            @csrf
            <div class="modal-bd">
                <div class="form-group">
                    <label class="form-lbl">Pengguna (Admin Sekolah)</label>
                    <select name="id_pengguna" required class="form-ctrl">
                        <option value="">— Pilih Pengguna —</option>
                        @foreach(\App\Models\Pengguna::where('jenis_pengguna', 'admin_sekolah_luar')->orderBy('nama_pengguna')->get() as $p)
                            <option value="{{ $p->id_pengguna }}">{{ $p->nama_pengguna }} — {{ $p->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-lbl">Tipe Lisensi</label>
                    <select name="tipe_lisensi" required class="form-ctrl">
                        <option value="trial">Trial (30 hari)</option>
                        <option value="tahunan">Tahunan (1 tahun)</option>
                        <option value="2tahun">2 Tahun</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-lbl">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ date('Y-m-d') }}" required class="form-ctrl">
                </div>
            </div>
            <div style="padding:0 22px 4px;">
                <div style="padding:10px 14px;background:#FEF3C7;border:1px solid #FDE68A;border-radius:10px;font-size:.75rem;color:#92400E;margin-bottom:14px;">
                    <i class="fas fa-info-circle" style="margin-right:5px;"></i>
                    Notifikasi WhatsApp akan dikirim otomatis ke admin sekolah setelah lisensi dibuat.
                </div>
            </div>
            <div class="modal-ft">
                <button type="submit" class="btn-save">
                    <i class="fas fa-paper-plane"></i> Simpan & Kirim WA
                </button>
                <button type="button" class="btn-cancel"
                        onclick="document.getElementById('modalTambah').classList.remove('show')">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function(){
    const search  = document.getElementById('searchInput');
    const fStatus = document.getElementById('filterStatus');
    const fTipe   = document.getElementById('filterTipe');
    const fLimit  = document.getElementById('limitData');
    const body    = document.getElementById('tblBody');
    const info    = document.getElementById('pagInfo');
    const nav     = document.getElementById('pagNav');
    let page = 1, rows = [];

    [search, fStatus, fTipe, fLimit].forEach(el => {
        if (!el) return;
        el.addEventListener(el.tagName === 'INPUT' ? 'input' : 'change', () => { page = 1; run(); });
    });

    function run() {
        const q    = search.value.toLowerCase().trim();
        const st   = fStatus.value;
        const tp   = fTipe.value;
        const lim  = +fLimit.value;
        const all  = [...body.querySelectorAll('tr[data-search]')];

        rows = all.filter(r =>
            (!q  || r.dataset.search.includes(q)) &&
            (!st || r.dataset.status === st) &&
            (!tp || r.dataset.tipe === tp)
        );

        all.forEach(r => r.style.display = 'none');
        const empty = document.getElementById('emptyRow');

        if (!rows.length) {
            if (empty) empty.style.display = '';
            nav.innerHTML = '';
            info.textContent = 'Tidak ada data yang cocok';
            return;
        }
        if (empty) empty.style.display = 'none';

        const pages = Math.ceil(rows.length / lim);
        if (page > pages) page = pages;
        const s = (page - 1) * lim, e = Math.min(s + lim, rows.length);

        rows.forEach((r, i) => {
            if (i >= s && i < e) {
                r.style.display = '';
                const n = r.querySelector('.row-num');
                if (n) n.textContent = i + 1;
            }
        });

        info.textContent = `Menampilkan ${s + 1}–${e} dari ${rows.length} data`;
        renderPag(pages);
    }

    function renderPag(total) {
        nav.innerHTML = '';
        if (total <= 1) return;
        const mk = (html, p, dis, act) => {
            const b = document.createElement('button');
            b.className = 'm-pag-btn' + (dis ? ' disabled' : '') + (act ? ' active' : '');
            b.innerHTML = html;
            if (!dis && !act) b.onclick = () => { page = p; run(); };
            return b;
        };
        nav.appendChild(mk('<i class="fas fa-chevron-left"></i>', page - 1, page === 1, false));
        let s = Math.max(1, page - 2), e = Math.min(total, s + 4);
        if (e - s < 4) s = Math.max(1, e - 4);
        for (let i = s; i <= e; i++) nav.appendChild(mk(i, i, false, i === page));
        nav.appendChild(mk('<i class="fas fa-chevron-right"></i>', page + 1, page === total, false));
    }

    run();
})();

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