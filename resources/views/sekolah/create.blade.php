@extends('layouts.app')
@section('title', 'Tambah Sekolah')
@section('page-title', 'Tambah Sekolah')
@section('breadcrumb', 'Tambah Sekolah')

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<style>
:root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
*{box-sizing:border-box;}
.form-wrap{max-width:900px;margin:0 auto;}
.form-card{background:var(--white);border-radius:20px;border:1px solid rgba(212,184,150,.2);box-shadow:0 4px 32px rgba(74,48,32,.1);overflow:hidden;display:flex;min-height:600px;}
.f-sidebar{width:230px;flex-shrink:0;background:var(--c5);padding:36px 28px;display:flex;flex-direction:column;position:relative;overflow:hidden;}
.f-sidebar::before{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.04);top:-80px;right:-80px;}
.f-sidebar::after{content:'';position:absolute;width:140px;height:140px;border-radius:50%;background:rgba(212,184,150,.05);bottom:30px;left:-40px;}
.fs-tag{font-size:.62rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.15em;font-weight:600;margin-bottom:20px;position:relative;z-index:1;}
.fs-title{font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:600;color:var(--white);line-height:1.25;margin-bottom:8px;position:relative;z-index:1;}
.fs-title em{font-style:italic;color:var(--c2);}
.fs-sub{font-size:.78rem;color:rgba(255,255,255,.4);line-height:1.65;margin-bottom:24px;position:relative;z-index:1;}
.fs-items{flex:1;display:flex;flex-direction:column;gap:8px;position:relative;z-index:1;}
.fs-item{padding:10px 12px;border-radius:10px;background:rgba(255,255,255,.05);border:1px solid rgba(212,184,150,.08);}
.fs-item strong{display:block;font-size:.78rem;font-weight:600;color:var(--c2);margin-bottom:2px;}
.fs-item span{font-size:.7rem;color:rgba(255,255,255,.4);line-height:1.5;}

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
.fg .opt{font-size:.68rem;color:var(--muted);font-weight:400;text-transform:none;letter-spacing:0;}
.fhint{font-size:.7rem;color:var(--muted);margin-top:3px;}
.finput,.fselect,.ftextarea{width:100%;padding:10px 14px;border:1.5px solid rgba(212,184,150,.35);border-radius:10px;font-size:.875rem;color:var(--text);background:var(--c0);font-family:'Outfit',sans-serif;transition:border-color .2s,box-shadow .2s;outline:none;appearance:none;}
.finput:focus,.fselect:focus,.ftextarea:focus{border-color:var(--c3);background:var(--white);box-shadow:0 0 0 3px rgba(176,128,96,.1);}
.finput[readonly]{background:var(--c1);color:var(--muted);cursor:default;}
.ferr{font-size:.7rem;color:#DC2626;margin-top:3px;}
.ffile{width:100%;padding:10px 14px;border:1.5px dashed rgba(212,184,150,.4);border-radius:10px;font-size:.82rem;color:var(--muted);background:var(--c0);cursor:pointer;font-family:'Outfit',sans-serif;transition:all .2s;}
.ffile:hover{border-color:var(--c3);color:var(--c4);}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.frow3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;}

.btn-row{display:flex;justify-content:space-between;align-items:center;margin-top:24px;padding-top:20px;border-top:1px solid rgba(212,184,150,.2);}
.btn-cancel{font-size:.82rem;color:var(--muted);text-decoration:none;font-weight:500;transition:color .2s;}
.btn-cancel:hover{color:var(--c4);}
.btn-save{display:inline-flex;align-items:center;gap:8px;padding:11px 28px;border-radius:50px;background:var(--c4);color:var(--white);border:none;font-size:.875rem;font-weight:500;cursor:pointer;font-family:'Outfit',sans-serif;transition:all .2s;box-shadow:0 4px 16px rgba(133,96,64,.3);}
.btn-save:hover{background:var(--c5);transform:translateY(-1px);}

@media(max-width:700px){.form-card{flex-direction:column;}.f-sidebar{width:100%;padding:24px 20px;}.frow,.frow3{grid-template-columns:1fr;}.f-area{padding:24px 20px;}}
</style>

