@extends('layouts.app')
@section('title', 'Edit Alumni')
@section('page-title', 'Edit Alumni')
@section('breadcrumb', 'Edit Alumni')

@section('content')
<style>
:root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
*{box-sizing:border-box;}
.form-wrap{max-width:860px;margin:0 auto;}
.form-card{background:var(--white);border-radius:20px;border:1px solid rgba(212,184,150,.2);box-shadow:0 4px 32px rgba(74,48,32,.1);overflow:hidden;display:flex;min-height:600px;}
.f-sidebar{width:240px;flex-shrink:0;background:var(--c5);padding:36px 28px;display:flex;flex-direction:column;position:relative;overflow:hidden;}
.f-sidebar::before{content:'';position:absolute;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.04);top:-80px;right:-80px;}
.f-sidebar::after{content:'';position:absolute;width:160px;height:160px;border-radius:50%;background:rgba(212,184,150,.06);bottom:40px;left:-40px;}
.fs-tag{font-size:.62rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.15em;font-weight:600;margin-bottom:20px;position:relative;z-index:1;}
.fs-title{font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:600;color:var(--white);line-height:1.25;margin-bottom:8px;position:relative;z-index:1;}
.fs-title em{font-style:italic;color:var(--c2);}
.fs-sub{font-size:.78rem;color:rgba(255,255,255,.4);line-height:1.65;margin-bottom:24px;position:relative;z-index:1;}
.fs-items{flex:1;display:flex;flex-direction:column;gap:8px;position:relative;z-index:1;}
.fs-item{padding:10px 12px;border-radius:10px;background:rgba(255,255,255,.05);border:1px solid rgba(212,184,150,.08);}
.fs-item strong{display:block;font-size:.78rem;font-weight:600;color:var(--c2);margin-bottom:2px;}
.fs-item span{font-size:.72rem;color:rgba(255,255,255,.4);line-height:1.5;}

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
.finput,.fselect,.ftextarea{width:100%;padding:10px 14px;border:1.5px solid rgba(212,184,150,.35);border-radius:10px;font-size:.875rem;color:var(--text);background:var(--c0);font-family:'Outfit',sans-serif;transition:border-color .2s,box-shadow .2s;outline:none;appearance:none;}
.finput:focus,.fselect:focus,.ftextarea:focus{border-color:var(--c3);background:var(--white);box-shadow:0 0 0 3px rgba(176,128,96,.1);}
.ffile{width:100%;padding:10px 14px;border:1.5px dashed rgba(212,184,150,.5);border-radius:10px;font-size:.82rem;color:var(--muted);background:var(--c0);cursor:pointer;font-family:'Outfit',sans-serif;transition:all .2s;}
.ffile:hover{border-color:var(--c3);color:var(--c4);}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.ferr{font-size:.7rem;color:#DC2626;margin-top:3px;}

/* foto preview */
.foto-preview-wrap{display:flex;align-items:center;gap:12px;margin-top:8px;padding:12px;background:var(--c1);border-radius:10px;border:1px solid var(--c2);}
.foto-preview-img{width:52px;height:52px;border-radius:8px;object-fit:cover;border:1.5px solid var(--c2);}
.foto-preview-lbl{font-size:.75rem;color:var(--muted);}

/* Jenjang cards */
.jenjang-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;}
.jenjang-card{border:1.5px solid rgba(212,184,150,.35);border-radius:12px;padding:12px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:10px;background:var(--c0);}
.jenjang-card:hover{border-color:var(--c3);background:var(--c1);}
.jenjang-card.selected{border-color:var(--c4);background:var(--c1);box-shadow:0 0 0 3px rgba(176,128,96,.1);}
.jenjang-card input[type=radio]{display:none;}
.jenjang-icon{font-size:1.2rem;}
.jenjang-label{font-size:.82rem;font-weight:600;color:var(--c5);}

.sub-box{background:var(--c0);border:1.5px solid rgba(212,184,150,.3);border-radius:12px;padding:16px;margin-bottom:12px;}
.sub-jenjang{display:none;}
.sub-jenjang.show{display:block;animation:subIn .25s ease;}
@keyframes subIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}

.btn-row{display:flex;justify-content:space-between;align-items:center;margin-top:24px;padding-top:20px;border-top:1px solid rgba(212,184,150,.2);}
.btn-cancel{font-size:.82rem;color:var(--muted);text-decoration:none;font-weight:500;transition:color .2s;}
.btn-cancel:hover{color:var(--c4);}
.btn-save{display:inline-flex;align-items:center;gap:8px;padding:11px 28px;border-radius:50px;background:var(--c4);color:var(--white);border:none;font-size:.875rem;font-weight:500;cursor:pointer;font-family:'Outfit',sans-serif;transition:all .2s;box-shadow:0 4px 16px rgba(133,96,64,.3);}
.btn-save:hover{background:var(--c5);transform:translateY(-1px);}

