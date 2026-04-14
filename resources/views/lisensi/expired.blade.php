{{-- resources/views/lisensi/expired.blade.php --}}
@extends('layouts.app')

@section('title', 'Lisensi Berakhir')

@section('content')
<style>
:root {
    --primary: #1B3F8B;
    --primary-light: #EEF2FB;
    --danger-light: #FEF2F2;
    --danger-border: #FECACA;
    --danger-text: #991B1B;
    --border: #E5E7EB;
    --muted: #6B7280;
    --text: #111827;
    --surface: #F9FAFB;
    --white: #FFFFFF;
}
.exp-wrap {
    min-height: 80vh;
    display: flex; align-items: center; justify-content: center;
    padding: 48px 16px;
}
.exp-inner {
    max-width: 480px;
    width: 100%;
    text-align: center;
}
.exp-icon-wrap {
    width: 72px; height: 72px;
    border-radius: 50%;
    background: var(--danger-light);
    border: 1px solid var(--danger-border);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    font-size: 1.8rem;
}
.exp-title {
    font-size: 1.4rem; font-weight: 700; color: var(--text); margin-bottom: 8px;
}
.exp-sub {
    font-size: .88rem; color: var(--muted); line-height: 1.65; margin-bottom: 28px;
}

/* Card */
.card {
    background: var(--white);
    border-radius: 16px;
    border: 1px solid var(--border);
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,.05);
    margin-bottom: 14px;
    text-align: left;
}
.card-header {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
    font-size: .9rem; font-weight: 700; color: var(--text);
}
.card-body { padding: 18px 22px; }

.info-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 9px 0;
    border-bottom: 1px solid #F3F4F6;
    font-size: .84rem;
}
.info-row:last-child { border-bottom: none; padding-bottom: 0; }
.info-row:first-child { padding-top: 0; }
.info-label { color: var(--muted); }
.info-value { font-weight: 600; color: var(--text); }
.info-value.mono { font-family: ui-monospace, monospace; font-size: .82rem; }
.info-value.danger { color: var(--danger-text); }

.badge { display: inline-flex; padding: 3px 11px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
.badge-danger { background: var(--danger-light); color: var(--danger-text); }

/* Cara perpanjang */
.how-box {
    background: var(--primary-light);
    border: 1px solid #BFDBFE;
    border-radius: 14px;
    padding: 18px 20px;
    text-align: left;
    margin-bottom: 14px;
}
.how-box h3 { font-size: .88rem; font-weight: 700; color: var(--primary); margin: 0 0 12px; }
.how-box ol { margin: 0; padding-left: 18px; }
.how-box li {
    font-size: .82rem; color: #1E40AF;
    line-height: 1.55; margin-bottom: 6px;
}
.how-box li:last-child { margin-bottom: 0; }
.how-box li strong { font-family: ui-monospace, monospace; font-size: .78rem; }

/* Buttons */
.btn-primary {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 13px;
    background: var(--primary); color: #fff;
    border: none; border-radius: 10px;
    font-size: .88rem; font-weight: 600;
    text-decoration: none; cursor: pointer;
    transition: all .2s; margin-bottom: 10px;
}
.btn-primary:hover { background: #2349A8; transform: translateY(-1px); box-shadow: 0 6px 18px rgba(27,63,139,.22); }

.btn-outline {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 13px;
    background: var(--white); color: var(--text);
    border: 1.5px solid var(--border); border-radius: 10px;
    font-size: .88rem; font-weight: 600;
    text-decoration: none; cursor: pointer;
    transition: all .2s; margin-bottom: 10px;
}
.btn-outline:hover { background: var(--surface); }

.logout-link { font-size: .8rem; color: var(--muted); background: none; border: none; cursor: pointer; margin-top: 10px; }
.logout-link:hover { color: var(--text); }
</style>

<div class="exp-wrap">
    <div class="exp-inner">

        {{-- Icon --}}
        <div class="exp-icon-wrap">⏰</div>
        <h1 class="exp-title">Lisensi Telah Berakhir</h1>
        <p class="exp-sub">Masa aktif lisensi Anda sudah habis. Fitur sistem tidak dapat digunakan sementara hingga lisensi diperpanjang.</p>

        {{-- Detail Lisensi --}}
        @if($lisensi)
        <div class="card">
            <div class="card-header">Detail Lisensi</div>
            <div class="card-body">
                <div class="info-row">
                    <span class="info-label">Kode Lisensi</span>
                    <span class="info-value mono">{{ $lisensi->kode_lisensi }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tipe</span>
                    <span class="info-value" style="text-transform:capitalize;">{{ $lisensi->tipe_lisensi }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Mulai</span>
                    <span class="info-value">{{ $lisensi->tanggal_mulai->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Expired</span>
                    <span class="info-value danger">{{ $lisensi->tanggal_expired->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="badge badge-danger">Expired</span>
                </div>
            </div>
        </div>
        @endif

        {{-- Cara perpanjang --}}
        <div class="how-box">
            <h3><i class="fas fa-list-ol" style="margin-right:6px;"></i>Cara Perpanjang Lisensi</h3>
            <ol>
                <li>Hubungi administrator sistem melalui email atau WhatsApp</li>
                <li>Sertakan kode lisensi Anda: <strong>{{ $lisensi->kode_lisensi ?? '-' }}</strong></li>
                <li>Setelah diperpanjang, Anda akan menerima kode lisensi baru via email</li>
                <li>Masukkan kode baru di halaman aktivasi</li>
            </ol>
        </div>

        {{-- CTA --}}
        <a href="{{ route('lisensi.aktivasi') }}" class="btn-primary">
            <i class="fas fa-key"></i> Masukkan Kode Lisensi Baru
        </a>
        <a href="mailto:admin@sistemalumni.id?subject=Perpanjang Lisensi - {{ $lisensi->kode_lisensi ?? '' }}"
           class="btn-outline">
            <i class="fas fa-envelope"></i> Hubungi Administrator
        </a>

        {{-- Logout --}}
        <div style="margin-top:8px;">
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="logout-link">Logout</button>
            </form>
        </div>

    </div>
</div>
@endsection