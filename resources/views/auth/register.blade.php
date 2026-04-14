<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Sekolah | Modern</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0a365c;  /* Biru aesthetic polos */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
        }

        .card-modern {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border-radius: 2.5rem;
            box-shadow: 0 30px 50px -15px rgba(0, 15, 35, 0.6);
            width: 100%;
            max-width: 860px;
            padding: 2rem 2.2rem;
            transition: all 0.2s ease;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem 1.5rem;
        }

        .full-width {
            grid-column: span 2;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1.2rem;
            margin-top: 0.5rem;
        }

        .section-step {
            background: #0a4c8a;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 6px 12px rgba(7, 64, 135, 0.2);
        }

        .section-title h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #0a2c4e;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .divider-light {
            height: 1px;
            background: linear-gradient(90deg, transparent, #cbd5e1, transparent);
            margin: 1.2rem 0 1rem 0;
        }

        label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #1e3a5f;
            display: block;
            margin-bottom: 0.25rem;
        }

        .input-field, select, input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 0.6rem 0.8rem;
            font-size: 0.85rem;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 1rem;
            transition: all 0.15s;
            color: #0b2b40;
        }

        .input-field:focus, select:focus, input:focus {
            border-color: #0f5b9c;
            box-shadow: 0 0 0 3px rgba(18, 112, 204, 0.15);
            outline: none;
        }

        .readonly-style {
            background: #f1f5f9;
            border-color: #d1d9e6;
            color: #3a4e6b;
            font-weight: 500;
            cursor: default;
        }

        .hint-text {
            font-size: 0.65rem;
            color: #5e6f8d;
            margin-top: 0.2rem;
            margin-left: 0.3rem;
        }

        .btn-primary {
            background: #0a4c8a;
            color: white;
            border: none;
            padding: 0.7rem 2rem;
            border-radius: 2rem;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
            box-shadow: 0 10px 20px -7px #083358;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #0c3f70;
            transform: scale(1.02);
            box-shadow: 0 15px 25px -8px #05203b;
        }

        .btn-link {
            color: #2d4b75;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .btn-link:hover {
            color: #0a4c8a;
        }

        .error-banner {
            background: #fff1f0;
            border-left: 4px solid #c7384b;
            border-radius: 1rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.8rem;
        }

        .success-notif {
            position: fixed;
            top: 1rem;
            right: 1rem;
            background: #1f7b4d;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 2rem;
            box-shadow: 0 15px 25px -8px #0f452b;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            z-index: 999;
            max-width: 350px;
        }

        /* Header di tengah */
        .header-center {
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .header-center h1 {
            color: white;
            font-size: 2rem;
            font-weight: 600;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
            margin-bottom: 0.2rem;
        }

        .header-center p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            font-weight: 400;
        }

        /* icon kecil dalam header */
        .header-icon {
            background: rgba(255, 255, 255, 0.2);
            width: 56px;
            height: 56px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.8rem auto;
            backdrop-filter: blur(4px);
        }
    </style>
</head>
<body>

{{-- notifikasi sukses --}}
@if(session('success'))
<div class="success-notif" id="successNotif">
    <div style="background:rgba(255,255,255,0.2); border-radius:50%; width:30px; height:30px; display:flex; align-items:center; justify-content:center;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
    </div>
    <div>
        <strong style="font-size:0.9rem;">Pendaftaran Berhasil!</strong><br>
        <span style="font-size:0.75rem; opacity:0.9;">{{ session('success') }}</span>
        <div style="font-size:0.7rem; margin-top:4px;">Redirect <span id="countdown" style="font-weight:bold;">5</span> detik</div>
    </div>
</div>
<script>
    let detik = 5;
    const cd = document.getElementById('countdown');
    const tm = setInterval(() => {
        detik--;
        if(cd) cd.innerText = detik;
        if(detik <= 0) {
            clearInterval(tm);
            window.location.href = '{{ route("login") }}';
        }
    }, 1000);
</script>
@endif

{{-- notif error --}}
@if(session('error'))
<div class="success-notif" style="background:#b23b3b;">
    <div style="background:rgba(255,255,255,0.2); border-radius:50%; width:30px; height:30px; display:flex; align-items:center; justify-content:center;">⚠️</div>
    <div style="font-size:0.85rem;">{{ session('error') }}</div>
</div>
@endif



