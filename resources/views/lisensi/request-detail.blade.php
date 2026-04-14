{{-- resources/views/lisensi/request-detail.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Detail Request')
@section('breadcrumb', 'Detail Request')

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
.req-wrap { max-width: 720px; margin: 0 auto; padding: 24px 16px 48px; }

.card {
    background: var(--white); border-radius: 16px; border: 1px solid var(--border);
    box-shadow: 0 4px 20px rgba(0,0,0,.05); margin-bottom: 14px; overflow: hidden;
}
.card-header {
    padding: 16px 22px; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 10px;
}
.card-header-icon {
    width: 32px; height: 32px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center; font-size: .85rem; flex-shrink: 0;
}
.card-header-title { font-size: .9rem; font-weight: 700; color: var(--text); margin: 0; }
.card-body { padding: 20px 22px; }

.info-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
}
.info-item .label { font-size: .75rem; color: var(--muted); margin-bottom: 3px; }
.info-item .value { font-size: .88rem; font-weight: 600; color: var(--text); }
.info-item .value.mono { font-family: ui-monospace, monospace; font-size: .82rem; }
.info-span { grid-column: span 2; }
.divider { border: none; border-top: 1px solid var(--border); margin: 14px 0; }

.badge { display: inline-flex; padding: 4px 12px; border-radius: 20px; font-size: .75rem; font-weight: 600; }
.badge-yellow  { background: #FEF9C3; color: #854D0E; }
.badge-blue    { background: #DBEAFE; color: #1E40AF; }
.badge-indigo  { background: #EDE9FE; color: #5B21B6; }
.badge-danger  { background: var(--danger-light); color: var(--danger-text); }
.badge-success { background: var(--success-light); color: var(--success-text); }
.badge-gray    { background: #F3F4F6; color: var(--muted); }

/* Alert */
.akt-alert { display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; border-radius: 10px; margin-bottom: 14px; font-size: .82rem; font-weight: 500; }
.akt-alert.success { background: var(--success-light); border: 1px solid var(--success-border); color: var(--success-text); }
.akt-alert.danger  { background: var(--danger-light);  border: 1px solid var(--danger-border);  color: var(--danger-text); }
.akt-alert.warning { background: var(--warning-light); border: 1px solid var(--warning-border); color: var(--warning-text); }

/* Info rekening box */
.rekening-box { background: var(--primary-light); border: 1px solid #BFDBFE; border-radius: 12px; padding: 16px 18px; }
.rekening-title { font-size: .75rem; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 12px; }
.rek-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(0,0,0,.06); font-size: .84rem; }
.rek-row:last-child { border-bottom: none; }
.rek-key { color: #6B7280; }
.rek-val { font-weight: 600; color: #1E3A8A; }

/* Form dual col */
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.form-label { display: block; font-size: .78rem; font-weight: 600; color: var(--text); margin-bottom: 6px; }
.form-control {
    width: 100%; border: 1.5px solid var(--border); border-radius: 9px;
    padding: 9px 12px; font-size: .84rem; outline: none; box-sizing: border-box;
    background: var(--surface); transition: border-color .15s; color: var(--text);
}
.form-control:focus { border-color: var(--primary); background: var(--white); }
.form-group { margin-bottom: 0; }

.btn-success {
    width: 100%; padding: 11px; background: #16A34A; color: #fff;
    border: none; border-radius: 9px; font-size: .84rem; font-weight: 600; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    transition: all .2s; margin-top: 14px;
}
.btn-success:hover { background: #15803D; transform: translateY(-1px); }
.btn-danger {
    width: 100%; padding: 11px; background: #DC2626; color: #fff;
    border: none; border-radius: 9px; font-size: .84rem; font-weight: 600; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    transition: all .2s;
}
.btn-danger:hover { background: #B91C1C; }

/* Preview bukti */
.bukti-img { max-width: 260px; border-radius: 10px; border: 1px solid var(--border); cursor: pointer; margin-top: 10px; }
.bukti-meta { font-size: .75rem; color: var(--muted); margin-top: 6px; }

/* State boxes */
.state-lunas { background: var(--success-light); border: 1px solid var(--success-border); border-radius: 14px; padding: 28px; text-align: center; margin-bottom: 14px; }
.state-ditolak { background: var(--danger-light); border: 1px solid var(--danger-border); border-radius: 14px; padding: 20px; margin-bottom: 14px; }

@media (max-width: 640px) {
    .info-grid { grid-template-columns: 1fr; }
    .info-span { grid-column: span 1; }
    .form-grid { grid-template-columns: 1fr; }
}
</style>

<div class="req-wrap">

    {{-- Back + Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
        <h1 style="font-size:1.15rem;font-weight:700;color:var(--text);margin:0;">Detail Request Perpanjang</h1>
        <a href="{{ route('superadmin.lisensi.request.index') }}"
           style="background:var(--surface);color:var(--text);padding:8px 14px;border-radius:9px;font-size:.82rem;text-decoration:none;border:1.5px solid var(--border);display:flex;align-items:center;gap:6px;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="akt-alert success"><i class="fas fa-check-circle"></i> <span>{{ session('success') }}</span></div>
    @endif
    @if(session('error'))
    <div class="akt-alert danger"><i class="fas fa-times-circle"></i> <span>{{ session('error') }}</span></div>
    @endif

    {{-- Info Pemohon --}}
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon" style="background:var(--primary-light);color:var(--primary);"><i class="fas fa-school"></i></div>
            <h2 class="card-header-title">Info Pemohon</h2>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">Sekolah</div>
                    <div class="value">{{ $req->pengguna->sekolah->nama_sekolah ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Admin</div>
                    <div class="value">{{ $req->pengguna->nama_pengguna ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">No. HP</div>
                    <div class="value">{{ $req->no_hp_pemohon }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Paket Diminta</div>
                    <div class="value">{{ $req->tipe_request === 'tahunan' ? '1 Tahun' : '2 Tahun' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Kode Lisensi</div>
                    <div class="value mono">{{ $req->lisensi->kode_lisensi ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Tgl Request</div>
                    <div class="value" style="font-weight:400;">{{ $req->created_at->format('d/m/Y H:i') }}</div>
                </div>
                @if($req->catatan_pemohon)
                <div class="info-item info-span">
                    <div class="label">Catatan Pemohon</div>
                    <div class="value" style="font-weight:400;">{{ $req->catatan_pemohon }}</div>
                </div>
                @endif
            </div>
            <hr class="divider">
            @php $sb = match($req->status_request) {
                'pending'             => 'badge-yellow',
                'menunggu_pembayaran' => 'badge-blue',
                'bukti_dikirim'       => 'badge-indigo',
                'bukti_ditolak'       => 'badge-danger',
                'lunas'               => 'badge-success',
                'ditolak'             => 'badge-gray',
                default               => 'badge-gray',
            }; @endphp
            <span class="badge {{ $sb }}">{{ $req->labelStatus() }}</span>
        </div>
    </div>

    {{-- STEP: PENDING → Setujui / Tolak --}}
    @if($req->status_request === 'pending')
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;">

        {{-- Setujui --}}
        <div class="card" style="margin-bottom:0;">
            <div class="card-header">
                <div class="card-header-icon" style="background:var(--success-light);color:var(--success-text);"><i class="fas fa-check"></i></div>
                <h2 class="card-header-title">Setujui & Kirim Info Transfer</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.lisensi.request.setujui', $req->id_request) }}" method="POST">
                    @csrf
                    <div class="form-grid" style="margin-bottom:12px;">
                        <div class="form-group">
                            <label class="form-label">Nominal Transfer</label>
                            <input type="text" name="nominal_transfer" placeholder="500.000" required class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Bank</label>
                            <input type="text" name="nama_bank" placeholder="BCA / BRI / Mandiri" required class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. Rekening</label>
                            <input type="text" name="no_rekening" placeholder="1234567890" required class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Atas Nama</label>
                            <input type="text" name="atas_nama" placeholder="Nama pemilik rekening" required class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Batas Transfer</label>
                            <input type="date" name="batas_transfer" required
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Catatan (opsional)</label>
                            <input type="text" name="catatan_superadmin" placeholder="Catatan tambahan..." class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn-success">
                        <i class="fas fa-check"></i> Setujui & Kirim WA
                    </button>
                </form>
            </div>
        </div>

        {{-- Tolak --}}
        <div class="card" style="margin-bottom:0;">
            <div class="card-header">
                <div class="card-header-icon" style="background:var(--danger-light);color:var(--danger-text);"><i class="fas fa-times"></i></div>
                <h2 class="card-header-title">Tolak Request</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.lisensi.request.tolak', $req->id_request) }}" method="POST"
                      onsubmit="return confirm('Yakin tolak request ini?')">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Alasan Penolakan</label>
                        <textarea name="catatan_superadmin" rows="7" required
                                  placeholder="Jelaskan alasan penolakan..."
                                  class="form-control" style="resize:none;"></textarea>
                    </div>
                    <button type="submit" class="btn-danger" style="margin-top:12px;">
                        <i class="fas fa-times"></i> Tolak & Kirim WA
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- STEP: Menunggu Pembayaran --}}
    @if(in_array($req->status_request, ['menunggu_pembayaran', 'bukti_ditolak']))
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon" style="background:#DBEAFE;color:#1E40AF;"><i class="fas fa-building-columns"></i></div>
            <h2 class="card-header-title">Info Transfer yang Dikirim</h2>
        </div>
        <div class="card-body">
            <div class="rekening-box">
                <div class="rekening-title">Detail Rekening</div>
                <div class="rek-row"><span class="rek-key">Bank</span><span class="rek-val">{{ $req->nama_bank }}</span></div>
                <div class="rek-row"><span class="rek-key">No. Rekening</span><span class="rek-val">{{ $req->no_rekening }}</span></div>
                <div class="rek-row"><span class="rek-key">Atas Nama</span><span class="rek-val">{{ $req->atas_nama }}</span></div>
                <div class="rek-row"><span class="rek-key">Nominal</span><span class="rek-val">Rp {{ $req->nominal_transfer }}</span></div>
                <div class="rek-row"><span class="rek-key">Batas Transfer</span><span class="rek-val">{{ $req->batas_transfer->format('d/m/Y') }}</span></div>
            </div>
            @if($req->catatan_tolak_bukti)
            <div class="akt-alert warning" style="margin-top:12px;margin-bottom:0;">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Bukti sebelumnya ditolak: {{ $req->catatan_tolak_bukti }}</span>
            </div>
            @endif
            <p style="font-size:.75rem;color:var(--muted);margin:12px 0 0;">Menunggu admin sekolah upload bukti transfer...</p>
        </div>
    </div>
    @endif

    {{-- STEP: Bukti Dikirim --}}
    @if($req->status_request === 'bukti_dikirim')
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon" style="background:#EDE9FE;color:#5B21B6;"><i class="fas fa-file-image"></i></div>
            <h2 class="card-header-title">Bukti Transfer Dikirim</h2>
        </div>
        <div class="card-body">
            <p class="bukti-meta">Dikirim pada {{ $req->bukti_dikirim_at?->format('d/m/Y H:i') }}</p>
            <a href="{{ Storage::url($req->bukti_transfer) }}" target="_blank">
                <img src="{{ Storage::url($req->bukti_transfer) }}" class="bukti-img" alt="Bukti Transfer">
            </a>
            <p class="bukti-meta" style="margin-top:4px;">Klik gambar untuk lihat ukuran penuh</p>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:18px;">
                <form action="{{ route('superadmin.lisensi.request.lunas', $req->id_request) }}" method="POST"
                      onsubmit="return confirm('Konfirmasi pembayaran lunas? Lisensi akan diperpanjang otomatis.')">
                    @csrf
                    <button type="submit" class="btn-success" style="margin-top:0;">
                        <i class="fas fa-check-double"></i> Konfirmasi Lunas & Perpanjang Lisensi
                    </button>
                </form>
                <form action="{{ route('superadmin.lisensi.request.tolak-bukti', $req->id_request) }}" method="POST">
                    @csrf
                    <textarea name="catatan_tolak_bukti" required placeholder="Alasan penolakan bukti..."
                              class="form-control" style="resize:none;" rows="2"></textarea>
                    <button type="submit" class="btn-danger" style="margin-top:8px;">
                        <i class="fas fa-times"></i> Tolak Bukti
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- STEP: Lunas --}}
    @if($req->status_request === 'lunas')
    <div class="state-lunas">
        <div style="font-size:2.5rem;margin-bottom:10px;">🎉</div>
        <h3 style="font-size:1rem;font-weight:700;color:var(--success-text);margin:0 0 4px;">Pembayaran Lunas!</h3>
        <p style="font-size:.82rem;color:#16A34A;margin:0;">Lisensi berhasil diperpanjang pada {{ $req->dikonfirmasi_at?->format('d/m/Y H:i') }}</p>
    </div>
    @endif

    {{-- STEP: Ditolak --}}
    @if($req->status_request === 'ditolak')
    <div class="state-ditolak">
        <h3 style="font-size:.9rem;font-weight:700;color:var(--danger-text);margin:0 0 6px;"><i class="fas fa-times-circle" style="margin-right:6px;"></i>Request Ditolak</h3>
        <p style="font-size:.82rem;color:#DC2626;margin:0;">Alasan: {{ $req->catatan_superadmin }}</p>
    </div>
    @endif

</div>
@endsection