<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Permintaan Langganan Ditolak</title>
</head>
<body style="margin:0;padding:0;background-color:#f0f4f8;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f0f4f8;padding:40px 0;">
  <tr>
    <td align="center">

      <table width="580" cellpadding="0" cellspacing="0" border="0" style="max-width:580px;width:100%;background-color:#ffffff;border-radius:16px;overflow:hidden;">

        <!-- HEADER -->
        <tr>
          <td style="background-color:#991B1B;padding:36px 40px;text-align:center;">
            <p style="margin:0 0 6px 0;font-size:28px;">&#10060;</p>
            <p style="margin:0 0 6px 0;font-size:20px;font-weight:700;color:#ffffff;">Permintaan Langganan Ditolak</p>
            <p style="margin:0;font-size:13px;color:rgba(255,255,255,0.75);">SiAlum</p>
          </td>
        </tr>

        <!-- BODY -->
        <tr>
          <td style="padding:36px 40px;">

            <p style="margin:0 0 12px 0;font-size:16px;font-weight:600;color:#1a202c;">Halo, {{ $pengguna->nama_pengguna }}!</p>

            <p style="margin:0 0 24px 0;font-size:14px;color:#4a5568;line-height:1.7;">
              Maaf, permintaan langganan AI kamu tidak dapat diproses saat ini.
            </p>

            @if($langganan->catatan_superadmin)
            <!-- Reason box -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:24px;">
              <tr>
                <td style="background-color:#FEF2F2;border-left:4px solid #FCA5A5;border-radius:6px;padding:14px 18px;">
                  <p style="margin:0 0 6px 0;font-size:13px;font-weight:700;color:#991B1B;">Alasan Penolakan:</p>
                  <p style="margin:0;font-size:14px;color:#7F1D1D;line-height:1.7;">{{ $langganan->catatan_superadmin }}</p>
                </td>
              </tr>
            </table>
            @endif

            <!-- Info note -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:28px;">
              <tr>
                <td style="background-color:#fffbeb;border:1px solid #fcd34d;border-radius:10px;padding:14px 18px;">
                  <p style="margin:0;font-size:13px;color:#92400e;line-height:1.6;">
                    &#128161; Silakan upload ulang bukti transfer yang valid melalui dashboard kamu.
                  </p>
                </td>
              </tr>
            </table>

            <!-- CTA -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:28px;">
              <tr>
                <td align="center">
                  <a href="{{ url('/login') }}" style="display:inline-block;background-color:#991B1B;color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:12px;font-size:15px;font-weight:700;">Buka Dashboard &rarr;</a>
                </td>
              </tr>
            </table>

            <p style="margin:0;font-size:14px;color:#4a5568;line-height:1.7;">
              Jika ada pertanyaan, silakan hubungi tim SiAlum melalui dashboard.
            </p>

          </td>
        </tr>

        <!-- FOOTER -->
        <tr>
          <td style="background-color:#f7fafc;border-top:1px solid #e2e8f0;padding:20px 40px;text-align:center;">
            <p style="margin:0;font-size:12px;color:#a0aec0;">&copy; {{ date('Y') }} SiAlum &middot; Email ini dikirim otomatis, jangan dibalas.</p>
          </td>
        </tr>

      </table>

    </td>
  </tr>
</table>

</body>
</html>