<div class="form-wrap">
<div class="form-card">

    <div class="f-sidebar">
        <div class="fs-tag">Form Sekolah</div>
        <div class="fs-title">Tambah <em>Sekolah</em></div>
        <p class="fs-sub">Lengkapi informasi sekolah dengan data yang valid dan benar.</p>
        <div class="fs-items">
            <div class="fs-item"><strong>Identitas</strong><span>NPSN unik 8 digit, nama lengkap sekolah</span></div>
            <div class="fs-item"><strong>Jenjang</strong><span>Otomatis diset ke SMP</span></div>
            <div class="fs-item"><strong>Wilayah</strong><span>Pilih bertahap dari provinsi hingga desa</span></div>
            <div class="fs-item"><strong>Logo</strong><span>Opsional, format JPG/PNG</span></div>
        </div>
    </div>

    <div class="f-area">
        <div class="f-head">
            <div class="f-eyebrow"><span class="f-eyebrow-dot"></span> Formulir Sekolah</div>
            <div class="f-title">Data Sekolah</div>
            <div class="f-sub">Isi semua informasi yang diperlukan di bawah ini</div>
        </div>

        @if($errors->any())
        <div class="err-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('sekolah.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="f-sec"><span>Identitas Sekolah</span></div>

        <div class="frow">
            <div class="fg">
                <label>NPSN <span class="req">*</span></label>
                <input type="text" name="npsn_sekolah" value="{{ old('npsn_sekolah') }}" class="finput" required placeholder="8 digit NPSN">
            </div>
            <div class="fg">
                <label>Nama Sekolah <span class="req">*</span></label>
                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah') }}" class="finput" required placeholder="Nama lengkap sekolah">
            </div>
        </div>

        <div class="frow">
            <div class="fg">
                <label>Jenjang</label>
                <input type="text" value="SMP (Sekolah Menengah Pertama)" class="finput" readonly>
                <input type="hidden" name="jenjang_sekolah" value="SMP">
            </div>
            <div class="fg">
                <label>Status <span class="req">*</span></label>
                <select name="status_sekolah" class="fselect" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="NEGERI" {{ old('status_sekolah')=='NEGERI'?'selected':'' }}>NEGERI</option>
                    <option value="SWASTA" {{ old('status_sekolah')=='SWASTA'?'selected':'' }}>SWASTA</option>
                </select>
            </div>
        </div>

        <div class="frow3">
            <div class="fg">
                <label>Akreditasi</label>
                <select name="akreditasi" class="fselect">
                    <option value="">-- Pilih --</option>
                    <option value="A"  {{ old('akreditasi')=='A' ?'selected':'' }}>A (Unggul)</option>
                    <option value="B"  {{ old('akreditasi')=='B' ?'selected':'' }}>B (Baik)</option>
                    <option value="C"  {{ old('akreditasi')=='C' ?'selected':'' }}>C (Cukup)</option>
                    <option value="TT" {{ old('akreditasi')=='TT'?'selected':'' }}>Belum Terakreditasi</option>
                </select>
            </div>
            <div class="fg">
                <label>Tahun Berdiri</label>
                <select name="tahun_berdiri" class="fselect">
                    <option value="">-- Pilih Tahun --</option>
                    @for($t=date('Y');$t>=1900;$t--)
                        <option value="{{ $t }}" {{ old('tahun_berdiri')==$t?'selected':'' }}>{{ $t }}</option>
                    @endfor
                </select>
            </div>
            <div class="fg">
                <label>Telepon</label>
                <input type="text" name="telepon_sekolah" value="{{ old('telepon_sekolah') }}" class="finput" placeholder="021xxxxxxx">
            </div>
        </div>

        <div class="fg">
            <label>Kepala Sekolah</label>
            <input type="text" name="kepala_sekolah" value="{{ old('kepala_sekolah') }}" class="finput" placeholder="Nama lengkap kepala sekolah">
        </div>

        <div class="fg">
            <label>Alamat Lengkap</label>
            <textarea name="alamat_sekolah" rows="2" class="ftextarea" placeholder="Alamat lengkap sekolah">{{ old('alamat_sekolah') }}</textarea>
        </div>

        <div class="f-sec"><span>Wilayah</span></div>

        <div class="frow">
            <div class="fg">
                <label>Provinsi <span class="req">*</span></label>
                <select name="provinsiID" id="provinsiID" class="fselect" required>
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach($provinsi as $prov)
                        <option value="{{ $prov->provinsiID }}" {{ old('provinsiID')==$prov->provinsiID?'selected':'' }}>
                            {{ $prov->nama_provinsi }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="fg">
                <label>Kabupaten / Kota <span class="req">*</span></label>
                <select name="kabupatenID" id="kabupatenID" class="fselect" required>
                    <option value="">-- Pilih Provinsi dulu --</option>
                </select>
            </div>
        </div>

        <div class="frow">
            <div class="fg">
                <label>Kecamatan <span class="req">*</span></label>
                <select name="kecamatanID" id="kecamatanID" class="fselect" required>
                    <option value="">-- Pilih Kabupaten dulu --</option>
                </select>
            </div>
            <div class="fg">
                <label>Desa / Kelurahan <span class="req">*</span></label>
                <select name="desaID" id="desaID" class="fselect" required>
                    <option value="">-- Pilih Kecamatan dulu --</option>
                </select>
            </div>
        </div>

        <div class="f-sec"><span>Media</span></div>

        <div class="fg">
            <label>Logo Sekolah <span class="opt">(opsional)</span></label>
            <input type="file" name="logo_sekolah" class="ffile" accept="image/*">
            <div class="fhint">Format JPG/PNG, maks 2MB</div>
        </div>

        <div class="btn-row">
            <a href="{{ route('sekolah.index') }}" class="btn-cancel">← Batal</a>
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan Sekolah</button>
        </div>

        </form>
    </div>
</div>
</div>

@push('scripts')
<script>
$(document).ready(function(){
    function loadDD(url,data,target,def,sel){
        $(target).html('<option value="">Memuat...</option>');
        $.get(url,data,function(res){
            let opts=`<option value="">${def}</option>`;
            res.forEach(item=>{const k=Object.keys(item);opts+=`<option value="${item[k[0]]}" ${sel==item[k[0]]?'selected':''}>${item[k[1]]}</option>`;});
            $(target).html(opts);
        }).fail(()=>$(target).html('<option value="">Gagal memuat</option>'));
    }
    $('#provinsiID').change(function(){
        const id=$(this).val();
        $('#kabupatenID,#kecamatanID,#desaID').html('<option value="">--</option>');
        if(id)loadDD('{{ route("indoregion.kabupaten") }}',{provinsiID:id},'#kabupatenID','-- Pilih Kabupaten --','{{ old("kabupatenID") }}');
    });
    $('#kabupatenID').change(function(){
        const id=$(this).val();
        $('#kecamatanID,#desaID').html('<option value="">--</option>');
        if(id)loadDD('{{ route("indoregion.kecamatan") }}',{kabupatenID:id},'#kecamatanID','-- Pilih Kecamatan --','{{ old("kecamatanID") }}');
    });
    $('#kecamatanID').change(function(){
        const id=$(this).val();
        $('#desaID').html('<option value="">--</option>');
        if(id)loadDD('{{ route("indoregion.desa") }}',{kecamatanID:id},'#desaID','-- Pilih Desa --','{{ old("desaID") }}');
    });
    @if(old('provinsiID'))
        loadDD('{{ route("indoregion.kabupaten") }}',{provinsiID:'{{ old("provinsiID") }}'},'#kabupatenID','-- Pilih Kabupaten --','{{ old("kabupatenID") }}');
        @if(old('kabupatenID'))
            setTimeout(()=>{
                loadDD('{{ route("indoregion.kecamatan") }}',{kabupatenID:'{{ old("kabupatenID") }}'},'#kecamatanID','-- Pilih Kecamatan --','{{ old("kecamatanID") }}');
                @if(old('kecamatanID'))
                    setTimeout(()=>loadDD('{{ route("indoregion.desa") }}',{kecamatanID:'{{ old("kecamatanID") }}'},'#desaID','-- Pilih Desa --','{{ old("desaID") }}'),600);
                @endif
            },600);
        @endif
    @endif
});
</script>
@endpush
@endsection