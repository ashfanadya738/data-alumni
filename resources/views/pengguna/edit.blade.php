@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')
@section('breadcrumb', 'Edit Pengguna')

@section('content')
<style>
:root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
*{box-sizing:border-box;}
.form-wrap{max-width:780px;margin:0 auto;}
.form-card{background:var(--white);border-radius:20px;border:1px solid rgba(212,184,150,.2);box-shadow:0 4px 32px rgba(74,48,32,.1);overflow:hidden;display:flex;min-height:520px;}
.f-sidebar{width:230px;flex-shrink:0;background:var(--c5);padding:36px 28px;display:flex;flex-direction:column;position:relative;overflow:hidden;}
.f-sidebar::before{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.04);top:-80px;right:-80px;}
.f-sidebar::after{content:'';position:absolute;width:140px;height:140px;border-radius:50%;background:rgba(212,184,150,.05);bottom:30px;left:-40px;}
.fs-tag{font-size:.62rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.15em;font-weight:600;margin-bottom:20px;position:relative;z-index:1;}
.fs-title{font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:600;color:var(--white);line-height:1.25;margin-bottom:8px;position:relative;z-index:1;}
.fs-title em{font-style:italic;color:var(--c2);}
.fs-sub{font-size:.78rem;color:rgba(255,255,255,.4);line-height:1.65;margin-bottom:24px;position:relative;z-index:1;}
.fs-info{background:rgba(212,184,150,.08);border:1px solid rgba(212,184,150,.15);border-radius:12px;padding:14px;position:relative;z-index:1;}
.fs-info-name{font-size:.9rem;font-weight:600;color:var(--c2);margin-bottom:3px;}
.fs-info-role{font-size:.72rem;color:rgba(255,255,255,.4);}
.fs-ava{width:44px;height:44px;border-radius:10px;background:var(--c3);display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;color:#fff;margin-bottom:10px;}

.f-area{flex:1;padding:36px;overflow-y:auto;}
.f-head{margin-bottom:24px;}
.f-eyebrow{display:inline-flex;align-items:center;gap:6px;background:var(--c1);border:1px solid var(--c2);color:var(--c4);font-size:.68rem;font-weight:600;padding:4px 12px;border-radius:50px;margin-bottom:10px;text-transform:uppercase;letter-spacing:.06em;}
.f-eyebrow-dot{width:4px;height:4px;border-radius:50%;background:var(--c3);}
.f-title{font-family:'Cormorant Garamond',serif;font-size:1.4rem;font-weight:600;color:var(--c5);margin-bottom:4px;}
.f-sub{font-size:.82rem;color:var(--muted);}

.err-box{background:#FEF0EE;border:1px solid #F4B8B0;border-radius:12px;padding:12px 16px;margin-bottom:20px;font-size:.82rem;color:#A1200F;}
.err-box ul{margin:0;padding-left:16px;}

.f-sec{display:flex;align-items:center;gap:10px;margin:20px 0 14px;}
.f-sec span{font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--c2);white-space:nowrap;}
.f-sec::before,.f-sec::after{content:'';flex:1;height:1px;background:rgba(212,184,150,.3);}

.fg{margin-bottom:14px;}
.fg label{display:block;font-size:.7rem;font-weight:600;color:var(--c4);text-transform:uppercase;letter-spacing:.06em;margin-bottom:5px;}
.fg label .req{color:#DC2626;}
.fhint{font-size:.7rem;color:var(--muted);margin-top:3px;}
.finput,.fselect{width:100%;padding:10px 14px;border:1.5px solid rgba(212,184,150,.35);border-radius:10px;font-size:.875rem;color:var(--text);background:var(--c0);font-family:'Outfit',sans-serif;transition:border-color .2s,box-shadow .2s;outline:none;appearance:none;}
.finput:focus,.fselect:focus{border-color:var(--c3);background:var(--white);box-shadow:0 0 0 3px rgba(176,128,96,.1);}
.finput.err,.fselect.err{border-color:#DC2626;}
.ferr{font-size:.7rem;color:#DC2626;margin-top:3px;}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:14px;}

.btn-row{display:flex;justify-content:space-between;align-items:center;margin-top:24px;padding-top:20px;border-top:1px solid rgba(212,184,150,.2);}
.btn-cancel{font-size:.82rem;color:var(--muted);text-decoration:none;font-weight:500;transition:color .2s;}
.btn-cancel:hover{color:var(--c4);}
.btn-save{display:inline-flex;align-items:center;gap:8px;padding:11px 28px;border-radius:50px;background:var(--c4);color:var(--white);border:none;font-size:.875rem;font-weight:500;cursor:pointer;font-family:'Outfit',sans-serif;transition:all .2s;box-shadow:0 4px 16px rgba(133,96,64,.3);}
.btn-save:hover{background:var(--c5);transform:translateY(-1px);}

@media(max-width:700px){.form-card{flex-direction:column;}.f-sidebar{width:100%;padding:24px 20px;}.frow{grid-template-columns:1fr;}.f-area{padding:24px 20px;}}
</style>

<div class="form-wrap">
<div class="form-card">

    <div class="f-sidebar">
        <div class="fs-tag">Edit Pengguna</div>
        <div class="fs-title">Edit <em>Pengguna</em></div>
        <p class="fs-sub">Ubah informasi akun dan role pengguna sistem.</p>
        <div class="fs-info">
            <div class="fs-ava">{{ strtoupper(substr($pengguna->nama_pengguna, 0, 1)) }}</div>
            <div class="fs-info-name">{{ $pengguna->nama_pengguna }}</div>
            <div class="fs-info-role">
                @php $rMap=['superadmin'=>'Super Admin','admin_smp'=>'Admin SMP','guru_smp'=>'Guru SMP','admin_sekolah_luar'=>'Admin Sekolah Luar']; @endphp
                {{ $rMap[$pengguna->jenis_pengguna] ?? $pengguna->jenis_pengguna }}
            </div>
        </div>
    </div>

    <div class="f-area">
        <div class="f-head">
            <div class="f-eyebrow"><span class="f-eyebrow-dot"></span> Edit Pengguna</div>
            <div class="f-title">Edit Data Pengguna</div>
            <div class="f-sub">Mengubah data: <strong style="color:var(--c4);">{{ $pengguna->nama_pengguna }}</strong></div>
        </div>

        @if($errors->any())
        <div class="err-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('pengguna.update', $pengguna->id_pengguna) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="f-sec"><span>Informasi Akun</span></div>

        <div class="fg">
            <label>Nama Lengkap <span class="req">*</span></label>
            <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna', $pengguna->nama_pengguna) }}"
                class="finput {{ $errors->has('nama_pengguna') ? 'err' : '' }}"
                placeholder="Nama lengkap pengguna" required>
            @error('nama_pengguna')<div class="ferr">{{ $message }}</div>@enderror
        </div>

        <div class="frow">
            <div class="fg">
                <label>Email <span class="req">*</span></label>
                <input type="email" name="email" value="{{ old('email', $pengguna->email) }}"
                    class="finput {{ $errors->has('email') ? 'err' : '' }}"
                    placeholder="contoh@email.com" required>
                <div class="fhint">Digunakan untuk login ke sistem</div>
                @error('email')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>Kata Sandi Baru</label>
                <input type="password" name="kata_sandi"
                    class="finput {{ $errors->has('kata_sandi') ? 'err' : '' }}"
                    placeholder="Kosongkan jika tidak diubah">
                <div class="fhint">Kosongkan jika tidak ingin mengubah</div>
                @error('kata_sandi')<div class="ferr">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="f-sec"><span>Role & Akses</span></div>

        <div class="frow">
            <div class="fg">
                <label>Jenis Pengguna <span class="req">*</span></label>
                <select name="jenis_pengguna" class="fselect {{ $errors->has('jenis_pengguna') ? 'err' : '' }}" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="superadmin"         {{ old('jenis_pengguna', $pengguna->jenis_pengguna)=='superadmin'         ?'selected':'' }}>Super Admin</option>
                    <option value="admin_smp"          {{ old('jenis_pengguna', $pengguna->jenis_pengguna)=='admin_smp'          ?'selected':'' }}>Admin SMP</option>
                    <option value="guru_smp"           {{ old('jenis_pengguna', $pengguna->jenis_pengguna)=='guru_smp'           ?'selected':'' }}>Guru SMP</option>
                    <option value="admin_sekolah_luar" {{ old('jenis_pengguna', $pengguna->jenis_pengguna)=='admin_sekolah_luar' ?'selected':'' }}>Admin Sekolah Luar</option>
                </select>
                @error('jenis_pengguna')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>Sekolah</label>
                <select name="id_sekolah" class="fselect {{ $errors->has('id_sekolah') ? 'err' : '' }}">
                    <option value="">-- Pilih Sekolah --</option>
                    @foreach($sekolahList as $s)
                        <option value="{{ $s->id_sekolah }}" {{ old('id_sekolah', $pengguna->id_sekolah)==$s->id_sekolah?'selected':'' }}>
                            {{ $s->nama_sekolah }}
                        </option>
                    @endforeach
                </select>
                <div class="fhint">Opsional untuk superadmin / admin sekolah luar</div>
                @error('id_sekolah')<div class="ferr">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="btn-row">
            <a href="{{ route('pengguna.index') }}" class="btn-cancel">← Batal</a>
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </div>

        </form>
    </div>
</div>
</div>
@endsection