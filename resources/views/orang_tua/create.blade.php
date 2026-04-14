@extends('layouts.app')
@section('title', 'Tambah Data Orang Tua')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }
.v1-wrap {
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    background: #f0f4f8;
    display: flex; align-items: flex-start; justify-content: center;
    padding: 2rem 1rem;
}
.v1-card {
    width: 100%; max-width: 920px;
    background: white; border-radius: 20px;
    box-shadow: 0 8px 40px rgba(15,30,60,0.11);
    overflow: hidden; display: flex; min-height: 600px;
}
.v1-sidebar {
    width: 240px; flex-shrink: 0;
    background: linear-gradient(160deg, #0f2557 0%, #1a3a8f 100%);
    padding: 2.5rem 2rem;
    display: flex; flex-direction: column;
    position: relative; overflow: hidden;
}
.v1-sidebar::before {
    content: ''; position: absolute;
    width: 220px; height: 220px; border-radius: 50%;
    background: rgba(255,255,255,0.04); top: -80px; right: -80px;
}
.v1-slogo { font-size: 11px; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 2.5px; font-weight: 700; margin-bottom: 1.75rem; }
.v1-stitle { font-size: 20px; font-weight: 800; color: white; line-height: 1.3; margin-bottom: 0.75rem; }
.v1-ssub { font-size: 13px; color: rgba(255,255,255,0.4); line-height: 1.7; margin-bottom: 2rem; }
.v1-slist { flex: 1; display: flex; flex-direction: column; gap: 6px; }
.v1-slist-item {
    font-size: 12px; color: rgba(255,255,255,0.5);
    padding: 9px 12px; border-radius: 8px;
    background: rgba(255,255,255,0.05); line-height: 1.5;
}
.v1-slist-item strong { display: block; color: rgba(255,255,255,0.8); font-weight: 600; margin-bottom: 1px; }

.v1-form-area { flex: 1; padding: 2.5rem; overflow-y: auto; }
.v1-fheader { margin-bottom: 1.75rem; }
.v1-badge {
    display: inline-block; background: #eef4ff; color: #1a3a8f;
    font-size: 10px; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1.5px; padding: 3px 10px; border-radius: 20px; margin-bottom: 8px;
}
.v1-ftitle { font-size: 19px; font-weight: 800; color: #0f2557; margin: 0; }
.v1-fsub   { font-size: 13px; color: #94a3b8; margin-top: 3px; }

.v1-note {
    background: #eff6ff; border: 1px solid #bfdbfe;
    border-radius: 9px; padding: 10px 13px;
    font-size: 12.5px; color: #1d4ed8; margin-bottom: 1.5rem;
}

.v1-sec {
    display: flex; align-items: center; gap: 10px;
    margin: 1.4rem 0 1.1rem;
}
.v1-sec span { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #94a3b8; white-space: nowrap; }
.v1-sec::before, .v1-sec::after { content: ''; flex: 1; height: 1px; background: #e8edf3; }

.fg { margin-bottom: 1rem; }
.fg label { display: block; font-size: 11.5px; font-weight: 700; color: #4a5568; text-transform: uppercase; letter-spacing: 0.7px; margin-bottom: 5px; }
.fg label .req { color: #e53e3e; }
.fi, .ft {
    width: 100%; padding: 9px 13px;
    border: 1.5px solid #e2e8f0; border-radius: 9px;
    font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif;
    color: #2d3748; background: #fafbfc;
    transition: border-color 0.2s, box-shadow 0.2s; outline: none;
}
.fi:focus, .ft:focus { border-color: #4f8ef7; background: white; box-shadow: 0 0 0 3px rgba(79,142,247,0.1); }
.fi.is-invalid { border-color: #e53e3e; }
.ferr { font-size: 11px; color: #e53e3e; margin-top: 3px; }
.frow3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }

.v1-foot { display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #f0f4f8; }
.btn-cancel { font-size: 13px; color: #94a3b8; text-decoration: none; font-weight: 500; transition: color 0.2s; }
.btn-cancel:hover { color: #64748b; }
.btn-save {
    background: linear-gradient(135deg, #1a3a8f, #4f8ef7);
    border: none; padding: 10px 26px; border-radius: 9px;
    font-size: 13px; font-weight: 700; color: white; cursor: pointer;
    font-family: 'Plus Jakarta Sans', sans-serif;
    box-shadow: 0 3px 10px rgba(26,58,143,0.3); transition: all 0.2s;
}
.btn-save:hover { transform: translateY(-1px); box-shadow: 0 5px 16px rgba(26,58,143,0.38); }

.err-box {
    background: #fff5f5; border: 1px solid #fecaca;
    border-radius: 9px; padding: 11px 14px; margin-bottom: 1.5rem;
    font-size: 12.5px; color: #b91c1c;
}
.err-box ul { margin: 0; padding-left: 16px; }

@media (max-width: 700px) {
    .v1-card { flex-direction: column; }
    .v1-sidebar { width: 100%; padding: 1.5rem; }
    .frow3 { grid-template-columns: 1fr; }
}
</style>

<div class="v1-wrap">
<div class="v1-card">

    <div class="v1-sidebar">
        <div class="v1-slogo">Orang Tua / Wali</div>
        <div class="v1-stitle">Tambah Data Orang Tua</div>
        <div class="v1-ssub">Lengkapi data orang tua atau wali siswa alumni.</div>
        <div class="v1-slist">
            <div class="v1-slist-item">
                <strong>Data Ayah</strong>Nama, pekerjaan & no HP
            </div>
            <div class="v1-slist-item">
                <strong>Data Ibu</strong>Nama, pekerjaan & no HP
            </div>
            <div class="v1-slist-item">
                <strong>Data Wali</strong>Opsional, bila ada wali selain orang tua
            </div>
            <div class="v1-slist-item">
                <strong>Alamat</strong>Alamat lengkap tempat tinggal
            </div>
        </div>
    </div>

    <div class="v1-form-area">

        @if($errors->any())
        <div class="err-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        @if(session('success'))
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:9px;padding:10px 13px;margin-bottom:1.5rem;font-size:12.5px;color:#166534;">
            {{ session('success') }}
        </div>
        @endif

        <div class="v1-fheader">
            <div class="v1-badge">Formulir Orang Tua</div>
            <h2 class="v1-ftitle">Data Orang Tua / Wali</h2>
            <p class="v1-fsub">Masukkan data orang tua atau wali siswa alumni</p>
        </div>

        <div class="v1-note">
            Data orang tua dapat ditambahkan terlebih dahulu tanpa mengaitkan dengan alumni.
        </div>

        <form action="{{ route('orang_tua.store') }}" method="POST" id="orangTuaForm">
        @csrf

        <div class="v1-sec"><span>Data Ayah</span></div>
        <div class="frow3">
            <div class="fg">
                <label>Nama Ayah <span class="req">*</span></label>
                <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}"
                    class="fi @error('nama_ayah') is-invalid @enderror" placeholder="Nama lengkap ayah">
                @error('nama_ayah')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>Pekerjaan <span class="req">*</span></label>
                <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}"
                    class="fi @error('pekerjaan_ayah') is-invalid @enderror" placeholder="PNS, Wiraswasta, dll">
                @error('pekerjaan_ayah')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>No HP <span class="req">*</span></label>
                <input type="text" name="no_hp_ayah" id="no_hp_ayah" value="{{ old('no_hp_ayah') }}"
                    class="fi @error('no_hp_ayah') is-invalid @enderror" placeholder="081234567890">
                @error('no_hp_ayah')<div class="ferr">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="v1-sec"><span>Data Ibu</span></div>
        <div class="frow3">
            <div class="fg">
                <label>Nama Ibu <span class="req">*</span></label>
                <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}"
                    class="fi @error('nama_ibu') is-invalid @enderror" placeholder="Nama lengkap ibu">
                @error('nama_ibu')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>Pekerjaan <span class="req">*</span></label>
                <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}"
                    class="fi @error('pekerjaan_ibu') is-invalid @enderror" placeholder="IRT, PNS, Guru, dll">
                @error('pekerjaan_ibu')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>No HP <span class="req">*</span></label>
                <input type="text" name="no_hp_ibu" id="no_hp_ibu" value="{{ old('no_hp_ibu') }}"
                    class="fi @error('no_hp_ibu') is-invalid @enderror" placeholder="081234567890">
                @error('no_hp_ibu')<div class="ferr">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="v1-sec"><span>Data Wali <span style="font-weight:400;color:#c0ccd8;letter-spacing:0;text-transform:none;font-size:11px">(opsional)</span></span></div>
        <div class="frow3">
            <div class="fg">
                <label>Nama Wali</label>
                <input type="text" name="nama_wali" value="{{ old('nama_wali') }}"
                    class="fi @error('nama_wali') is-invalid @enderror" placeholder="Nama lengkap wali">
                @error('nama_wali')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>Hubungan</label>
                <input type="text" name="hubungan_wali" value="{{ old('hubungan_wali') }}"
                    class="fi @error('hubungan_wali') is-invalid @enderror" placeholder="Paman, Bibi, dll">
                @error('hubungan_wali')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>No HP</label>
                <input type="text" name="no_hp_wali" id="no_hp_wali" value="{{ old('no_hp_wali') }}"
                    class="fi @error('no_hp_wali') is-invalid @enderror" placeholder="081234567890">
                @error('no_hp_wali')<div class="ferr">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="v1-sec"><span>Alamat</span></div>
        <div class="fg">
            <label>Alamat Lengkap <span class="req">*</span></label>
            <textarea name="alamat" rows="3" id="alamat"
                class="ft @error('alamat') is-invalid @enderror"
                placeholder="Alamat lengkap tempat tinggal orang tua / wali">{{ old('alamat') }}</textarea>
            @error('alamat')<div class="ferr">{{ $message }}</div>@enderror
        </div>

        <div class="v1-foot">
            <a href="{{ route('orang_tua.index') }}" class="btn-cancel">← Batal</a>
            <button type="submit" class="btn-save">Simpan Data</button>
        </div>

        </form>
    </div>
</div>
</div>

<script>
document.querySelectorAll('#no_hp_ayah, #no_hp_ibu, #no_hp_wali').forEach(function(el) {
    el.addEventListener('input', function() {
        let val = this.value.replace(/[^\d]/g, '');
        if (val.length > 0 && !val.startsWith('0')) val = '0' + val;
        this.value = val;
    });
});
document.getElementById('orangTuaForm').addEventListener('submit', function(e) {
    let valid = true;
    this.querySelectorAll('[required]').forEach(function(f) {
        if (!f.value.trim()) { f.style.borderColor = '#e53e3e'; valid = false; }
        else f.style.borderColor = '';
    });
    if (!valid) {
        e.preventDefault();
        const firstErr = this.querySelector('[style*="e53e3e"]');
        if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
document.querySelectorAll('input, textarea').forEach(function(el) {
    el.addEventListener('input', function() {
        if (this.style.borderColor) this.style.borderColor = '';
    });
});
</script>
@endsection