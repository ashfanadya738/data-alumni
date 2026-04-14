<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lengkapi Data Alumni</title>
<style>
  body { margin:0; padding:0; background:#f0f4f8; font-family:'Segoe UI',Arial,sans-serif; }
  .wrap { max-width:580px; margin:40px auto; background:white; border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08); }
  .header { background:linear-gradient(135deg,#0f2557,#1a3a8f); padding:36px 40px; text-align:center; }
  .header h1 { color:white; margin:0; font-size:22px; font-weight:700; }
  .header p  { color:rgba(255,255,255,0.7); margin:8px 0 0; font-size:14px; }
  .body { padding:36px 40px; }
  .greeting { font-size:16px; color:#1a202c; font-weight:600; margin-bottom:12px; }
  .text { font-size:14px; color:#4a5568; line-height:1.7; margin-bottom:20px; }
  .cred-box { background:#f7fafc; border:1.5px solid #e2e8f0; border-radius:12px; padding:20px 24px; margin-bottom:24px; }
  .cred-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; }
  .cred-row:last-child { margin-bottom:0; }
  .cred-label { font-size:12px; color:#718096; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; }
  .cred-val { font-size:14px; color:#1a202c; font-weight:700; font-family:monospace; background:#edf2f7; padding:4px 12px; border-radius:6px; }
  .btn-wrap { text-align:center; margin:28px 0; }
  .btn { display:inline-block; background:linear-gradient(135deg,#1a3a8f,#4f8ef7); color:white; text-decoration:none; padding:14px 36px; border-radius:12px; font-size:15px; font-weight:700; letter-spacing:0.3px; }
  .note { background:#fffbeb; border:1px solid #fcd34d; border-radius:10px; padding:14px 18px; font-size:13px; color:#92400e; margin-bottom:24px; }
  .note strong { display:block; margin-bottom:4px; }
  .url-text { font-size:12px; color:#a0aec0; word-break:break-all; text-align:center; margin-top:8px; }
  .footer { background:#f7fafc; border-top:1px solid #e2e8f0; padding:20px 40px; text-align:center; }
  .footer p { font-size:12px; color:#a0aec0; margin:0; }
</style>
</head>
<body>
<div class="wrap">

  <div class="header">
    <h1>📋 Lengkapi Data Alumni</h1>
    <p>{{ config('app.name') }}</p>
  </div>

  <div class="body">
    <p class="greeting">Halo, {{ $alumni->nama_lengkap }}! 👋</p>

    <p class="text">
      Data kamu telah didaftarkan oleh sekolah ke sistem data alumni kami.
      Silakan lengkapi data dirimu (jenjang lanjutan, kontak terbaru, dll) melalui link di bawah ini.
    </p>

    <div class="cred-box">
      <div class="cred-row">
        <span class="cred-label">Email / NISN</span>
        <span class="cred-val">{{ $alumni->email ?? $alumni->nisn }}</span>
      </div>
      <div class="cred-row">
        <span class="cred-label">Password</span>
        <span class="cred-val">{{ $plainPassword }}</span>
      </div>
    </div>

    <div class="note">
      <strong>⚠️ Penting:</strong>
      Link ini hanya berlaku selama <strong>7 hari</strong>. Segera lengkapi datamu sebelum kedaluwarsa.
    </div>

    <div class="btn-wrap">
      <a href="{{ $formUrl }}" class="btn">Lengkapi Data Saya →</a>
      <p class="url-text">Atau copy link: {{ $formUrl }}</p>
    </div>

    <p class="text" style="margin-bottom:0">
      Jika kamu merasa tidak mendaftar atau ada pertanyaan, abaikan email ini atau hubungi pihak sekolah.
    </p>
  </div>

  <div class="footer">
    <p>© {{ date('Y') }} {{ config('app.name') }} · Email ini dikirim otomatis, jangan dibalas.</p>
  </div>

</div>
</body>
</html>