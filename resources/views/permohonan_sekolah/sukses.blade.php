<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - SiAlum</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background: #f0f4f8; }
        .card { background: white; max-width: 500px; margin: auto; padding: 30px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h1 { color: #2c5f2d; }
        .btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #7c4a1e; color: white; text-decoration: none; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>✅ Pembayaran Berhasil!</h1>
        <p>Order ID: <strong>{{ $orderId }}</strong></p>
        <p>Kode lisensi dan akses login akan dikirim ke email Anda dalam beberapa menit.</p>
        <p>Silakan cek inbox (atau folder spam) Anda.</p>
        <a href="{{ url('/lisensi/aktivasi') }}" class="btn">Login Sekarang</a>
    </div>
</body>
</html>