@extends('layouts.app')
@section('title', 'Update Profil Alumni')
@section('page-title', 'Update Profil Alumni')
@section('breadcrumb', 'Update Profil Alumni')

@section('content')
<style>
:root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
*{box-sizing:border-box;}
.dash-wrap{max-width:860px;margin:0 auto;}

.dash-top{background:var(--c5);border-radius:20px;padding:28px 32px;display:flex;align-items:center;gap:20px;margin-bottom:20px;position:relative;overflow:hidden;}
.dash-top::before{content:'';position:absolute;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.04);top:-80px;right:-60px;}
.dash-top::after{content:'';position:absolute;width:140px;height:140px;border-radius:50%;background:rgba(212,184,150,.06);bottom:-40px;left:20px;}
.dash-avatar{width:60px;height:60px;border-radius:50%;background:rgba(212,184,150,.2);border:2px solid rgba(212,184,150,.3);display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:600;color:var(--c2);flex-shrink:0;position:relative;z-index:1;}
.dash-info{position:relative;z-index:1;}
.dash-info h2{font-size:1.15rem;font-weight:600;color:var(--white);margin:0 0 4px;}
.dash-info p{font-size:.8rem;color:rgba(255,255,255,.45);margin:0;}
.dash-stats{margin-left:auto;display:flex;gap:12px;position:relative;z-index:1;}
.dash-stat{background:rgba(255,255,255,.07);border:1px solid rgba(212,184,150,.12);border-radius:12px;padding:10px 16px;text-align:center;}
.dash-stat-val{font-size:1.1rem;font-weight:600;color:var(--c2);}
.dash-stat-lbl{font-size:.65rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.06em;margin-top:2px;}

.form-card{background:var(--white);border-radius:20px;border:1px solid rgba(212,184,150,.2);box-shadow:0 4px 32px rgba(74,48,32,.08);overflow:hidden;display:flex;min-height:500px;}
.f-sidebar{width:220px;flex-shrink:0;background:var(--c5);padding:32px 24px;display:flex;flex-direction:column;position:relative;overflow:hidden;}
.f-sidebar::before{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.04);top:-70px;right:-70px;}
.fs-tag{font-size:.6rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.15em;font-weight:600;margin-bottom:16px;position:relative;z-index:1;}
.fs-title{font-size:1.15rem;font-weight:600;color:var(--white);line-height:1.3;margin-bottom:6px;position:relative;z-index:1;}
.fs-title em{font-style:italic;color:var(--c2);}
.fs-sub{font-size:.75rem;color:rgba(255,255,255,.38);line-height:1.6;margin-bottom:24px;position:relative;z-index:1;}
.fs-items{display:flex;flex-direction:column;gap:8px;position:relative;z-index:1;}
.fs-item{padding:9px 11px;border-radius:9px;background:rgba(255,255,255,.05);border:1px solid rgba(212,184,150,.08);}
.fs-item strong{display:block;font-size:.74rem;font-weight:600;color:var(--c2);margin-bottom:2px;}
.fs-item span{font-size:.68rem;color:rgba(255,255,255,.38);line-height:1.5;}

.f-area{flex:1;padding:32px;overflow-y:auto;}
.f-sec{display:flex;align-items:center;gap:10px;margin:18px 0 12px;}
.f-sec span{font-size:.62rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--c2);white-space:nowrap;}
.f-sec::before,.f-sec::after{content:'';flex:1;height:1px;background:rgba(212,184,150,.3);}

.fg{margin-bottom:12px;}
.fg label{display:block;font-size:.68rem;font-weight:600;color:var(--c4);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;}
.fg label .req{color:#DC2626;}
.finput,.fselect,.ftextarea{width:100%;padding:9px 13px;border:1.5px solid rgba(212,184,150,.35);border-radius:10px;font-size:.875rem;color:var(--text);background:var(--c0);font-family:inherit;transition:border-color .2s,box-shadow .2s;outline:none;}
.finput:focus,.fselect:focus,.ftextarea:focus{border-color:var(--c3);background:var(--white);box-shadow:0 0 0 3px rgba(176,128,96,.1);}
.finput[readonly]{background:var(--c1);color:var(--muted);cursor:default;}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:12px;}