{{-- card utama --}}
<div class="card-modern">

    @if($errors->any())
    <div class="error-banner">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:5px;">
            <span style="background:#c7384b; color:white; width:20px; height:20px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:12px;">!</span>
            <span style="font-weight:600; color:#9a2b2b;">Terdapat {{ $errors->count() }} kesalahan</span>
        </div>
        <ul style="margin-left:30px; color:#a13b3b;">
            @foreach($errors->all() as $e) <li style="list-style:disc;">{{ $e }}</li> @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('register.sekolah.store') }}">
        @csrf
        {{-- HEADER TENGAH (tulisan Daftar Sekolah di tengah) --}}
<div class="header-center">
    <div class="header-icon">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2">
            <path d="M12 14l9-5-9-5-9 5 9 5z"/>
            <path d="M12 14l6.16-3.422A12.083 12.083 0 0121 13c0 5.523-4.477 10-9 10S3 18.523 3 13c0-.67.054-1.327.157-1.968L12 14z"/>
        </svg>
    </div>
    <h1>Daftar Sekolah</h1>
    <p>Ajukan permohonan bergabung</p>
</div>

        {{-- SEKSI 1 : INFORMASI SEKOLAH --}}
        <div class="section-title">
            <span class="section-step">1</span>
            <h3>INFORMASI SEKOLAH</h3>
        </div>
        

        <div class="form-grid">
            {{-- Kode Permohonan --}}
            <div>
                <label>Kode Permohonan</label>
                <input type="text" value="(Otomatis sistem)" readonly class="readonly-style">
            </div>
            {{-- Tanggal --}}
            <div>
                <label>Tanggal</label>
                <input type="text" value="{{ date('d M Y') }}" readonly class="readonly-style">
            </div>
            {{-- Nama Sekolah --}}
            <div>
                <label>Nama Sekolah <span style="color:#c7384b;">*</span></label>
                <input type="text" name="nama_sekolah" id="nama_sekolah" value="{{ old('nama_sekolah') }}" placeholder="SMP Negeri 1 Jakarta" class="input-field @error('nama_sekolah') border-red-400 @enderror">
                @error('nama_sekolah') <div class="hint-text" style="color:#c7384b;">{{ $message }}</div> @enderror
            </div>
            {{-- Jenjang (readonly) --}}
            <div>
                <label>Jenjang Sekolah</label>
                <input type="text" value="SMP" readonly class="readonly-style">
                <input type="hidden" name="jenjang_sekolah" value="SMP">
            </div>
            {{-- Provinsi --}}
            <div>
                <label>Provinsi <span style="color:#c7384b;">*</span></label>
                <select name="provinsiID" id="provinsiID" class="input-field @error('provinsiID') border-red-400 @enderror">
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach($provinsi as $prov)
                        <option value="{{ $prov->provinsiID }}" {{ old('provinsiID') == $prov->provinsiID ? 'selected' : '' }}>{{ $prov->nama_provinsi }}</option>
                    @endforeach
                </select>
                @error('provinsiID') <div class="hint-text" style="color:#c7384b;">{{ $message }}</div> @enderror
            </div>
            {{-- Kabupaten --}}
            <div>
                <label>Kabupaten/Kota <span style="color:#c7384b;">*</span></label>
                <select name="kabupatenID" id="kabupatenID" class="input-field @error('kabupatenID') border-red-400 @enderror">
                    <option value="">-- Pilih Provinsi dulu --</option>
                </select>
                @error('kabupatenID') <div class="hint-text" style="color:#c7384b;">{{ $message }}</div> @enderror
            </div>
            {{-- Kecamatan opsional --}}
            <div>
                <label>Kecamatan <span style="font-weight:400;">(opsional)</span></label>
                <select name="kecamatanID" id="kecamatanID" class="input-field">
                    <option value="">-- Pilih Kabupaten dulu --</option>
                </select>
            </div>
            {{-- Desa opsional --}}
            <div>
                <label>Desa/Kelurahan <span style="font-weight:400;">(opsional)</span></label>
                <select name="desaID" id="desaID" class="input-field">
                    <option value="">-- Pilih Kecamatan dulu --</option>
                </select>
            </div>
            {{-- Email Kontak --}}
            <div>
                <label>Email Kontak <span style="color:#c7384b;">*</span></label>
                <input type="email" name="email_kontak" id="email_kontak" value="{{ old('email_kontak') }}" placeholder="email@sekolah.com" class="input-field @error('email_kontak') border-red-400 @enderror">
                <div class="hint-text">Untuk komunikasi permohonan</div>
                @error('email_kontak') <div class="hint-text" style="color:#c7384b;">{{ $message }}</div> @enderror
            </div>
            {{-- Nomor Kontak --}}
            <div>
                <label>Nomor Kontak <span style="color:#c7384b;">*</span></label>
                <input type="text" name="no_kontak" id="no_kontak" value="{{ old('no_kontak') }}" placeholder="08xxxxxxxxxx" class="input-field @error('no_kontak') border-red-400 @enderror">
                <div class="hint-text">Nomor yang bisa dihubungi</div>
                @error('no_kontak') <div class="hint-text" style="color:#c7384b;">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="divider-light"></div>

        {{-- SEKSI 2 : AKUN ADMIN SEKOLAH --}}
        <div class="section-title">
            <span class="section-step">2</span>
            <h3>AKUN ADMIN SEKOLAH</h3>
        </div>

        <div class="form-grid">
            {{-- Nama Lengkap --}}
            <div>
                <label>Nama Lengkap <span style="color:#c7384b;">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autocomplete="name" class="input-field @error('name') border-red-400 @enderror">
                @error('name') <div class="hint-text" style="color:#c7384b;">{{ $message }}</div> @enderror
            </div>
            {{-- Email --}}
            <div>
                <label>Email <span style="color:#c7384b;">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="username" class="input-field @error('email') border-red-400 @enderror">
                @error('email') <div class="hint-text" style="color:#c7384b;">{{ $message }}</div> @enderror
            </div>
            {{-- Password --}}
            <div>
                <label>Password <span style="color:#c7384b;">*</span></label>
                <input type="password" name="password" id="password" required autocomplete="new-password" class="input-field @error('password') border-red-400 @enderror">
                @error('password') <div class="hint-text" style="color:#c7384b;">{{ $message }}</div> @enderror
            </div>
            {{-- Konfirmasi Password --}}
            <div>
                <label>Konfirmasi Password <span style="color:#c7384b;">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password" class="input-field">
            </div>
        </div>

        {{-- Tombol aksi --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem;">
            <a href="{{ route('login') }}" class="btn-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            <button type="submit" class="btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Daftar & Kirim
            </button>
        </div>
    </form>
</div>



<script>
$(function() {
    function loadData(url, target, placeholder, selectedVal) {
        $.ajax({ url, type:'GET', dataType:'json',
            success: function(res) {
                let html = '<option value="">'+placeholder+'</option>';
                res.forEach(item => {
                    let id = item.kabupatenID || item.kecamatanID || item.desaID || item.id;
                    let nama = item.nama_kabupaten || item.nama_kecamatan || item.nama_desa || item.nama;
                    let sel = (selectedVal && selectedVal == id) ? 'selected' : '';
                    html += `<option value="${id}" ${sel}>${nama}</option>`;
                });
                $(target).html(html);
            },
            error: () => $(target).html('<option value="">❌ gagal</option>')
        });
    }

    $('#provinsiID').change(function() {
        let pid = $(this).val();
        $('#kabupatenID').html('<option value="">-- Pilih Provinsi dulu --</option>');
        $('#kecamatanID').html('<option value="">-- Pilih Kabupaten dulu --</option>');
        $('#desaID').html('<option value="">-- Pilih Kecamatan dulu --</option>');
        if(pid) loadData('/indoregion/kabupaten?provinsiID='+pid, '#kabupatenID', '-- Pilih Kabupaten --', '{{ old("kabupatenID") }}');
    });

    $('#kabupatenID').change(function() {
        let kid = $(this).val();
        $('#kecamatanID').html('<option value="">-- Pilih Kabupaten dulu --</option>');
        $('#desaID').html('<option value="">-- Pilih Kecamatan dulu --</option>');
        if(kid) loadData('/indoregion/kecamatan?kabupatenID='+kid, '#kecamatanID', '-- Pilih Kecamatan --', '{{ old("kecamatanID") }}');
    });

    $('#kecamatanID').change(function() {
        let cid = $(this).val();
        $('#desaID').html('<option value="">-- Pilih Kecamatan dulu --</option>');
        if(cid) loadData('/indoregion/desa?kecamatanID='+cid, '#desaID', '-- Pilih Desa --', '{{ old("desaID") }}');
    });

    @if(old('provinsiID'))
        $('#provinsiID').val('{{ old("provinsiID") }}').trigger('change');
        @if(old('kabupatenID'))
            setTimeout(() => $('#kabupatenID').val('{{ old("kabupatenID") }}').trigger('change'), 400);
        @endif
        @if(old('kecamatanID'))
            setTimeout(() => $('#kecamatanID').val('{{ old("kecamatanID") }}').trigger('change'), 700);
        @endif
        @if(old('desaID'))
            setTimeout(() => $('#desaID').val('{{ old("desaID") }}'), 1000);
        @endif
    @endif
});
</script>

</body>
</html>