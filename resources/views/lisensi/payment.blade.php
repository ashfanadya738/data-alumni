{{-- resources/views/lisensi/payment.blade.php --}}
@extends('layouts.app')

@section('title', 'Pembayaran Lisensi')

@section('content')
<style>
:root {
    --primary: #1B3F8B;
    --primary-light: #EEF2FB;
    --success-light: #ECFDF5;
    --success-border: #A7F3D0;
    --border: #E5E7EB;
    --muted: #6B7280;
    --text: #111827;
    --surface: #F9FAFB;
    --white: #FFFFFF;
}
.pay-wrap {
    max-width: 520px;
    margin: 0 auto;
    padding: 24px 16px 48px;
}
.back-link {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: .82rem; color: var(--muted); text-decoration: none;
    margin-bottom: 18px; transition: color .15s;
}
.back-link:hover { color: var(--primary); }

.card {
    background: var(--white);
    border-radius: 16px;
    border: 1px solid var(--border);
    box-shadow: 0 4px 20px rgba(0,0,0,.05);
    margin-bottom: 14px;
    overflow: hidden;
}
.card-header-colored {
    background: var(--primary);
    padding: 18px 22px;
}
.card-header-colored .label { font-size: .72rem; color: rgba(255,255,255,.6); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 4px; }
.card-header-colored .title { font-size: 1.05rem; font-weight: 700; color: #fff; }

.card-header {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
}
.card-header h2 { font-size: .9rem; font-weight: 700; color: var(--text); margin: 0 0 2px; }
.card-header p  { font-size: .75rem; color: var(--muted); margin: 0; }
.card-body { padding: 18px 22px; }

.info-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 9px 0; font-size: .84rem; border-bottom: 1px solid #F3F4F6;
}
.info-row:last-child { border-bottom: none; padding-bottom: 0; }
.info-row:first-child { padding-top: 0; }
.info-label { color: var(--muted); }
.info-value { font-weight: 600; color: var(--text); }
.info-value.code { font-family: ui-monospace, monospace; font-size: .78rem; background: var(--surface); padding: 2px 8px; border-radius: 5px; border: 1px solid var(--border); }
.info-total { font-size: 1.15rem; font-weight: 700; color: var(--primary); }

/* Metode Radio */
.metode-item {
    display: flex; align-items: center; gap: 12px;
    border: 1.5px solid var(--border); border-radius: 10px;
    padding: 13px 16px; cursor: pointer; margin-bottom: 8px;
    transition: border-color .15s, background .15s;
}
.metode-item:last-child { margin-bottom: 0; }
.metode-item:hover { border-color: #93C5FD; }
.metode-item:has(input:checked) { border-color: var(--primary); background: var(--primary-light); }
.metode-item input { accent-color: var(--primary); flex-shrink: 0; }
.metode-name { font-size: .84rem; font-weight: 600; color: var(--text); }
.metode-sub  { font-size: .75rem; color: var(--muted); }

/* Info pembayaran */
.pay-info-box { border-radius: 12px; padding: 16px; margin-top: 14px; }
.pay-info-box.blue { background: var(--primary-light); border: 1px solid #BFDBFE; }
.pay-info-box.green { background: var(--success-light); border: 1px solid var(--success-border); }
.pay-info-box.gray { background: var(--surface); border: 1px solid var(--border); }
.pay-info-label { font-size: .72rem; font-weight: 600; color: var(--primary); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 10px; }

.rek-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 9px 0; border-bottom: 1px solid rgba(0,0,0,.06);
    font-size: .84rem;
}
.rek-row:last-child { border-bottom: none; }
.rek-bank { font-weight: 700; color: #1E40AF; }
.rek-an { font-size: .75rem; color: #6B7280; }
.rek-num { font-family: ui-monospace, monospace; font-weight: 600; color: #1E3A8A; }
.btn-copy { font-size: .72rem; color: var(--primary); background: none; border: none; cursor: pointer; text-decoration: underline; }

.nominal-box {
    background: var(--white); border: 1px solid #BFDBFE;
    border-radius: 9px; padding: 10px 14px;
    display: flex; justify-content: space-between; align-items: center;
    margin-top: 10px;
}
.nominal-lbl { font-size: .8rem; color: #1E40AF; }
.nominal-val { font-weight: 700; color: #1E3A8A; }

/* VA Box */
.va-box {
    background: var(--white); border: 1.5px solid var(--success-border);
    border-radius: 10px; padding: 12px 16px;
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 8px;
}
.va-num { font-family: ui-monospace, monospace; font-size: 1.05rem; font-weight: 700; color: #065F46; letter-spacing: .08em; }

/* Upload */
.upload-zone {
    border: 2px dashed var(--border); border-radius: 12px;
    padding: 24px; text-align: center; cursor: pointer;
    position: relative; transition: border-color .2s;
}
.upload-zone:hover { border-color: var(--primary); }
.upload-zone input[type=file] {
    position: absolute; inset: 0; width: 100%; height: 100%;
    opacity: 0; cursor: pointer;
}
.upload-icon { font-size: 2rem; color: #D1D5DB; margin-bottom: 8px; }
.upload-text { font-size: .84rem; color: var(--muted); }
.upload-hint { font-size: .72rem; color: #9CA3AF; margin-top: 4px; }
.upload-name { font-size: .82rem; color: var(--primary); font-weight: 600; margin-top: 8px; }

.btn-submit {
    width: 100%; padding: 13px;
    background: var(--primary); color: #fff;
    border: none; border-radius: 10px;
    font-size: .9rem; font-weight: 600; cursor: pointer;
    transition: all .2s; display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-submit:hover:not(:disabled) { background: #2349A8; transform: translateY(-1px); box-shadow: 0 6px 18px rgba(27,63,139,.22); }
.btn-submit:disabled { opacity: .45; cursor: not-allowed; transform: none; }

.form-error { font-size: .75rem; color: #DC2626; margin-top: 6px; }
.pay-note { font-size: .75rem; color: var(--muted); text-align: center; margin-top: 12px; line-height: 1.6; }
.pay-note a { color: var(--primary); }

/* Toast */
.toast {
    position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%);
    background: #1F2937; color: #fff;
    font-size: .78rem; padding: 8px 18px; border-radius: 50px;
    opacity: 0; transition: opacity .25s; pointer-events: none;
}
</style>

<div class="pay-wrap">

    <a href="{{ route('sekolah.lisensi.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Kembali ke Lisensi
    </a>

    {{-- Ringkasan Order --}}
    <div class="card">
        <div class="card-header-colored">
            <div class="label">Ringkasan Pesanan</div>
            <div class="title">Perpanjangan Lisensi SiAlum</div>
        </div>
        <div class="card-body">
            <div class="info-row">
                <span class="info-label">Sekolah</span>
                <span class="info-value">{{ auth()->user()->sekolah->nama_sekolah ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Paket</span>
                <span class="info-value">{{ str_replace('_', ' ', ucwords($requestPerpanjangan->tipe_berlangganan, '_')) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">No. Invoice</span>
                <span class="info-value code">INV-{{ str_pad($requestPerpanjangan->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="info-row" style="margin-top:6px; padding-top:12px; border-top:1px solid var(--border);">
                <span class="info-value" style="font-size:.88rem;">Total Pembayaran</span>
                <span class="info-total">Rp {{ number_format($requestPerpanjangan->harga, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Pilih Metode --}}
    <div class="card">
        <div class="card-header">
            <h2>Metode Pembayaran</h2>
            <p>Pilih salah satu metode di bawah</p>
        </div>
        <div class="card-body">
            @php $metodes = [
                ['id'=>'transfer_bank',  'icon'=>'fas fa-university', 'label'=>'Transfer Bank',    'sub'=>'BCA, BNI, BRI, Mandiri, BSI'],
                ['id'=>'qris',           'icon'=>'fas fa-qrcode',     'label'=>'QRIS',             'sub'=>'Scan dari aplikasi e-wallet manapun'],
                ['id'=>'virtual_account','icon'=>'fas fa-credit-card', 'label'=>'Virtual Account',  'sub'=>'Otomatis terverifikasi 24 jam'],
            ]; @endphp

            @foreach($metodes as $m)
            <label class="metode-item">
                <input type="radio" name="metode_pilih" value="{{ $m['id'] }}"
                       onchange="tampilkanInfo('{{ $m['id'] }}')">
                <i class="{{ $m['icon'] }}" style="color:var(--primary); width:18px; text-align:center;"></i>
                <div>
                    <div class="metode-name">{{ $m['label'] }}</div>
                    <div class="metode-sub">{{ $m['sub'] }}</div>
                </div>
            </label>
            @endforeach

            {{-- Info Transfer Bank --}}
            <div id="info-transfer_bank" style="display:none;">
                <div class="pay-info-box blue">
                    <div class="pay-info-label">Transfer ke salah satu rekening:</div>
                    @foreach([['BCA','1234567890'],['BNI','0987654321'],['BRI','3456789012'],['Mandiri','1120009876']] as [$bank,$rek])
                    <div class="rek-row">
                        <div>
                            <span class="rek-bank">{{ $bank }}</span>
                            <span class="rek-an">a.n SiAlum Indonesia</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span class="rek-num">{{ $rek }}</span>
                            <button type="button" class="btn-copy" onclick="copyText('{{ $rek }}')">Salin</button>
                        </div>
                    </div>
                    @endforeach
                    <div class="nominal-box">
                        <span class="nominal-lbl">Nominal tepat:</span>
                        <span class="nominal-val">Rp {{ number_format($requestPerpanjangan->harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Info QRIS --}}
            <div id="info-qris" style="display:none;">
                <div class="pay-info-box gray" style="text-align:center;">
                    <div class="pay-info-label" style="color:var(--muted);">Scan QR Code berikut:</div>
                    <div style="width:128px; height:128px; background:var(--white); border:2px solid var(--border); border-radius:12px; margin:0 auto 12px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-qrcode" style="font-size:3rem; color:#D1D5DB;"></i>
                    </div>
                    <div style="font-size:.82rem; color:var(--muted);">
                        Total: <strong style="color:var(--text);">Rp {{ number_format($requestPerpanjangan->harga, 0, ',', '.') }}</strong>
                        &nbsp;·&nbsp; Berlaku 24 jam
                    </div>
                </div>
            </div>

            {{-- Info Virtual Account --}}
            <div id="info-virtual_account" style="display:none;">
                <div class="pay-info-box green">
                    <div class="pay-info-label" style="color:#065F46;">Nomor Virtual Account Anda:</div>
                    <div class="va-box">
                        <span class="va-num">8808 1234 5678 90</span>
                        <button type="button" class="btn-copy" style="color:#065F46;" onclick="copyText('880812345678990')">Salin</button>
                    </div>
                    <div style="font-size:.75rem; color:#047857; line-height:1.55;">
                        Bayar via ATM atau mobile banking. Berlaku 24 jam. Otomatis terverifikasi setelah pembayaran.
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Upload Bukti --}}
    <form action="{{ route('sekolah.lisensi.bukti', $requestPerpanjangan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="metode_pembayaran" id="hidden-metode">

        <div class="card">
            <div class="card-header">
                <h2>Upload Bukti Pembayaran</h2>
                <p>Format JPG, PNG, atau PDF. Maksimal 2MB.</p>
            </div>
            <div class="card-body">
                <label class="upload-zone" id="uploadZone">
                    <input type="file" name="bukti_pembayaran" required
                           accept=".jpg,.jpeg,.png,.pdf" id="fileInput"
                           onchange="previewFile(this)">
                    <div id="uploadPlaceholder">
                        <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                        <div class="upload-text">Klik untuk pilih file</div>
                        <div class="upload-hint">JPG, PNG, PDF — maks 2MB</div>
                    </div>
                    <div id="uploadPreview" style="display:none;">
                        <i class="fas fa-file-check" style="font-size:1.8rem; color:var(--primary); margin-bottom:8px;"></i>
                        <div class="upload-name" id="fileName">-</div>
                    </div>
                </label>
                @error('bukti_pembayaran')
                    <p class="form-error">{{ $message }}</p>
                @enderror
                @error('metode_pembayaran')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit" id="btnSubmit" class="btn-submit" disabled>
            <i class="fas fa-paper-plane"></i> Kirim Bukti Pembayaran
        </button>

        <p class="pay-note">
            Lisensi aktif maksimal 1×24 jam setelah pembayaran diverifikasi admin.<br>
            <a href="mailto:admin@sistemalumni.id">Hubungi admin</a> jika ada kendala.
        </p>
    </form>

</div>

<div class="toast" id="toast">Berhasil disalin!</div>

@push('scripts')
<script>
let hasFile = false, hasMetode = false;

function tampilkanInfo(m) {
    ['transfer_bank','qris','virtual_account'].forEach(id => {
        document.getElementById('info-' + id).style.display = 'none';
    });
    document.getElementById('info-' + m).style.display = 'block';
    document.getElementById('hidden-metode').value = m;
    hasMetode = true;
    cekSubmit();
}

function previewFile(input) {
    if (!input.files?.[0]) return;
    document.getElementById('uploadPlaceholder').style.display = 'none';
    document.getElementById('uploadPreview').style.display = 'block';
    document.getElementById('fileName').textContent = input.files[0].name;
    hasFile = true;
    cekSubmit();
}

function cekSubmit() {
    document.getElementById('btnSubmit').disabled = !(hasFile && hasMetode);
}

function copyText(text) {
    navigator.clipboard.writeText(text).then(() => {
        const t = document.getElementById('toast');
        t.style.opacity = '1';
        setTimeout(() => t.style.opacity = '0', 1800);
    });
}
</script>
@endpush
@endsection