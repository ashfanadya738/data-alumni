{{-- resources/views/lisensi/aktivasi.blade.php --}}
@extends('layouts.app')

@section('title', 'Aktivasi Lisensi')
@section('page-title', 'Aktivasi Lisensi')
@section('breadcrumb', 'Aktivasi Lisensi')

@section('content')
<style>
:root {
    --primary: #1B3F8B;
    --primary-light: #EEF2FB;
    --primary-mid: #3B62C4;
    --success: #065F46;
    --success-light: #ECFDF5;
    --success-border: #A7F3D0;
    --danger: #991B1B;
    --danger-light: #FEF2F2;
    --danger-border: #FECACA;
    --warning-light: #FFFBEB;
    --warning-border: #FDE68A;
    --warning-text: #92400E;
    --muted: #6B7280;
    --border: #E5E7EB;
    --text: #111827;
    --white: #FFFFFF;
    --surface: #F9FAFB;
}

.akt-wrap {
    max-width: 480px;
    margin: 0 auto;
    padding: 24px 0 48px;
}

/* CARD */
.akt-card {
    background: var(--white);
    border-radius: 16px;
    border: 1px solid var(--border);
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,.06);
}

/* HEADER */
.akt-header {
    background: var(--primary);
    padding: 28px 32px;
    text-align: center;
}
.akt-header-icon {
    width: 56px; height: 56px;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    border: 1.5px solid rgba(255,255,255,.25);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 14px;
    font-size: 1.4rem;
}
.akt-header-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 4px;
}
.akt-header-sub {
    font-size: .78rem;
    color: rgba(255,255,255,.65);
    margin: 0;
}

/* BODY */
.akt-body { padding: 28px 32px; }

