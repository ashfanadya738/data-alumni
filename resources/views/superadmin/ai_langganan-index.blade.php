@extends('layouts.app')
@section('title', 'Manajemen Langganan AI')
@section('page-title', 'Langganan AI')
@section('breadcrumb', 'Superadmin / Langganan AI')

@section('content')
<style>
    :root {
        --c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;
        --c3:#B08060;--c4:#856040;--c5:#4A3020;--muted:#907060;
    }

    .ai-page { display:flex; flex-direction:column; gap:20px; }

    /* STATS */
    .ai-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; }
    @media(max-width:900px){ .ai-stats{ grid-template-columns:repeat(2,1fr); } }
    @media(max-width:500px){ .ai-stats{ grid-template-columns:1fr; } }

    .ai-stat {
        background:#fff; border-radius:14px; padding:18px 20px;
        border:1px solid rgba(212,184,150,.2);
        box-shadow:0 2px 10px rgba(74,48,32,.05);
        border-left:4px solid;
    }
    .ai-stat.s-pending { border-left-color:#F59E0B; }
    .ai-stat.s-aktif   { border-left-color:#059669; }
    .ai-stat.s-expired { border-left-color:#DC2626; }
    .ai-stat.s-total   { border-left-color:var(--c3); }

    .ai-stat-lbl { font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); margin-bottom:6px; }
    .ai-stat-val { font-family:'Cormorant Garamond',serif; font-size:2rem; font-weight:600; color:var(--c5); line-height:1; }

    /* CARD */
    .card {
        background:#fff; border-radius:16px;
        border:1px solid rgba(212,184,150,.2);
        box-shadow:0 2px 12px rgba(74,48,32,.06);
        overflow:hidden;
    }
    .card-head {
        padding:16px 22px; border-bottom:1px solid rgba(212,184,150,.2);
        display:flex; align-items:center; justify-content:space-between;
        background:var(--c0); flex-wrap:wrap; gap:10px;
    }
    .card-head-title {
        font-family:'Cormorant Garamond',serif;
        font-size:1.05rem; font-weight:600; color:var(--c5);
        display:flex; align-items:center; gap:8px;
    }

    /* FILTER */
    .filter-wrap { display:flex; gap:8px; flex-wrap:wrap; }
    .filter-btn {
        padding:6px 14px; border-radius:50px; font-size:.75rem; font-weight:600;
        border:1px solid rgba(212,184,150,.4); background:#fff; color:var(--muted);
        cursor:pointer; transition:all .2s; text-decoration:none; display:inline-flex; align-items:center; gap:5px;
    }
    .filter-btn:hover, .filter-btn.active { background:var(--c4); color:#fff; border-color:var(--c4); }
    .filter-btn.f-pending.active  { background:#D97706; border-color:#D97706; }
    .filter-btn.f-aktif.active    { background:#059669; border-color:#059669; }
    .filter-btn.f-expired.active  { background:#DC2626; border-color:#DC2626; }

    /* TABLE */
    .ai-table { width:100%; border-collapse:collapse; }
    .ai-table thead th {
        padding:.65rem 1rem; text-align:left;
        font-size:.67rem; font-weight:700; color:var(--muted);
        text-transform:uppercase; letter-spacing:.05em;
        background:var(--c0); border-bottom:1px solid rgba(212,184,150,.2);
        white-space:nowrap;
    }
    .ai-table tbody td {
        padding:.85rem 1rem; font-size:.82rem; color:var(--c5);
        border-bottom:1px solid rgba(212,184,150,.08);
        vertical-align:middle;
    }
    .ai-table tbody tr:last-child td { border-bottom:none; }
    .ai-table tbody tr:hover td { background:var(--c0); }

    /* BADGE STATUS */
    .badge-status {
        display:inline-flex; align-items:center; gap:4px;
        padding:3px 10px; border-radius:50px; font-size:.68rem; font-weight:700;
    }
    .badge-status.pending  { background:#FEF3C7; color:#92400E; }
    .badge-status.aktif    { background:#D1FAE5; color:#065F46; }
    .badge-status.trial    { background:rgba(133,96,64,.1); color:var(--c4); }
    .badge-status.expired  { background:#FEE2E2; color:#991B1B; }
    .badge-status.ditolak  { background:#F3F4F6; color:#6B7280; }

    /* BADGE PAKET */
    .badge-paket {
        display:inline-flex; align-items:center;
        padding:2px 8px; border-radius:50px; font-size:.67rem; font-weight:600;
        background:var(--c1); color:var(--c4);
    }

    /* PROGRESS MINI */
    .progress-mini { height:4px; background:rgba(212,184,150,.25); border-radius:4px; width:80px; overflow:hidden; margin-top:4px; }
    .progress-mini-fill { height:100%; border-radius:4px; }

    /* ACTION BUTTONS */
    .btn-acc {
        display:inline-flex; align-items:center; gap:5px;
        padding:6px 14px; border-radius:50px; font-size:.75rem; font-weight:600;
        background:#059669; color:#fff; border:none; cursor:pointer; transition:opacity .2s;
    }
    .btn-acc:hover { opacity:.85; }
    .btn-reject {
        display:inline-flex; align-items:center; gap:5px;
        padding:6px 14px; border-radius:50px; font-size:.75rem; font-weight:600;
        background:#fff; color:#DC2626; border:1px solid #FCA5A5; cursor:pointer; transition:all .2s;
    }
    .btn-reject:hover { background:#FEE2E2; }
    .btn-bukti {
        display:inline-flex; align-items:center; gap:5px;
        padding:5px 12px; border-radius:50px; font-size:.72rem; font-weight:600;
        background:var(--c0); color:var(--c4); border:1px solid var(--c2); text-decoration:none; transition:background .2s;
    }
    .btn-bukti:hover { background:var(--c1); }

    /* MODAL REJECT */
    .modal-overlay {
        display:none; position:fixed; inset:0;
        background:rgba(0,0,0,.45); z-index:9999;
        align-items:center; justify-content:center; padding:16px;
    }
    .modal-box {
        background:#fff; border-radius:18px; width:100%; max-width:420px;
        box-shadow:0 20px 60px rgba(0,0,0,.2); overflow:hidden;
    }
    .modal-box-head {
        padding:18px 22px 14px;
        background:linear-gradient(135deg,#991B1B,#DC2626);
    }
    .modal-box-head h3 { color:#fff; font-size:1rem; font-weight:600; margin-bottom:2px; }
    .modal-box-head p  { color:rgba(255,255,255,.65); font-size:.75rem; }
    .modal-box-body { padding:20px 22px; }
    .modal-box-foot { padding:12px 22px 18px; display:flex; gap:10px; }

    .form-label { font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:var(--muted); margin-bottom:6px; display:block; }
    .form-textarea {
        width:100%; border:1px solid rgba(212,184,150,.4); border-radius:10px;
        padding:10px 12px; font-size:.82rem; color:var(--c5); resize:vertical;
        font-family:inherit; outline:none; transition:border-color .2s;
    }
    .form-textarea:focus { border-color:var(--c3); }

    .btn-cancel-modal {
        flex:1; padding:10px; border-radius:50px;
        border:1px solid rgba(212,184,150,.4); background:#fff;
        color:var(--muted); cursor:pointer; font-size:.82rem; font-weight:600;
    }
    .btn-reject-confirm {
        flex:2; padding:10px; border-radius:50px;
        background:#DC2626; color:#fff; border:none;
        cursor:pointer; font-size:.82rem; font-weight:600; transition:opacity .2s;
    }
    .btn-reject-confirm:hover { opacity:.88; }

    .empty-state { text-align:center; padding:40px 20px; }
    .empty-state i { font-size:2rem; color:var(--c2); display:block; margin-bottom:8px; }
    .empty-state p { font-size:.82rem; color:var(--muted); margin:0; }
</style>

<div class="ai-page">

    {{-- ALERT --}}
    @if(session('success'))
    <div style="background:#D1FAE5;border:1px solid #6EE7B7;border-radius:12px;padding:14px 18px;display:flex;align-items:center;gap:10px;font-size:.85rem;color:#065F46;font-weight:500;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:12px;padding:14px 18px;display:flex;align-items:center;gap:10px;font-size:.85rem;color:#991B1B;font-weight:500;">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    {{-- STATS --}}
    <div class="ai-stats">
        <div class="ai-stat s-pending">
            <div class="ai-stat-lbl">⏳ Pending</div>
            <div class="ai-stat-val">{{ $stats['pending'] }}</div>
        </div>
        <div class="ai-stat s-aktif">
            <div class="ai-stat-lbl">✔ Aktif</div>
            <div class="ai-stat-val">{{ $stats['aktif'] }}</div>
        </div>
        <div class="ai-stat s-expired">
            <div class="ai-stat-lbl">✕ Expired</div>
            <div class="ai-stat-val">{{ $stats['expired'] }}</div>
        </div>
        <div class="ai-stat s-total">
            <div class="ai-stat-lbl">∑ Total</div>
            <div class="ai-stat-val">{{ $stats['total'] }}</div>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card">
        <div class="card-head">
            <span class="card-head-title">
                <i class="fas fa-robot" style="color:var(--c3);"></i>
                Daftar Langganan AI
            </span>
            {{-- FILTER --}}
            <div class="filter-wrap">
                <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}"
                   class="filter-btn {{ !request('status') ? 'active' : '' }}">
                   Semua
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}"
                   class="filter-btn f-pending {{ request('status') === 'pending' ? 'active' : '' }}">
                   ⏳ Pending
                   @if($stats['pending'] > 0)
                   <span style="background:#DC2626;color:#fff;border-radius:50%;width:16px;height:16px;display:inline-flex;align-items:center;justify-content:center;font-size:.6rem;">
                       {{ $stats['pending'] }}
                   </span>
                   @endif
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'aktif']) }}"
                   class="filter-btn f-aktif {{ request('status') === 'aktif' ? 'active' : '' }}">
                   ✔ Aktif
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'expired']) }}"
                   class="filter-btn f-expired {{ request('status') === 'expired' ? 'active' : '' }}">
                   ✕ Expired
                </a>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="ai-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Sekolah</th>
                        <th>Admin</th>
                        <th>Paket</th>
                        <th>Status</th>
                        <th>Periode</th>
                        <th>Sisa</th>
                        <th>Bukti TF</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($langgananList as $i => $item)
                    <tr>
                        <td style="color:var(--muted);font-size:.75rem;">
                            {{ $langgananList->firstItem() + $i }}
                        </td>

                        {{-- SEKOLAH --}}
                        <td>
                            <div style="font-weight:600;font-size:.82rem;color:var(--c5);">
                                {{ $item->sekolah->nama_sekolah ?? '-' }}
                            </div>
                            <div style="font-size:.7rem;color:var(--muted);">
                                {{ $item->sekolah->npsn_sekolah ?? '' }}
                            </div>
                        </td>

                        {{-- ADMIN --}}
                        <td>
                            <div style="font-size:.82rem;font-weight:500;">{{ $item->pengguna->nama_pengguna ?? '-' }}</div>
                            <div style="font-size:.7rem;color:var(--muted);">{{ $item->pengguna->email ?? '' }}</div>
                        </td>

                        {{-- PAKET --}}
                        <td>
                            <span class="badge-paket">{{ $item->labelPaket() }}</span>
                        </td>

                        {{-- STATUS --}}
                        <td>
                            <span class="badge-status {{ $item->status }}">
                                @if($item->status === 'pending')  ⏳
                                @elseif($item->status === 'aktif') ✔
                                @elseif($item->status === 'trial') ◉
                                @elseif($item->status === 'expired') ✕
                                @else —
                                @endif
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        {{-- PERIODE --}}
                        <td style="font-size:.78rem;">
                            @if($item->tanggal_mulai && $item->tanggal_expired)
                                <div>{{ $item->tanggal_mulai->format('d/m/Y') }}</div>
                                <div style="color:var(--muted);">s/d {{ $item->tanggal_expired->format('d/m/Y') }}</div>
                            @elseif($item->status === 'pending')
                                <span style="color:var(--muted);font-size:.75rem;">— menunggu ACC —</span>
                            @else
                                <span style="color:var(--muted);">-</span>
                            @endif
                        </td>

                        {{-- SISA HARI --}}
                        <td>
                            @if(in_array($item->status, ['aktif','trial']) && $item->tanggal_expired)
                                @php
                                    $sisa   = $item->sisaHari();
                                    $persen = $item->persenSisa();
                                    $warna  = $persen > 50 ? '#059669' : ($persen > 20 ? '#D97706' : '#DC2626');
                                @endphp
                                <div style="font-weight:600;color:{{ $warna }};">{{ $sisa }} hari</div>
                                <div class="progress-mini">
                                    <div class="progress-mini-fill" style="width:{{ $persen }}%;background:{{ $warna }};"></div>
                                </div>
                            @else
                                <span style="color:var(--muted);font-size:.75rem;">-</span>
                            @endif
                        </td>

                        {{-- BUKTI TF --}}
                        <td>
                            @if($item->bukti_transfer)
                                <a href="{{ Storage::url($item->bukti_transfer) }}"
                                   target="_blank" class="btn-bukti">
                                    <i class="fas fa-file-image" style="font-size:.65rem;"></i> Lihat
                                </a>
                            @else
                                <span style="color:var(--muted);font-size:.75rem;">-</span>
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td>
                            @if($item->status === 'pending')
                            <div style="display:flex;gap:6px;align-items:center;">
                                {{-- ACC --}}
                                <form action="{{ route('ai_langganan.acc', $item->id_ai_langganan) }}"
                                      method="POST"
                                      onsubmit="return confirm('ACC langganan AI untuk {{ addslashes($item->sekolah->nama_sekolah ?? '') }}?')">
                                    @csrf
                                    <button type="submit" class="btn-acc">
                                        <i class="fas fa-check" style="font-size:.65rem;"></i> ACC
                                    </button>
                                </form>

                                {{-- REJECT --}}
                                <button class="btn-reject"
                                        onclick="openReject({{ $item->id_ai_langganan }}, '{{ addslashes($item->sekolah->nama_sekolah ?? '') }}')">
                                    <i class="fas fa-times" style="font-size:.65rem;"></i> Reject
                                </button>
                            </div>
                            @elseif($item->status === 'ditolak')
                                @if($item->catatan_superadmin)
                                <span style="font-size:.72rem;color:#DC2626;" title="{{ $item->catatan_superadmin }}">
                                    <i class="fas fa-info-circle"></i> Ditolak
                                </span>
                                @else
                                <span style="font-size:.72rem;color:var(--muted);">Ditolak</span>
                                @endif
                            @else
                                <span style="font-size:.75rem;color:var(--muted);">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="fas fa-robot"></i>
                                <p>Belum ada data langganan AI</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($langgananList->hasPages())
        <div style="padding:14px 22px;border-top:1px solid rgba(212,184,150,.15);background:var(--c0);">
            {{ $langgananList->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

{{-- MODAL REJECT --}}
<div class="modal-overlay" id="modalReject">
    <div class="modal-box">
        <div class="modal-box-head">
            <h3><i class="fas fa-times-circle"></i> Tolak Permintaan Langganan</h3>
            <p id="rejectSekolahLabel">—</p>
        </div>
        <div class="modal-box-body">
            <form id="formReject" method="POST">
                @csrf
                <label class="form-label">Alasan Penolakan <span style="color:var(--muted);font-weight:400;">(opsional)</span></label>
                <textarea name="catatan" class="form-textarea" rows="3"
                          placeholder="cth: Bukti transfer tidak terbaca / nominal tidak sesuai..."></textarea>
            </form>
        </div>
        <div class="modal-box-foot">
            <button type="button" class="btn-cancel-modal" onclick="closeReject()">Batal</button>
            <button type="button" class="btn-reject-confirm" onclick="submitReject()">
                <i class="fas fa-times"></i> Tolak Permintaan
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openReject(id, namaSekolah) {
    document.getElementById('rejectSekolahLabel').textContent = namaSekolah;
    document.getElementById('formReject').action = '/ai-langganan/' + id + '/reject';
    document.getElementById('modalReject').style.display = 'flex';
}

function closeReject() {
    document.getElementById('modalReject').style.display = 'none';
}

function submitReject() {
    document.getElementById('formReject').submit();
}

// Tutup modal kalau klik backdrop
document.getElementById('modalReject').addEventListener('click', function(e) {
    if (e.target === this) closeReject();
});
</script>
@endpush

@endsection