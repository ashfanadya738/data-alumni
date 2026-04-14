<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Akun Alumni</title>
</head>
<body style="margin:0;padding:0;background-color:#f0f4f8;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f0f4f8;padding:40px 0;">
  <tr>
    <td align="center">

      <table width="580" cellpadding="0" cellspacing="0" border="0" style="max-width:580px;width:100%;background-color:#ffffff;border-radius:16px;overflow:hidden;">

        <!-- HEADER -->
        <tr>
          <td style="background-color:#1a3a8f;padding:36px 40px;text-align:center;">
            <p style="margin:0 0 6px 0;font-size:28px;">&#127891;</p>
            <p style="margin:0 0 6px 0;font-size:20px;font-weight:700;color:#ffffff;">Akun Alumni</p>
            <p style="margin:0;font-size:13px;color:rgba(255,255,255,0.75);">{{ $sekolah }}</p>
          </td>
        </tr>

        <!-- BODY -->
        <tr>
          <td style="padding:36px 40px;">

            <p style="margin:0 0 12px 0;font-size:16px;font-weight:600;color:#1a202c;">Halo, {{ $nama }}! &#128075;</p>

            <p style="margin:0 0 24px 0;font-size:14px;color:#4a5568;line-height:1.7;">
              Akun alumni Anda di <strong>{{ $sekolah }}</strong> telah berhasil dibuat. Gunakan kredensial berikut untuk login ke sistem alumni:
            </p>

            <!-- Credentials box -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f7fafc;border:1.5px solid #e2e8f0;border-radius:12px;margin-bottom:24px;">
              <tr>
                <td style="padding:20px 24px;">

                  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:12px;">
                    <tr>
                      <td style="font-size:12px;color:#718096;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Email</td>
                      <td align="right">
                        <span style="font-size:14px;color:#1a202c;font-weight:700;font-family:'Courier New',Courier,monospace;background-color:#edf2f7;padding:4px 12px;border-radius:6px;">{{ $email }}</span>
                      </td>
                    </tr>
                  </table>
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:12px;">
                    <tr><td style="border-top:1px solid #e2e8f0;font-size:0;line-height:0;">&nbsp;</td></tr>
                  </table>
                  <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                      <td style="font-size:12px;color:#718096;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Password</td>
                      <td align="right">
                        <span style="font-size:14px;color:#1a202c;font-weight:700;font-family:'Courier New',Courier,monospace;background-color:#edf2f7;padding:4px 12px;border-radius:6px;">{{ $password }}</span>
                      </td>
                    </tr>
                  </table>

                </td>
              </tr>
            </table>

            <!-- Warning -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:28px;">
              <tr>
                <td style="background-color:#fffbeb;border:1px solid #fcd34d;border-radius:10px;padding:14px 18px;">
                  <p style="margin:0;font-size:13px;color:#92400e;line-height:1.6;">
                    &#9888;&#65039; Segera ganti password Anda setelah login pertama kali.
                  </p>
                </td>
              </tr>
            </table>

            <!-- CTA -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:8px;">
              <tr>
                <td align="center">
                  <a href="{{ url('/login') }}" style="display:inline-block;background-color:#1a3a8f;color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:12px;font-size:15px;font-weight:700;">Login ke Sistem Alumni &rarr;</a>
                </td>
              </tr>
            </table>
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:28px;">
              <tr>
                <td align="center" style="font-size:12px;color:#a0aec0;padding-top:8px;word-break:break-all;">
                  {{ url('/login') }}
                </td>
              </tr>
            </table>

            <p style="margin:0;font-size:14px;color:#4a5568;line-height:1.7;">
              Jika ada pertanyaan, silakan hubungi pihak sekolah.
            </p>

          </td>
        </tr>

        <!-- FOOTER -->
        <tr>
          <td style="background-color:#f7fafc;border-top:1px solid #e2e8f0;padding:20px 40px;text-align:center;">
            <p style="margin:0;font-size:12px;color:#a0aec0;">&copy; {{ date('Y') }} {{ $sekolah }} &middot; Email ini dikirim otomatis, jangan dibalas.</p>
          </td>
        </tr>

      </table>

    </td>
  </tr>
</table>

</body>
</html>