@media(max-width:700px){.form-card{flex-direction:column;}.f-sidebar{width:100%;padding:24px 20px;}.frow{grid-template-columns:1fr;}.jenjang-grid{grid-template-columns:1fr;}.f-area{padding:24px 20px;}}
</style>

<div class="form-wrap">
<div class="form-card">

    {{-- SIDEBAR --}}
    <div class="f-sidebar">
        <div class="fs-tag">Edit Alumni</div>
        <div class="fs-title">Edit Data <em>Alumni</em></div>
        <p class="fs-sub">Perbarui informasi personal dan akademik alumni.</p>
        <div class="fs-items">
            <div class="fs-item"><strong>Data Personal</strong><span>NISN, nama, jenis kelamin, agama, TTL, alamat</span></div>
            <div class="fs-item"><strong>Kontak</strong><span>Nomor telepon dan email aktif</span></div>
            <div class="fs-item"><strong>Akademik</strong><span>Angkatan, tahun lulus, foto</span></div>
            <div class="fs-item"><strong>Jenjang Lanjut</strong><span>Sekolah, kuliah, kerja, atau wirausaha</span></div>
        </div>
    </div>

    {{-- FORM --}}
    <div class="f-area">
        <div class="f-head">
            <div class="f-eyebrow"><span class="f-eyebrow-dot"></span> Edit Alumni</div>
            <div class="f-title">Edit Data Alumni</div>
            <div class="f-sub">Perbarui informasi alumni: <strong style="color:var(--c4);">{{ $alumni->nama_lengkap }}</strong></div>
        </div>

        @if($errors->any())
        <div class="err-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('alumni.update', $alumni->id_alumni) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="f-sec"><span>Data Personal</span></div>

        <div class="frow">
            <div class="fg">
                <label>NISN <span class="req">*</span></label>
                <input type="text" name="nisn" value="{{ old('nisn', $alumni->nisn) }}" class="finput" required placeholder="10 digit NISN">
            </div>
            <div class="fg">
                <label>Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $alumni->nama_lengkap) }}" class="finput" required placeholder="Nama sesuai ijazah">
            </div>
        </div>

        <div class="frow">
            <div class="fg">
                <label>Jenis Kelamin <span class="req">*</span></label>
                <select name="jenis_kelamin" class="fselect" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $alumni->jenis_kelamin)=='Laki-laki'?'selected':'' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $alumni->jenis_kelamin)=='Perempuan'?'selected':'' }}>Perempuan</option>
                </select>
            </div>
            <div class="fg">
                <label>Agama <span class="req">*</span></label>
                <select name="agama" class="fselect" required>
                    <option value="">-- Pilih --</option>
                    @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
                    <option value="{{ $a }}" {{ old('agama', $alumni->agama)==$a?'selected':'' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="frow">
            <div class="fg">
                <label>Tempat Lahir <span class="req">*</span></label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $alumni->tempat_lahir) }}" class="finput" required placeholder="Kota">
            </div>
            <div class="fg">
                <label>Tanggal Lahir <span class="req">*</span></label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $alumni->tanggal_lahir) }}" class="finput" required>
            </div>
        </div>

        <div class="fg">
            <label>Alamat Domisili <span class="req">*</span></label>
            <textarea name="alamat_domisili" class="ftextarea" rows="2" required>{{ old('alamat_domisili', $alumni->alamat_domisili) }}</textarea>
        </div>

        <div class="f-sec"><span>Kontak</span></div>

        <div class="frow">
            <div class="fg">
                <label>No. Telepon <span class="req">*</span></label>
                <input type="text" name="no_telp" value="{{ old('no_telp', $alumni->no_telp) }}" class="finput" required placeholder="08xx">
            </div>
            <div class="fg">
                <label>Email <span class="req">*</span></label>
                <input type="email" name="email" value="{{ old('email', $alumni->email) }}" class="finput" required placeholder="email@contoh.com">
            </div>
        </div>

        <div class="f-sec"><span>Akademik</span></div>

        <div class="frow">
            <div class="fg">
                <label>Angkatan <span class="req">*</span></label>
                <input type="text" name="angkatan" value="{{ old('angkatan', $alumni->angkatan) }}" class="finput" required placeholder="Cth: 2022">
            </div>
            <div class="fg">
                <label>Tahun Lulus <span class="req">*</span></label>
                <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus', $alumni->tahun_lulus) }}" class="finput" required placeholder="Cth: 2025">
            </div>
        </div>

        <div class="fg">
            <label>Foto Alumni <span class="fhint" style="display:inline;text-transform:none;letter-spacing:0;">(kosongkan jika tidak diubah)</span></label>
            <input type="file" name="foto" accept="image/*" class="ffile">
            @if($alumni->foto)
            <div class="foto-preview-wrap">
                <img src="{{ asset('storage/'.$alumni->foto) }}" class="foto-preview-img" alt="Foto {{ $alumni->nama_lengkap }}">
                <div class="foto-preview-lbl">Foto saat ini</div>
            </div>
            @endif
        </div>

        <div class="f-sec"><span>Jenjang Selanjutnya</span></div>

        @php $jOld = old('jenjang_selanjutnya', $alumni->jenjang_selanjutnya); @endphp
        <div class="jenjang-grid">
            <label class="jenjang-card {{ $jOld=='SMK/MA/SMA'?'selected':'' }}">
                <input type="radio" name="jenjang_selanjutnya" value="SMK/MA/SMA" {{ $jOld=='SMK/MA/SMA'?'checked':'' }} required>
                <span class="jenjang-icon">🏫</span><span class="jenjang-label">SMK / MA / SMA</span>
            </label>
            <label class="jenjang-card {{ $jOld=='Kuliah'?'selected':'' }}">
                <input type="radio" name="jenjang_selanjutnya" value="Kuliah" {{ $jOld=='Kuliah'?'checked':'' }}>
                <span class="jenjang-icon">🎓</span><span class="jenjang-label">Kuliah</span>
            </label>
            <label class="jenjang-card {{ $jOld=='Kerja'?'selected':'' }}">
                <input type="radio" name="jenjang_selanjutnya" value="Kerja" {{ $jOld=='Kerja'?'checked':'' }}>
                <span class="jenjang-icon">🏢</span><span class="jenjang-label">Kerja</span>
            </label>
            <label class="jenjang-card {{ $jOld=='Wirausaha'?'selected':'' }}">
                <input type="radio" name="jenjang_selanjutnya" value="Wirausaha" {{ $jOld=='Wirausaha'?'checked':'' }}>
                <span class="jenjang-icon">🛒</span><span class="jenjang-label">Wirausaha</span>
            </label>
        </div>

        <div id="sub-smk" class="sub-jenjang {{ $jOld=='SMK/MA/SMA'?'show':'' }}">
            <div class="sub-box"><div class="fg" style="margin-bottom:0">
                <label>Nama Sekolah Lanjutan <span class="req">*</span></label>
                <input type="text" name="nama_sekolah_lanjut" value="{{ old('nama_sekolah_lanjut', $alumni->nama_sekolah_lanjut) }}" class="finput" placeholder="SMAN 1 Jakarta">
            </div></div>
        </div>
        <div id="sub-kuliah" class="sub-jenjang {{ $jOld=='Kuliah'?'show':'' }}">
            <div class="sub-box"><div class="frow">
                <div class="fg" style="margin-bottom:0"><label>Nama Universitas <span class="req">*</span></label><input type="text" name="nama_universitas" value="{{ old('nama_universitas', $alumni->nama_universitas) }}" class="finput" placeholder="Universitas Indonesia"></div>
                <div class="fg" style="margin-bottom:0"><label>Jurusan <span class="req">*</span></label><input type="text" name="jurusan" value="{{ old('jurusan', $alumni->jurusan) }}" class="finput" placeholder="Teknik Informatika"></div>
            </div></div>
        </div>
        <div id="sub-kerja" class="sub-jenjang {{ $jOld=='Kerja'?'show':'' }}">
            <div class="sub-box"><div class="frow">
                <div class="fg" style="margin-bottom:0"><label>Nama Perusahaan <span class="req">*</span></label><input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $alumni->nama_perusahaan) }}" class="finput" placeholder="PT Maju Bersama"></div>
                <div class="fg" style="margin-bottom:0"><label>Posisi / Jabatan <span class="req">*</span></label><input type="text" name="posisi_kerja" value="{{ old('posisi_kerja', $alumni->posisi_kerja) }}" class="finput" placeholder="Staff IT"></div>
            </div></div>
        </div>
        <div id="sub-wirausaha" class="sub-jenjang {{ $jOld=='Wirausaha'?'show':'' }}">
            <div class="sub-box"><div class="fg" style="margin-bottom:0">
                <label>Jenis Usaha <span class="req">*</span></label>
                <input type="text" name="jenis_usaha" value="{{ old('jenis_usaha', $alumni->jenis_usaha) }}" class="finput" placeholder="Kuliner, Fashion, Jasa...">
            </div></div>
        </div>

        <div class="btn-row">
            <a href="{{ route('alumni.index') }}" class="btn-cancel">← Batal</a>
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Update Alumni</button>
        </div>

        </form>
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
        document.querySelectorAll('.sub-jenjang').forEach(el=>{
            el.classList.remove('show');
            el.querySelectorAll('input').forEach(i=>i.removeAttribute('required'));
        });
        if(jMap[val]){
            const t=document.getElementById(jMap[val]);
            t.classList.add('show');
            t.querySelectorAll('input').forEach(i=>i.setAttribute('required','required'));
        }
    });
});
document.addEventListener('DOMContentLoaded',function(){
    const checked=document.querySelector('input[name=jenjang_selanjutnya]:checked');
    if(checked&&jMap[checked.value]){
        document.getElementById(jMap[checked.value]).querySelectorAll('input').forEach(i=>i.setAttribute('required','required'));
    }
});
</script>
@endpush
@endsection