.jenjang-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;}
.jenjang-card{border:1.5px solid rgba(212,184,150,.35);border-radius:11px;padding:10px 12px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:9px;background:var(--c0);}
.jenjang-card:hover{border-color:var(--c3);background:var(--c1);}
.jenjang-card.selected{border-color:var(--c4);background:var(--c1);box-shadow:0 0 0 3px rgba(176,128,96,.1);}
.jenjang-card input[type=radio]{display:none;}
.jenjang-label{font-size:.8rem;font-weight:600;color:var(--c5);}
.sub-jenjang{display:none;}
.sub-jenjang.show{display:block;animation:subIn .2s ease;}
@keyframes subIn{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:translateY(0)}}
.sub-box{background:var(--c0);border:1.5px solid rgba(212,184,150,.3);border-radius:11px;padding:14px;margin-bottom:10px;}

.btn-row{display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:18px;border-top:1px solid rgba(212,184,150,.2);}
.btn-back{font-size:.82rem;color:var(--muted);font-weight:500;background:none;border:1.5px solid rgba(212,184,150,.4);border-radius:50px;padding:8px 18px;cursor:pointer;font-family:inherit;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all .2s;}
.btn-back:hover{color:var(--c4);border-color:var(--c3);}
.btn-logout{font-size:.82rem;color:var(--muted);font-weight:500;background:none;border:1.5px solid rgba(212,184,150,.4);border-radius:50px;padding:8px 18px;cursor:pointer;font-family:inherit;transition:all .2s;}
.btn-logout:hover{color:#DC2626;border-color:#DC2626;}
.btn-save{display:inline-flex;align-items:center;gap:7px;padding:10px 26px;border-radius:50px;background:var(--c4);color:var(--white);border:none;font-size:.875rem;font-weight:500;cursor:pointer;font-family:inherit;transition:all .2s;box-shadow:0 4px 14px rgba(133,96,64,.28);}
.btn-save:hover{background:var(--c5);transform:translateY(-1px);}

.alert-success-custom{background:#F0FDF4;border:1px solid #BBF7D0;border-radius:12px;padding:10px 16px;margin-bottom:16px;font-size:.82rem;color:#15803D;}
.alert-error-custom{background:#FEF0EE;border:1px solid #F4B8B0;border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:.8rem;color:#A1200F;}

@media(max-width:700px){
    .form-card{flex-direction:column;}
    .f-sidebar{width:100%;padding:20px;}
    .frow,.jenjang-grid{grid-template-columns:1fr;}
    .f-area{padding:20px;}
    .dash-stats{display:none;}
    .dash-top{padding:20px;}
}
</style>

<div class="dash-wrap">

    {{-- TOP INFO --}}
    <div class="dash-top">
        <div class="dash-avatar">{{ strtoupper(substr($alumni->nama_lengkap, 0, 2)) }}</div>
        <div class="dash-info">
            <h2>{{ $alumni->nama_lengkap }}</h2>
            <p>{{ $alumni->email }} &nbsp;·&nbsp; {{ $alumni->no_telp }}</p>
        </div>
        <div class="dash-stats">
            <div class="dash-stat">
                <div class="dash-stat-val">{{ $alumni->angkatan }}</div>
                <div class="dash-stat-lbl">Angkatan</div>
            </div>
            <div class="dash-stat">
                <div class="dash-stat-val">{{ $alumni->tahun_lulus }}</div>
                <div class="dash-stat-lbl">Lulus</div>
            </div>
            <div class="dash-stat">
                <div class="dash-stat-val">{{ $alumni->jenjang_selanjutnya ?? '-' }}</div>
                <div class="dash-stat-lbl">Jenjang</div>
            </div>
        </div>
    </div>

    {{-- FORM CARD --}}
    <div class="form-card">

        {{-- Sidebar --}}
        <div class="f-sidebar">
            <div class="fs-tag">Profil Saya</div>
            <div class="fs-title">Update Data <em>Diri</em></div>
            <p class="fs-sub">Pastikan data kamu selalu up-to-date dan akurat.</p>
            <div class="fs-items">
                <div class="fs-item"><strong>Data Personal</strong><span>Nama, TTL, alamat, agama</span></div>
                <div class="fs-item"><strong>Kontak</strong><span>Telepon & email aktif</span></div>
                <div class="fs-item"><strong>Jenjang Lanjut</strong><span>Kuliah, kerja, atau wirausaha</span></div>
                <div class="fs-item"><strong>Password</strong><span>Ganti jika diperlukan</span></div>
            </div>
        </div>

        {{-- Form Area --}}
        <div class="f-area">

            @if(session('success'))
            <div class="alert-success-custom">{{ session('success') }}</div>
            @endif

            @if($errors->any())
            <div class="alert-error-custom">
                <ul style="margin:0;padding-left:16px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form action="{{ route('alumni.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- DATA PERSONAL --}}
            <div class="f-sec"><span>Data Personal</span></div>

            <div class="frow">
                <div class="fg">
                    <label>Nama Lengkap <span class="req">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $alumni->nama_lengkap) }}" class="finput" required>
                </div>
                <div class="fg">
                    <label>NISN</label>
                    <input type="text" value="{{ $alumni->nisn }}" class="finput" readonly>
                </div>
            </div>

            <div class="frow">
                <div class="fg">
                    <label>Tempat Lahir <span class="req">*</span></label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $alumni->tempat_lahir) }}" class="finput" required>
                </div>
                <div class="fg">
                    <label>Tanggal Lahir <span class="req">*</span></label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', \Carbon\Carbon::parse($alumni->tanggal_lahir)->format('Y-m-d')) }}" class="finput" required>
                </div>
            </div>

            <div class="frow">
                <div class="fg">
                    <label>Agama</label>
                    <select name="agama" class="fselect">
                        @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
                        <option value="{{ $a }}" {{ old('agama', $alumni->agama) == $a ? 'selected' : '' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="fg">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="fselect">
                        <option value="Laki-laki" {{ old('jenis_kelamin', $alumni->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $alumni->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="fg">
                <label>Alamat Domisili <span class="req">*</span></label>
                <input type="text" name="alamat_domisili" value="{{ old('alamat_domisili', $alumni->alamat_domisili) }}" class="finput" required>
            </div>

            {{-- KONTAK --}}
            <div class="f-sec"><span>Kontak</span></div>

            <div class="frow">
                <div class="fg">
                    <label>No. Telepon <span class="req">*</span></label>
                    <input type="text" name="no_telp" value="{{ old('no_telp', $alumni->no_telp) }}" class="finput" required>
                </div>
                <div class="fg">
                    <label>Email <span class="req">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $alumni->email) }}" class="finput" required>
                </div>
            </div>

            {{-- JENJANG --}}
            <div class="f-sec"><span>Jenjang Selanjutnya</span></div>

            @php $jOld = old('jenjang_selanjutnya', $alumni->jenjang_selanjutnya); @endphp
            <div class="jenjang-grid">
                <label class="jenjang-card {{ $jOld=='SMK/MA/SMA'?'selected':'' }}">
                    <input type="radio" name="jenjang_selanjutnya" value="SMK/MA/SMA" {{ $jOld=='SMK/MA/SMA'?'checked':'' }}>
                    <span class="jenjang-label">SMK / MA / SMA</span>
                </label>
                <label class="jenjang-card {{ $jOld=='Kuliah'?'selected':'' }}">
                    <input type="radio" name="jenjang_selanjutnya" value="Kuliah" {{ $jOld=='Kuliah'?'checked':'' }}>
                    <span class="jenjang-label">Kuliah</span>
                </label>
                <label class="jenjang-card {{ $jOld=='Kerja'?'selected':'' }}">
                    <input type="radio" name="jenjang_selanjutnya" value="Kerja" {{ $jOld=='Kerja'?'checked':'' }}>
                    <span class="jenjang-label">Kerja</span>
                </label>
                <label class="jenjang-card {{ $jOld=='Wirausaha'?'selected':'' }}">
                    <input type="radio" name="jenjang_selanjutnya" value="Wirausaha" {{ $jOld=='Wirausaha'?'checked':'' }}>
                    <span class="jenjang-label">Wirausaha</span>
                </label>
            </div>

            <div id="sub-smk" class="sub-jenjang {{ $jOld=='SMK/MA/SMA'?'show':'' }}">
                <div class="sub-box">
                    <div class="fg" style="margin-bottom:0">
                        <label>Nama Sekolah Lanjutan</label>
                        <input type="text" name="nama_sekolah_lanjut" value="{{ old('nama_sekolah_lanjut', $alumni->nama_sekolah_lanjut) }}" class="finput" placeholder="SMAN 1 Jakarta">
                    </div>
                </div>
            </div>
            <div id="sub-kuliah" class="sub-jenjang {{ $jOld=='Kuliah'?'show':'' }}">
                <div class="sub-box">
                    <div class="frow">
                        <div class="fg" style="margin-bottom:0"><label>Universitas</label><input type="text" name="nama_universitas" value="{{ old('nama_universitas', $alumni->nama_universitas) }}" class="finput" placeholder="Universitas Indonesia"></div>
                        <div class="fg" style="margin-bottom:0"><label>Jurusan</label><input type="text" name="jurusan" value="{{ old('jurusan', $alumni->jurusan) }}" class="finput" placeholder="Sistem Informasi"></div>
                    </div>
                </div>
            </div>
            <div id="sub-kerja" class="sub-jenjang {{ $jOld=='Kerja'?'show':'' }}">
                <div class="sub-box">
                    <div class="frow">
                        <div class="fg" style="margin-bottom:0"><label>Nama Perusahaan</label><input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $alumni->nama_perusahaan) }}" class="finput" placeholder="PT Maju Bersama"></div>
                        <div class="fg" style="margin-bottom:0"><label>Posisi / Jabatan</label><input type="text" name="posisi_kerja" value="{{ old('posisi_kerja', $alumni->posisi_kerja) }}" class="finput" placeholder="Staff IT"></div>
                    </div>
                </div>
            </div>
            <div id="sub-wirausaha" class="sub-jenjang {{ $jOld=='Wirausaha'?'show':'' }}">
                <div class="sub-box">
                    <div class="fg" style="margin-bottom:0">
                        <label>Jenis Usaha</label>
                        <input type="text" name="jenis_usaha" value="{{ old('jenis_usaha', $alumni->jenis_usaha) }}" class="finput" placeholder="Kuliner, Fashion, Jasa...">
                    </div>
                </div>
            </div>

            {{-- PASSWORD --}}
            <div class="f-sec"><span>Ganti Password <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--muted);font-size:.65rem;">(opsional)</span></span></div>

            <div class="frow">
                <div class="fg">
                    <label>Password Baru</label>
                    <input type="password" name="password" class="finput" placeholder="Kosongkan jika tidak diganti">
                </div>
                <div class="fg">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="finput" placeholder="Ulangi password baru">
                </div>
            </div>

            <div class="btn-row">
                <div style="display:flex;gap:10px;align-items:center;">
                    <a href="{{ route('alumni.dashboard') }}" class="btn-back">&#8592; Dashboard</a>
                    <button type="button" class="btn-logout" onclick="document.getElementById('logout-form').submit()">Logout</button>
                </div>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>

            </form>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
        </div>
    </div>
</div>

@push('scripts')
<script>
const jMap={'SMK/MA/SMA':'sub-smk','Kuliah':'sub-kuliah','Kerja':'sub-kerja','Wirausaha':'sub-wirausaha'};
document.querySelectorAll('.jenjang-card').forEach(card=>{
    card.addEventListener('click',function(){
        document.querySelectorAll('.jenjang-card').forEach(c=>c.classList.remove('selected'));
        this.classList.add('selected');
        const val=this.querySelector('input').value;
        document.querySelectorAll('.sub-jenjang').forEach(el=>el.classList.remove('show'));
        if(jMap[val]) document.getElementById(jMap[val]).classList.add('show');
    });
});
</script>
@endpush
@endsection