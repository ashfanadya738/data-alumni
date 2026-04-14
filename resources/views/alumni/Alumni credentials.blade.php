<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Akun Alumni – {{ $namaSekolah }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { background:#f0f4f8; font-family:'Segoe UI',Arial,sans-serif; padding:32px 16px; }
  .wrapper { max-width:560px; margin:0 auto; }

  /* Header */
  .header {
    background: linear-gradient(135deg, #1a3a8f 0%, #4f8ef7 100%);
    border-radius: 16px 16px 0 0;
    padding: 32px 36px 28px;
    text-align: center;
  }
  .header-school { font-size:20px; font-weight:800; color:white; margin-bottom:6px; }
  .header-sub    { font-size:13px; color:rgba(255,255,255,0.75); letter-spacing:.5px; }

  /* Body */
  .body {
    background: white;
    padding: 36px;
    border-left: 1px solid #e2e8f0;
    border-right: 1px solid #e2e8f0;
  }
  .greeting { font-size:18px; font-weight:700; color:#0f2557; margin-bottom:12px; }
  .intro    { font-size:14px; color:#4a5568; line-height:1.7; margin-bottom:28px; }

  /* Credential box */
  .cred-box {
    background: #f7faff;
    border: 1.5px solid #c7d7f8;
    border-radius: 12px;
    padding: 24px 28px;
    margin-bottom: 28px;
  }
  .cred-row { display:flex; align-items:flex-start; padding:10px 0; border-bottom:1px solid #e8eef8; }
  .cred-row:last-child { border-bottom:none; padding-bottom:0; }
  .cred-label { font-size:12px; font-weight:700; color:#8898aa; text-transform:uppercase; letter-spacing:.8px; width:110px; flex-shrink:0; padding-top:2px; }
  .cred-value { font-size:14px; font-weight:600; color:#1a202c; word-break:break-all; }
  .cred-value.password-val {
    font-family: 'Courier New', monospace;
    font-size:16px;
    color:#1a3a8f;
    background:#eef4ff;
    padding:4px 12px;
    border-radius:8px;
    letter-spacing:1px;
  }
  .cred-value a { color:#4f8ef7; text-decoration:none; }

  /* Instructions */
  .inst-title { font-size:13px; font-weight:700; color:#2d3748; margin-bottom:12px; }
  .inst-list  { padding-left:0; list-style:none; }
  .inst-list li {
    display:flex; align-items:flex-start; gap:10px;
    font-size:13px; color:#4a5568; line-height:1.6; margin-bottom:8px;
  }
  .inst-num {
    width:22px; height:22px; border-radius:50%;
    background:#1a3a8f; color:white;
    font-size:11px; font-weight:700;
    display:flex; align-items:center; justify-content:center;
    flex-shrink:0; margin-top:1px;
  }

  /* CTA Button */
  .cta-wrap { text-align:center; margin:28px 0 8px; }
  .cta-btn {
    display:inline-block;
    background: linear-gradient(135deg, #1a3a8f, #4f8ef7);
    color:white; font-size:14px; font-weight:700;
    padding:13px 36px; border-radius:10px;
    text-decoration:none; letter-spacing:.3px;
  }

  /* Warning */
  .warning-box {
    background:#fffbeb; border:1px solid #fde68a;
    border-radius:10px; padding:14px 18px; margin-top:24px;
    font-size:12.5px; color:#92400e; line-height:1.6;
  }
  .warning-box strong { color:#78350f; }

  /* Footer */
  .footer {
    background:#f8fafc;
    border: 1px solid #e2e8f0;
    border-top:none;
    border-radius:0 0 16px 16px;
    padding:20px 36px;
    text-align:center;
    font-size:12px; color:#a0aec0;
    line-height:1.7;
  }
  .footer strong { color:#718096; }
</style>
</head>
<body>
<div class="wrapper">

  <!-- HEADER -->
  <div class="header">
    <div class="header-school">{{ $namaSekolah }}</div>
    <div class="header-sub">Informasi Akun Portal Alumni</div>
  </div>

  <!-- BODY -->
  <div class="body">

    <div class="greeting">Halo, {{ $namaAlumni }}! 👋</div>
    <p class="intro">
      Selamat datang! Akun portal alumni Anda telah dibuat oleh admin sekolah.
      Gunakan informasi di bawah ini untuk masuk ke portal dan melengkapi data Anda.
    </p>

    <!-- Credential Box -->
    <div class="cred-box">
      <div class="cred-row">
        <span class="cred-label">Nama</span>
        <span class="cred-value">{{ $namaAlumni }}</span>
      </div>
      <div class="cred-row">
        <span class="cred-label">Email</span>
        <span class="cred-value">{{ $emailAlumni }}</span>
      </div>
      <div class="cred-row">
        <span class="cred-label">Password</span>
        <span class="cred-value password-val">{{ $password }}</span>
      </div>
      <div class="cred-row">
        <span class="cred-label">Login URL</span>
        <span class="cred-value"><a href="{{ $loginUrl }}">{{ $loginUrl }}</a></span>
      </div>
    </div>

    <!-- Instructions -->
    <div class="inst-title">📋 Langkah Selanjutnya:</div>
    <ul class="inst-list">
      <li>
        <div class="inst-num">1</div>
        <span>Klik tombol <strong>Masuk ke Portal</strong> di bawah atau buka link login di atas</span>
      </li>
      <li>
        <div class="inst-num">2</div>
        <span>Login menggunakan email dan password yang tertera di atas</span>
      </li>
      <li>
        <div class="inst-num">3</div>
        <span>Lengkapi informasi jenjang selanjutnya Anda — kuliah, kerja, atau wirausaha</span>
      </li>
      <li>
        <div class="inst-num">4</div>
        <span>Segera <strong>ganti password</strong> setelah login pertama untuk keamanan akun Anda</span>
      </li>
    </ul>

    <!-- CTA -->
    <div class="cta-wrap">
      <a href="{{ $loginUrl }}" class="cta-btn">Masuk ke Portal Alumni →</a>
    </div>

    <!-- Warning -->
    <div class="warning-box">
      ⚠️ <strong>Penting:</strong> Simpan informasi ini dengan aman dan jangan bagikan password kepada siapapun.
      Jika mengalami masalah login, hubungi admin sekolah Anda.
    </div>

  </div>

  <!-- FOOTER -->
  <div class="footer">
    Email ini dikirim otomatis oleh sistem.<br>
    <strong>{{ $namaSekolah }}</strong> • Portal Alumni
  </div>

</div>
</body>
</html>