/* ALERTS */
.akt-alert {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 12px 14px;
    border-radius: 10px;
    margin-bottom: 16px;
    font-size: .82rem;
    line-height: 1.5;
    font-weight: 500;
}
.akt-alert i { flex-shrink: 0; margin-top: 1px; }
.alert-success { background: var(--success-light); border: 1px solid var(--success-border); color: var(--success); }
.alert-info    { background: var(--primary-light);  border: 1px solid #BFDBFE; color: var(--primary); }
.alert-warning { background: var(--warning-light);  border: 1px solid var(--warning-border); color: var(--warning-text); }
.alert-danger  { background: var(--danger-light);   border: 1px solid var(--danger-border);  color: var(--danger); }

/* STATUS BOX */
.status-box {
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 22px;
    display: flex; align-items: center; gap: 14px;
}
.status-box.expired  { background: var(--danger-light);  border: 1px solid var(--danger-border); }
.status-box.aktif    { background: var(--success-light); border: 1px solid var(--success-border); }
.status-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: .95rem; flex-shrink: 0;
}
.status-box.expired .status-icon { background: rgba(220,38,38,.1); color: #DC2626; }
.status-box.aktif   .status-icon { background: rgba(6,95,70,.1);   color: #065F46; }
.status-title { font-size: .82rem; font-weight: 700; margin-bottom: 3px; }
.status-box.expired .status-title { color: #9B1C1C; }
.status-box.aktif   .status-title { color: #065F46; }
.status-sub { font-size: .72rem; font-family: ui-monospace, monospace; }
.status-box.expired .status-sub { color: #B91C1C; }
.status-box.aktif   .status-sub { color: #047857; }
.status-hari { margin-left: auto; text-align: center; flex-shrink: 0; }
.status-hari-num { font-size: 1.8rem; font-weight: 800; color: #065F46; line-height: 1; }
.status-hari-lbl { font-size: .6rem; color: #047857; text-transform: uppercase; letter-spacing: .05em; }

/* FORM */
.form-group { margin-bottom: 20px; }
.form-label {
    display: block;
    font-size: .75rem;
    font-weight: 600;
    color: var(--text);
    text-transform: uppercase;
    letter-spacing: .06em;
    margin-bottom: 8px;
}
.input-wrap { position: relative; }
.input-icon {
    position: absolute; left: 14px; top: 50%;
    transform: translateY(-50%);
    color: #9CA3AF; font-size: .9rem; pointer-events: none;
}
.form-input {
    width: 100%;
    padding: 13px 14px 13px 42px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 1rem;
    font-family: ui-monospace, monospace;
    font-weight: 700;
    color: var(--text);
    background: var(--surface);
    letter-spacing: .15em;
    text-align: center;
    transition: all .2s;
    text-transform: uppercase;
    box-sizing: border-box;
}
.form-input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(27,63,139,.12);
    background: var(--white);
}
.form-input.is-error { border-color: #DC2626; background: var(--danger-light); }
.form-error { font-size: .75rem; color: #DC2626; margin-top: 6px; display: flex; align-items: center; gap: 4px; }
.form-hint  { font-size: .72rem; color: var(--muted); margin-top: 6px; display: flex; align-items: center; gap: 5px; }

/* BUTTON */
.btn-primary {
    width: 100%;
    padding: 13px;
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: .9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-primary:hover { background: var(--primary-mid); transform: translateY(-1px); box-shadow: 0 6px 18px rgba(27,63,139,.25); }
.btn-primary:active { transform: translateY(0); }

/* FOOTER */
.akt-footer {
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
}
.footer-info { font-size: .75rem; color: var(--muted); display: flex; align-items: center; gap: 5px; }
.footer-info a { color: var(--primary); text-decoration: none; font-weight: 600; }
.footer-info a:hover { text-decoration: underline; }
.btn-logout {
    background: none;
    border: 1px solid var(--border);
    padding: 6px 14px;
    border-radius: 50px;
    font-size: .75rem;
    color: var(--muted);
    cursor: pointer;
    transition: all .2s;
    display: flex; align-items: center; gap: 6px;
}
.btn-logout:hover { background: var(--surface); color: var(--text); }
</style>

<div class="akt-wrap">
    <div class="akt-card">

        {{-- Header --}}
        <div class="akt-header">
            <div class="akt-header-icon">🔑</div>
            <div class="akt-header-title">Aktivasi Lisensi</div>
            <p class="akt-header-sub">Masukkan kode lisensi yang dikirim ke email Anda</p>
        </div>

        {{-- Body --}}
        <div class="akt-body">

            {{-- Alerts --}}
            @if(session('success'))
            <div class="akt-alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('info'))
            <div class="akt-alert alert-info">
                <i class="fas fa-info-circle"></i>
                <span>{{ session('info') }}</span>
            </div>
            @endif

            @if(session('warning'))
            <div class="akt-alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <span>{{ session('warning') }}</span>
            </div>
            @endif

            {{-- Status Lisensi --}}
            @if(isset($lisensi) && $lisensi)
                @if($lisensi->status_lisensi === 'expired')
                <div class="status-box expired">
                    <div class="status-icon"><i class="fas fa-times-circle"></i></div>
                    <div>
                        <div class="status-title">Lisensi Sebelumnya Sudah Expired</div>
                        <div class="status-sub">{{ $lisensi->kode_lisensi }} — Expired {{ $lisensi->tanggal_expired->format('d/m/Y') }}</div>
                    </div>
                </div>
                @elseif($lisensi->isAktif())
                <div class="status-box aktif">
                    <div class="status-icon"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <div class="status-title">Lisensi Aktif</div>
                        <div class="status-sub">{{ $lisensi->kode_lisensi }} — s/d {{ $lisensi->tanggal_expired->format('d/m/Y') }}</div>
                    </div>
                    <div class="status-hari">
                        <div class="status-hari-num">{{ $lisensi->sisaHari() }}</div>
                        <div class="status-hari-lbl">hari lagi</div>
                    </div>
                </div>
                @endif
            @endif

            {{-- Form --}}
            <form action="{{ route('lisensi.aktivasi.proses') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Kode Lisensi</label>
                    <div class="input-wrap">
                        <i class="fas fa-key input-icon"></i>
                        <input
                            type="text"
                            name="kode_lisensi"
                            value="{{ old('kode_lisensi') }}"
                            placeholder="LIS-2026-00001"
                            class="form-input {{ $errors->has('kode_lisensi') ? 'is-error' : '' }}"
                            autofocus autocomplete="off"
                            oninput="this.value=this.value.toUpperCase()"
                        >
                    </div>
                    @error('kode_lisensi')
                        <div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                    <div class="form-hint">
                        <i class="fas fa-envelope"></i>
                        Kode dikirim ke email saat permohonan disetujui
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-unlock-alt"></i>
                    Aktifkan Lisensi
                </button>
            </form>

            {{-- Footer --}}
            <div class="akt-footer">
                <div class="footer-info">
                    <i class="fas fa-headset"></i>
                    Tidak terima kode?
                    <a href="mailto:admin@sialum.id">Hubungi Admin</a>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection