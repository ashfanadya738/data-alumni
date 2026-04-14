<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kartu Alumni - {{ $alumni->nama_lengkap }}</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    background: #f0f0f0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    gap: 20px;
    padding: 30px;
  }
  .print-btn {
    background: #4A2A1A;
    color: white;
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .print-btn:hover { background: #6B3F2A; }

  /* KARTU */
  .kartu {
    width: 85.6mm;
    height: 54mm;
    background: linear-gradient(135deg, #3D1F0D 0%, #7A4A28 60%, #B08060 100%);
    border-radius: 4mm;
    padding: 4mm 5mm;
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    position: relative;
    overflow: hidden;
  }
  .kartu::before {
    content: '';
    position: absolute;
    width: 40mm;
    height: 40mm;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    top: -15mm;
    right: -10mm;
  }
  .kartu::after {
    content: '';
    position: absolute;
    width: 25mm;
    height: 25mm;
    border-radius: 50%;
    background: rgba(255,255,255,0.04);
    bottom: -10mm;
    left: 20mm;
  }

  /* HEADER */
  .kartu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 0.3mm solid rgba(255,255,255,0.25);
    padding-bottom: 2mm;
  }
  .sekolah-info .nama { font-size: 7.5pt; font-weight: bold; }
  .sekolah-info .sub  { font-size: 5.5pt; opacity: 0.7; margin-top: 0.5mm; }
  .kartu-label { font-size: 5pt; opacity: 0.6; text-transform: uppercase; letter-spacing: 0.5pt; text-align: right; }

  /* BODY */
  .kartu-body {
    display: flex;
    gap: 4mm;
    flex: 1;
    align-items: center;
    padding: 2mm 0;
  }
  .foto {
    width: 18mm;
    height: 22mm;
    border-radius: 2mm;
    border: 0.5mm solid rgba(255,255,255,0.35);
    object-fit: cover;
    background: rgba(255,255,255,0.1);
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20pt;
  }
  .foto img { width: 100%; height: 100%; object-fit: cover; border-radius: 2mm; }
  .info { flex: 1; display: flex; flex-direction: column; gap: 1.5mm; }
  .nama { font-size: 9pt; font-weight: bold; line-height: 1.2; }
  .info-item { display: flex; flex-direction: column; }
  .info-label { font-size: 5pt; opacity: 0.6; text-transform: uppercase; letter-spacing: 0.3pt; }
  .info-val   { font-size: 7pt; font-weight: 500; }

  /* FOOTER */
  .kartu-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-top: 0.3mm solid rgba(255,255,255,0.25);
    padding-top: 1.5mm;
  }
  .nisn-box .lbl { font-size: 5pt; opacity: 0.6; text-transform: uppercase; }
  .nisn-box .val { font-size: 8pt; font-weight: bold; letter-spacing: 0.5pt; }
  .angkatan-pill {
    background: rgba(255,255,255,0.18);
    border: 0.3mm solid rgba(255,255,255,0.3);
    padding: 1mm 3mm;
    border-radius: 3mm;
    font-size: 6.5pt;
    font-weight: bold;
  }

  @media print {
    body { background: white; padding: 0; min-height: unset; justify-content: flex-start; }
    .print-btn { display: none; }
    .kartu { box-shadow: none; margin: 5mm; }
    @page { size: 100mm 70mm; margin: 0; }
  }
</style>
</head>
<body>

<button class="print-btn" onclick="window.print()">
  🖨️ Print Kartu
</button>

<div class="kartu">
  {{-- HEADER --}}
  <div class="kartu-header">
    <div class="sekolah-info">
      <div class="nama">{{ $sekolah->nama_sekolah ?? 'Nama Sekolah' }}</div>
      <div class="sub">{{ $sekolah->jenjang_sekolah ?? '' }} &bull; {{ $sekolah->status_sekolah ?? '' }}</div>
    </div>
    <div class="kartu-label">Kartu<br>Alumni</div>
  </div>

  {{-- BODY --}}
  <div class="kartu-body">
    <div class="foto">
      @if($alumni->foto)
        <img src="{{ asset('storage/' . $alumni->foto) }}" alt="foto">
      @else
        👤
      @endif
    </div>
    <div class="info">
      <div class="nama">{{ $alumni->nama_lengkap }}</div>
      <div class="info-item">
        <span class="info-label">Tempat, Tgl Lahir</span>
        <span class="info-val">{{ $alumni->tempat_lahir }}, {{ \Carbon\Carbon::parse($alumni->tanggal_lahir)->format('d/m/Y') }}</span>
      </div>
      <div class="info-item">
        <span class="info-label">Jenis Kelamin</span>
        <span class="info-val">{{ $alumni->jenis_kelamin ?? '-' }}</span>
      </div>
      <div class="info-item">
        <span class="info-label">Jenjang Lanjut</span>
        <span class="info-val">{{ $alumni->jenjang_selanjutnya ?? '-' }}</span>
      </div>
    </div>
  </div>

  {{-- FOOTER --}}
  <div class="kartu-footer">
    <div class="nisn-box">
      <div class="lbl">NISN</div>
      <div class="val">{{ $alumni->nisn }}</div>
    </div>
    <div class="angkatan-pill">Angkatan {{ $alumni->angkatan }}</div>
  </div>
</div>

</body>
</html>