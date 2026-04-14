{{-- resources/views/lisensi/request-index.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Request Perpanjang')
@section('breadcrumb', 'Request Perpanjang')

@section('content')
<style>
:root {
    --primary: #1B3F8B;
    --primary-light: #EEF2FB;
    --success-light: #ECFDF5;
    --success-text: #166534;
    --success-border: #A7F3D0;
    --danger-light: #FEF2F2;
    --danger-text: #991B1B;
    --danger-border: #FECACA;
    --warning-light: #FFFBEB;
    --warning-border: #FDE68A;
    --warning-text: #92400E;
    --border: #E5E7EB;
    --muted: #6B7280;
    --text: #111827;
    --surface: #F9FAFB;
    --white: #FFFFFF;
}
.stat-grid {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 22px;
}
.stat-card {
    background: var(--white); border-radius: 14px; border: 1px solid var(--border);
    padding: 18px 20px; display: flex; align-items: center; gap: 14px;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.stat-icon {
    width: 46px; height: 46px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;
}
.stat-num { font-size: 1.55rem; font-weight: 700; color: var(--text); line-height: 1; }
.stat-lbl { font-size: .75rem; color: var(--muted); margin-top: 3px; }

.table-card {
    background: var(--white); border-radius: 14px; border: 1px solid var(--border);
    box-shadow: 0 2px 8px rgba(0,0,0,.04); overflow: hidden;
}
table { width: 100%; border-collapse: collapse; font-size: .84rem; }
thead tr { background: var(--surface); border-bottom: 1px solid var(--border); }
th { padding: 12px 16px; text-align: left; font-size: .72rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; }
td { padding: 13px 16px; }
tbody tr { border-bottom: 1px solid #F3F4F6; transition: background .1s; }
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: #FAFBFC; }

.user-name { font-weight: 600; color: var(--text); }
.user-sub  { font-size: .75rem; color: #9CA3AF; margin-top: 2px; }
.code-mono { font-family: ui-monospace, monospace; font-weight: 600; font-size: .78rem; color: #374151; }

.badge { display: inline-flex; padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
.badge-yellow  { background: #FEF9C3; color: #854D0E; }
.badge-blue    { background: #DBEAFE; color: #1E40AF; }
.badge-indigo  { background: #EDE9FE; color: #5B21B6; }
.badge-danger  { background: var(--danger-light); color: var(--danger-text); }
.badge-success { background: var(--success-light); color: var(--success-text); }
.badge-gray    { background: #F3F4F6; color: var(--muted); }
.badge-paket-1 { background: #DBEAFE; color: #1D4ED8; }
.badge-paket-2 { background: #E0E7FF; color: #4338CA; }

.btn-detail {
    background: var(--primary-light); color: var(--primary);
    padding: 6px 14px; border-radius: 7px; font-size: .78rem; font-weight: 500;
    text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
    transition: background .15s;
}
.btn-detail:hover { background: #D8E4F8; }
.empty-state { text-align: center; padding: 48px; color: #9CA3AF; }
.empty-state i { font-size: 2rem; color: #E5E7EB; display: block; margin-bottom: 8px; }
.pagination-wrap { padding: 12px 16px; border-top: 1px solid var(--border); }
</style>

<div style="padding:24px;">

    @if(session('success'))
    <div style="background:var(--success-light);border:1px solid var(--success-border);color:var(--success-text);padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:.84rem;display:flex;align-items:center;gap:8px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text);margin:0 0 3px;">Request Perpanjang Lisensi</h1>
            <p style="font-size:.82rem;color:var(--muted);margin:0;">Kelola semua permintaan perpanjang dari admin sekolah</p>
        </div>
        <a href="{{ route('superadmin.lisensi.index') }}"
           style="background:var(--surface);color:var(--text);padding:9px 16px;border-radius:9px;font-size:.84rem;text-decoration:none;border:1.5px solid var(--border);display:flex;align-items:center;gap:6px;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Statistik --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background:#FEF9C3;"><i class="fas fa-clock" style="color:#CA8A04;"></i></div>
            <div>
                <div class="stat-num">{{ $stats['pending'] }}</div>
                <div class="stat-lbl">Pending</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#DBEAFE;"><i class="fas fa-file-upload" style="color:#2563EB;"></i></div>
            <div>
                <div class="stat-num">{{ $stats['bukti_dikirim'] }}</div>
                <div class="stat-lbl">Bukti Dikirim</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--success-light);"><i class="fas fa-check-circle" style="color:#16A34A;"></i></div>
            <div>
                <div class="stat-num">{{ $stats['lunas'] }}</div>
                <div class="stat-lbl">Lunas</div>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Sekolah / Admin</th>
                    <th>Kode Lisensi</th>
                    <th>Paket</th>
                    <th>Tgl Request</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $r)
                <tr>
                    <td>
                        <div class="user-name">{{ $r->pengguna->sekolah->nama_sekolah ?? '-' }}</div>
                        <div class="user-sub">{{ $r->pengguna->nama_pengguna ?? '' }}</div>
                    </td>
                    <td><span class="code-mono">{{ $r->lisensi->kode_lisensi ?? '-' }}</span></td>
                    <td>
                        <span class="badge {{ $r->tipe_request === 'tahunan' ? 'badge-paket-1' : 'badge-paket-2' }}">
                            {{ $r->tipe_request === 'tahunan' ? '1 Tahun' : '2 Tahun' }}
                        </span>
                    </td>
                    <td style="color:var(--muted);font-size:.78rem;">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @php $sb = match($r->status_request) {
                            'pending'             => 'badge-yellow',
                            'menunggu_pembayaran' => 'badge-blue',
                            'bukti_dikirim'       => 'badge-indigo',
                            'bukti_ditolak'       => 'badge-danger',
                            'lunas'               => 'badge-success',
                            'ditolak'             => 'badge-gray',
                            default               => 'badge-gray',
                        }; @endphp
                        <span class="badge {{ $sb }}">{{ $r->labelStatus() }}</span>
                    </td>
                    <td>
                        <a href="{{ route('superadmin.lisensi.request.detail', $r->id_request) }}" class="btn-detail">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            Belum ada request perpanjang
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-wrap">{{ $requests->links() }}</div>
    </div>

</div>
@endsection