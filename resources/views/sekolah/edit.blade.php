@extends('layouts.app')
@section('title', 'Edit Sekolah')
@section('page-title', 'Edit Sekolah')
@section('breadcrumb', 'Edit Sekolah')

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
.fs-info{background:rgba(212,184,150,.08);border:1px solid rgba(212,184,150,.15);border-radius:12px;padding:14px;position:relative;z-index:1;}
.fs-info-logo{width:44px;height:44px;border-radius:10px;object-fit:cover;border:1.5px solid rgba(212,184,150,.3);margin-bottom:10px;}
.fs-info-logo-ph{width:44px;height:44px;border-radius:10px;background:var(--c3);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;margin-bottom:10px;}
.fs-info-name{font-size:.875rem;font-weight:600;color:var(--c2);margin-bottom:3px;line-height:1.3;}
.fs-info-meta{font-size:.72rem;color:rgba(255,255,255,.4);}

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

/* logo preview */
.logo-preview-wrap{display:flex;align-items:center;gap:12px;margin-top:8px;padding:12px;background:var(--c1);border-radius:10px;border:1px solid var(--c2);}
.logo-preview-img{width:52px;height:52px;border-radius:8px;object-fit:cover;border:1.5px solid var(--c2);}
.logo-preview-lbl{font-size:.75rem;color:var(--muted);}
.logo-view-btn{font-size:.72rem;color:var(--c3);text-decoration:none;margin-top:3px;display:block;}
.logo-view-btn:hover{color:var(--c4);}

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
        <div class="fs-tag">Edit Sekolah</div>
        <div class="fs-title">Edit <em>Sekolah</em></div>
        <p class="fs-sub">Perbarui informasi sekolah dengan data yang valid.</p>
        <div class="fs-info">
            @if($sekolah->logo_sekolah)
                <img src="{{ asset('storage/'.$sekolah->logo_sekolah) }}" class="fs-info-logo" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <div class="fs-info-logo-ph" style="display:none;"><i class="fas fa-school"></i></div>
            @else
                <div class="fs-info-logo-ph"><i class="fas fa-school"></i></div>
            @endif
            <div class="fs-info-name">{{ $sekolah->nama_sekolah }}</div>
            <div class="fs-info-meta">{{ $sekolah->npsn_sekolah }} · {{ $sekolah->status_sekolah }}</div>
        </div>
    </div>

    <div class="f-area">
        <div class="f-head">
            <div class="f-eyebrow"><span class="f-eyebrow-dot"></span> Edit Sekolah</div>
            <div class="f-title">Edit Data Sekolah</div>
            <div class="f-sub">Mengubah: <strong style="color:var(--c4);">{{ $sekolah->nama_sekolah }}</strong></div>
        </div>

        @if($errors->any())
        <div class="err-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('sekolah.update', $sekolah->id_sekolah) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="f-sec"><span>Identitas Sekolah</span></div>

        <div class="frow">
            <div class="fg">
                <label>NPSN <span class="req">*</span></label>
                <input type="text" name="npsn_sekolah" value="{{ old('npsn_sekolah', $sekolah->npsn_sekolah) }}" class="finput" required placeholder="8 digit NPSN">
                @error('npsn_sekolah')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>Nama Sekolah <span class="req">*</span></label>
                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $sekolah->nama_sekolah) }}" class="finput" required placeholder="Nama lengkap sekolah">
                @error('nama_sekolah')<div class="ferr">{{ $message }}</div>@enderror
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
                    <option value="NEGERI" {{ old('status_sekolah', $sekolah->status_sekolah)=='NEGERI'?'selected':'' }}>NEGERI</option>
                    <option value="SWASTA" {{ old('status_sekolah', $sekolah->status_sekolah)=='SWASTA'?'selected':'' }}>SWASTA</option>
                </select>
                @error('status_sekolah')<div class="ferr">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="frow3">
            <div class="fg">
                <label>Akreditasi</label>
                <select name="akreditasi" class="fselect">
                    <option value="">-- Pilih --</option>
                    <option value="A"  {{ old('akreditasi', $sekolah->akreditasi)=='A' ?'selected':'' }}>A (Unggul)</option>
                    <option value="B"  {{ old('akreditasi', $sekolah->akreditasi)=='B' ?'selected':'' }}>B (Baik)</option>
                    <option value="C"  {{ old('akreditasi', $sekolah->akreditasi)=='C' ?'selected':'' }}>C (Cukup)</option>
                    <option value="TT" {{ old('akreditasi', $sekolah->akreditasi)=='TT'?'selected':'' }}>Belum Terakreditasi</option>
                </select>
            </div>
            <div class="fg">
                <label>Tahun Berdiri</label>
                <select name="tahun_berdiri" class="fselect">
                    <option value="">-- Pilih Tahun --</option>
                    @for($t=date('Y');$t>=1900;$t--)
                        <option value="{{ $t }}" {{ old('tahun_berdiri', $sekolah->tahun_berdiri)==$t?'selected':'' }}>{{ $t }}</option>
                    @endfor
                </select>
            </div>
            <div class="fg">
                <label>Telepon</label>
                <input type="text" name="telepon_sekolah" value="{{ old('telepon_sekolah', $sekolah->telepon_sekolah) }}" class="finput" placeholder="021xxxxxxx">
            </div>
        </div>

        <div class="fg">
            <label>Kepala Sekolah</label>
            <input type="text" name="kepala_sekolah" value="{{ old('kepala_sekolah', $sekolah->kepala_sekolah) }}" class="finput" placeholder="Nama lengkap kepala sekolah">
        </div>

        <div class="fg">
            <label>Alamat Lengkap <span class="req">*</span></label>
            <textarea name="alamat_sekolah" rows="2" class="ftextarea" required placeholder="Alamat lengkap sekolah">{{ old('alamat_sekolah', $sekolah->alamat_sekolah) }}</textarea>
            @error('alamat_sekolah')<div class="ferr">{{ $message }}</div>@enderror
        </div>

        <div class="f-sec"><span>Wilayah</span></div>

        <div class="frow">
            <div class="fg">
                <label>Provinsi <span class="req">*</span></label>
                <select name="provinsiID" id="provinsiID" class="fselect" required>
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach($provinsi as $prov)
                        <option value="{{ $prov->provinsiID }}" {{ old('provinsiID', $sekolah->provinsiID)==$prov->provinsiID?'selected':'' }}>
                            {{ $prov->nama_provinsi }}
                        </option>
                    @endforeach
                </select>
                @error('provinsiID')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>Kabupaten / Kota <span class="req">*</span></label>
                <select name="kabupatenID" id="kabupatenID" class="fselect" required>
                    <option value="">-- Pilih Provinsi dulu --</option>
                    @if(old('kabupatenID', $sekolah->kabupatenID))
                        <option value="{{ old('kabupatenID', $sekolah->kabupatenID) }}" selected>Memuat...</option>
                    @endif
                </select>
                @error('kabupatenID')<div class="ferr">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="frow">
            <div class="fg">
                <label>Kecamatan <span class="req">*</span></label>
                <select name="kecamatanID" id="kecamatanID" class="fselect" required>
                    <option value="">-- Pilih Kabupaten dulu --</option>
                    @if(old('kecamatanID', $sekolah->kecamatanID))
                        <option value="{{ old('kecamatanID', $sekolah->kecamatanID) }}" selected>Memuat...</option>
                    @endif
                </select>
                @error('kecamatanID')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div class="fg">
                <label>Desa / Kelurahan <span class="req">*</span></label>
                <select name="desaID" id="desaID" class="fselect" required>
                    <option value="">-- Pilih Kecamatan dulu --</option>
                    @if(old('desaID', $sekolah->desaID))
                        <option value="{{ old('desaID', $sekolah->desaID) }}" selected>Memuat...</option>
                    @endif
                </select>
                @error('desaID')<div class="ferr">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="f-sec"><span>Media</span></div>

        <div class="fg">
            <label>Logo Sekolah <span class="opt">(kosongkan jika tidak diubah)</span></label>
            <input type="file" name="logo_sekolah" class="ffile" accept="image/*">
            <div class="fhint">Format JPG/PNG, maks 2MB</div>
            @if($sekolah->logo_sekolah)
            <div class="logo-preview-wrap">
                <img src="{{ asset('storage/'.$sekolah->logo_sekolah) }}" class="logo-preview-img" alt="Logo">
                <div>
                    <div class="logo-preview-lbl">Logo saat ini</div>
                    <a href="{{ asset('storage/'.$sekolah->logo_sekolah) }}" target="_blank" class="logo-view-btn">Lihat →</a>
                </div>
            </div>
            @endif
        </div>

        <div class="btn-row">
            <a href="{{ route('sekolah.index') }}" class="btn-cancel">← Batal</a>
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan Perubahan</button>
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
        if(id)loadDD('{{ route("indoregion.kabupaten") }}',{provinsiID:id},'#kabupatenID','-- Pilih Kabupaten --',null);
    });
    $('#kabupatenID').change(function(){
        const id=$(this).val();
        $('#kecamatanID,#desaID').html('<option value="">--</option>');
        if(id)loadDD('{{ route("indoregion.kecamatan") }}',{kabupatenID:id},'#kecamatanID','-- Pilih Kecamatan --',null);
    });
    $('#kecamatanID').change(function(){
        const id=$(this).val();
        $('#desaID').html('<option value="">--</option>');
        if(id)loadDD('{{ route("indoregion.desa") }}',{kecamatanID:id},'#desaID','-- Pilih Desa --',null);
    });

    // Load data awal (existing values)
    const provID='{{ old("provinsiID", $sekolah->provinsiID) }}';
    const kabID='{{ old("kabupatenID", $sekolah->kabupatenID) }}';
    const kecID='{{ old("kecamatanID", $sekolah->kecamatanID) }}';
    const desaID='{{ old("desaID", $sekolah->desaID) }}';

    if(provID){
        loadDD('{{ route("indoregion.kabupaten") }}',{provinsiID:provID},'#kabupatenID','-- Pilih Kabupaten --',kabID);
        if(kabID){
            setTimeout(()=>{
                loadDD('{{ route("indoregion.kecamatan") }}',{kabupatenID:kabID},'#kecamatanID','-- Pilih Kecamatan --',kecID);
                if(kecID){
                    setTimeout(()=>loadDD('{{ route("indoregion.desa") }}',{kecamatanID:kecID},'#desaID','-- Pilih Desa --',desaID),600);
                }
            },600);
        }
    }
});
</script>
@endpush
@endsection