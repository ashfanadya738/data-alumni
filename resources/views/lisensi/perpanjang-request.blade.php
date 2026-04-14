{{-- resources/views/lisensi/perpanjang-request.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Berlangganan')
@section('breadcrumb', 'Berlangganan')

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

/* Alerts */
.akt-alert { display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; border-radius: 10px; margin-bottom: 14px; font-size: .84rem; font-weight: 500; }
.akt-alert i { flex-shrink: 0; margin-top: 1px; }
.akt-alert.success { background: var(--success-light); border: 1px solid var(--success-border); color: var(--success-text); }
.akt-alert.danger  { background: var(--danger-light);  border: 1px solid var(--danger-border);  color: var(--danger-text); }

/* Cards */
.card {
    background: var(--white); border-radius: 16px; border: 1px solid var(--border);
    box-shadow: 0 4px 20px rgba(0,0,0,.05); margin-bottom: 14px; overflow: hidden;
}
.card-header { padding: 16px 22px; border-bottom: 1px solid var(--border); }
.card-header h2 { font-size: .9rem; font-weight: 700; color: var(--text); margin: 0 0 2px; }
.card-header p  { font-size: .75rem; color: var(--muted); margin: 0; }
.card-body { padding: 20px 22px; }

/* Request Aktif */
.info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 16px; }
.info-item .label { font-size: .72rem; color: var(--muted); margin-bottom: 2px; }
.info-item .value { font-size: .88rem; font-weight: 600; color: var(--text); }
.info-item .value.success { color: var(--success-text); }
.info-item .value.danger  { color: var(--danger-text); }

.rekening-box { background: var(--primary-light); border: 1px solid #BFDBFE; border-radius: 12px; padding: 14px 16px; margin-bottom: 14px; }
.rekening-title { font-size: .72rem; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 10px; }
.rek-row { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid rgba(0,0,0,.06); font-size: .84rem; }
.rek-row:last-child { border-bottom: none; }
.rek-key { color: var(--muted); }
.rek-val { font-weight: 600; color: #1E3A8A; }

/* Upload zona */
.upload-area {
    border: 2px dashed var(--border); border-radius: 12px;
    padding: 20px; text-align: center; cursor: pointer;
    position: relative; transition: border-color .2s;
}
.upload-area:hover { border-color: var(--primary); }
.upload-area input[type=file] { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
.upload-placeholder { pointer-events: none; }
.upload-preview { pointer-events: none; }
.upload-icon { font-size: 1.8rem; color: #D1D5DB; margin-bottom: 8px; }
.upload-text { font-size: .84rem; color: var(--muted); }
.upload-hint { font-size: .72rem; color: #9CA3AF; margin-top: 3px; }
.upload-name { font-size: .82rem; color: var(--primary); font-weight: 600; margin-top: 8px; }

.btn-sm-success {
    background: var(--success-text); color: #fff; border: none;
    padding: 9px 18px; border-radius: 9px; font-size: .82rem; font-weight: 600;
    cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
    transition: background .15s; margin-top: 12px;
}
.btn-sm-success:hover { background: #15803D; }

/* Paket cards */
.paket-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 20px; }
.paket-card {
    border: 1.5px solid var(--border); border-radius: 12px; padding: 18px 16px;
    cursor: pointer; position: relative; transition: border-color .2s, box-shadow .2s;
}
.paket-card:hover { border-color: #93C5FD; }
.paket-card.popular { padding-top: 28px; }
.paket-card:has(input:checked) { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-light); }
.paket-badge {
    position: absolute; top: -11px; left: 50%; transform: translateX(-50%);
    background: var(--primary-light); color: var(--primary);
    font-size: .68rem; font-weight: 600; padding: 3px 12px;
    border-radius: 20px; border: 1px solid #BFDBFE; white-space: nowrap;
}
.paket-name { font-size: .82rem; font-weight: 600; color: var(--text); margin-bottom: 4px; }
.paket-price { font-size: 1.05rem; font-weight: 700; color: var(--text); }
.paket-price span { font-size: .78rem; font-weight: 400; color: var(--muted); }
.paket-per { font-size: .72rem; color: var(--muted); margin-top: 2px; }
.paket-per .save { color: #16A34A; }

/* Form fields */
.form-label { display: block; font-size: .78rem; font-weight: 600; color: var(--text); margin-bottom: 6px; }
.form-control {
    width: 100%; border: 1.5px solid var(--border); border-radius: 9px;
    padding: 10px 13px; font-size: .84rem; outline: none; box-sizing: border-box;
    background: var(--surface); color: var(--text); transition: border-color .15s;
}
.form-control:focus { border-color: var(--primary); background: var(--white); }
.form-group { margin-bottom: 14px; }
.form-error { font-size: .75rem; color: #DC2626; margin-top: 5px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

.btn-submit {
    background: var(--primary); color: #fff; border: none;
    padding: 12px 24px; border-radius: 10px; font-size: .88rem; font-weight: 600;
    cursor: pointer; display: inline-flex; align-items: center; gap: 7px;
    transition: all .2s;
}
.btn-submit:hover { background: #2349A8; transform: translateY(-1px); box-shadow: 0 6px 18px rgba(27,63,139,.22); }

/* Lisensi info */
.lisensi-info { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
.lisensi-item .label { font-size: .72rem; color: var(--muted); margin-bottom: 2px; }
.lisensi-item .value { font-size: .84rem; font-weight: 600; color: var(--text); }
.lisensi-item .value.danger { color: var(--danger-text); }
.lisensi-item .value.primary { color: var(--primary); }

@media (max-width: 640px) {
    .paket-grid { grid-template-columns: 1fr; }
    .form-row { grid-template-columns: 1fr; }
    .info-grid { grid-template-columns: 1fr; }
    .lisensi-info { grid-template-columns: repeat(2, 1fr); }
}
</style>

<div style="padding: 0 0 40px;">

    @if(session('success'))
    <div class="akt-alert success"><i class="fas fa-check-circle"></i><span>{{ session('success') }}</span></div>
    @endif
    @if(session('error'))
    <div class="akt-alert danger"><i class="fas fa-times-circle"></i><span>{{ session('error') }}</span></div>
    @endif

    {{-- REQUEST AKTIF --}}
    @if($requestAktif)
    <div class="card">
        <div class="card-header" style="background:var(--primary-light);">
            <h2 style="color:var(--primary);">Status Request Aktif</h2>
            <p>Ada request yang sedang dalam proses</p>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">Paket</div>
                    <div class="value">{{ str_replace('_', ' ', ucfirst($requestAktif->tipe_request)) }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Status</div>
                    <div class="value">{!! $requestAktif->labelStatus() !!}</div>
                </div>
                @if($requestAktif->nominal_transfer)
                <div class="info-item">
                    <div class="label">Nominal Transfer</div>
                    <div class="value success">Rp {{ number_format($requestAktif->nominal_transfer, 0, ',', '.') }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Batas Transfer</div>
                    <div class="value danger">{{ $requestAktif->batas_transfer?->format('d/m/Y') ?? '-' }}</div>
                </div>
                @endif
            </div>

            {{-- Info rekening --}}
            @if(in_array($requestAktif->status_request, ['disetujui','menunggu_pembayaran','bukti_dikirim','bukti_ditolak']))
            <div class="rekening-box">
                <div class="rekening-title">Transfer ke rekening berikut:</div>
                <div class="rek-row"><span class="rek-key">Bank</span><span class="rek-val">{{ $requestAktif->nama_bank ?? '-' }}</span></div>
                <div class="rek-row"><span class="rek-key">No. Rekening</span><span class="rek-val">{{ $requestAktif->no_rekening ?? '-' }}</span></div>
                <div class="rek-row"><span class="rek-key">Atas Nama</span><span class="rek-val">{{ $requestAktif->atas_nama ?? '-' }}</span></div>
            </div>
            @endif

            {{-- Catatan tolak bukti --}}
            @if($requestAktif->status_request === 'bukti_ditolak' && $requestAktif->catatan_tolak_bukti)
            <div class="akt-alert" style="background:var(--warning-light);border:1px solid var(--warning-border);color:var(--warning-text);">
                <i class="fas fa-exclamation-triangle"></i>
                <span><strong>Bukti ditolak:</strong> {{ $requestAktif->catatan_tolak_bukti }}</span>
            </div>
            @endif

            {{-- Upload Bukti --}}
            @if(in_array($requestAktif->status_request, ['menunggu_pembayaran','bukti_ditolak']))
            <div style="border-top:1px solid var(--border); padding-top:16px;">
                <p style="font-size:.82rem; font-weight:600; color:var(--text); margin-bottom:10px;">Upload Bukti Transfer</p>
                <form action="{{ route('lisensi.upload.bukti', $requestAktif->id_request) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="upload-area" id="uploadArea">
                        <input type="file" name="bukti_transfer" id="buktiInput"
                               accept=".jpg,.jpeg,.png,.pdf" onchange="previewFile(this)">
                        <div class="upload-placeholder" id="uploadPlaceholder">
                            <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                            <div class="upload-text">Klik atau drag file ke sini</div>
                            <div class="upload-hint">JPG, PNG, PDF — maks 2MB</div>
                        </div>
                        <div class="upload-preview" id="uploadPreview" style="display:none;">
                            <i class="fas fa-file-check" style="font-size:1.6rem;color:var(--primary);margin-bottom:6px;"></i>
                            <div class="upload-name" id="previewName"></div>
                        </div>
                    </div>
                    @error('bukti_transfer')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="btn-sm-success">
                        <i class="fas fa-paper-plane"></i> Kirim Bukti Transfer
                    </button>
                </form>
            </div>
            @endif

            {{-- Sudah dikirim --}}
            @if($requestAktif->status_request === 'bukti_dikirim')
            <div class="akt-alert" style="background:#DBEAFE;border:1px solid #BFDBFE;color:#1E40AF;margin-bottom:0;">
                <i class="fas fa-info-circle"></i>
                <span>Bukti transfer sudah dikirim pada {{ $requestAktif->bukti_dikirim_at?->format('d/m/Y H:i') }}. Menunggu konfirmasi dari superadmin.</span>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- PILIH PAKET --}}
    @if(!$requestAktif || in_array($requestAktif->status_request, ['ditolak','lunas']))
    <div class="card">
        <div class="card-header">
            <h2>Pilih Paket Berlangganan</h2>
            <p>Pilih paket yang sesuai kebutuhan, lalu isi form di bawah</p>
        </div>
        <div class="card-body">

            <div class="paket-grid" id="paketGrid">
                @foreach($paketList as $key => $p)
                <label class="paket-card {{ $p['popular'] ? 'popular' : '' }}" for="paket_{{ $key }}">
                    @if($p['popular'])
                        <div class="paket-badge">Paling Populer</div>
                    @endif
                    <input type="radio" name="paket_selected" id="paket_{{ $key }}"
                           value="{{ $key }}" class="paket-radio d-none"
                           style="display:none;"
                           {{ (request('paket') === $key || ($p['popular'] && !request('paket'))) ? 'checked' : '' }}>
                    <div class="paket-name">{{ $p['label'] }}</div>
                    <div class="paket-price">
                        Rp {{ number_format($p['nominal'], 0, ',', '.') }}
                        <span>/ {{ $p['label'] }}</span>
                    </div>
                    <div class="paket-per">
                        Rp {{ number_format($p['per_bulan'], 0, ',', '.') }}/bulan
                        @if($p['diskon'])
                            · <span class="save">hemat {{ $p['diskon'] }}%</span>
                        @endif
                    </div>
                </label>
                @endforeach
            </div>

            <form action="{{ route('lisensi.perpanjang.kirim') }}" method="POST" id="formRequest">
                @csrf
                <input type="hidden" name="paket" id="inputPaket"
                       value="{{ request('paket') ?? '6_bulan' }}">

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">No. HP yang bisa dihubungi <span style="color:#DC2626;">*</span></label>
                        <input type="text" name="no_hp_pemohon" class="form-control"
                               placeholder="Contoh: 081234567890"
                               value="{{ old('no_hp_pemohon') }}">
                        @error('no_hp_pemohon')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Catatan (opsional)</label>
                        <input type="text" name="catatan" class="form-control"
                               placeholder="Catatan untuk superadmin..."
                               value="{{ old('catatan') }}">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Kirim Request Berlangganan
                </button>
                <p style="font-size:.75rem; color:var(--muted); margin-top:10px; line-height:1.55;">
                    Setelah request dikirim, superadmin akan membalas dengan info rekening dan nominal transfer.
                </p>
            </form>
        </div>
    </div>
    @endif

    {{-- Info Lisensi Saat Ini --}}
    @if($lisensi)
    <div class="card">
        <div class="card-header">
            <h2>Lisensi Saat Ini</h2>
        </div>
        <div class="card-body">
            <div class="lisensi-info">
                <div class="lisensi-item">
                    <div class="label">Kode Lisensi</div>
                    <div class="value primary" style="font-family:ui-monospace,monospace;font-size:.78rem;">{{ $lisensi->kode_lisensi }}</div>
                </div>
                <div class="lisensi-item">
                    <div class="label">Tipe</div>
                    <div class="value" style="text-transform:capitalize;">{{ ucfirst($lisensi->tipe_lisensi) }}</div>
                </div>
                <div class="lisensi-item">
                    <div class="label">Aktif Sejak</div>
                    <div class="value">{{ $lisensi->tanggal_mulai->format('d/m/Y') }}</div>
                </div>
                <div class="lisensi-item">
                    <div class="label">Expired</div>
                    <div class="value {{ $lisensi->sisaHari() <= 10 ? 'danger' : '' }}">
                        {{ $lisensi->tanggal_expired->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

@push('scripts')
<script>
// Sinkron paket
document.querySelectorAll('.paket-radio').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.getElementById('inputPaket').value = this.value;
    });
    if (radio.checked) document.getElementById('inputPaket').value = radio.value;
});
document.querySelectorAll('.paket-card').forEach(function(label) {
    label.addEventListener('click', function() {
        var r = this.querySelector('.paket-radio');
        r.checked = true;
        r.dispatchEvent(new Event('change'));
    });
});

// Preview upload
function previewFile(input) {
    if (!input.files?.[0]) return;
    document.getElementById('uploadPlaceholder').style.display = 'none';
    document.getElementById('uploadPreview').style.display = 'block';
    document.getElementById('previewName').textContent = input.files[0].name;
}
</script>
@endpush
@endsection