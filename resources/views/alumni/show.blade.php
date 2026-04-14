@extends('layouts.app')
@section('title', 'Detail Alumni - ' . $alumni->nama_lengkap)
@section('page-title', 'Detail Alumni')
@section('breadcrumb', 'Detail Alumni')

@section('content')
<style>
:root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
*{box-sizing:border-box;}

.show-wrap{max-width:1100px;margin:0 auto;display:flex;flex-direction:column;gap:20px;}

/* ── HEADER ── */
.show-head{
    background:var(--white);border-radius:18px;padding:28px;
    border:1px solid rgba(212,184,150,.2);
    box-shadow:0 2px 16px rgba(74,48,32,.07);
    display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;
}
.show-head-left{display:flex;align-items:center;gap:20px;flex:1;}
.show-avatar{width:88px;height:88px;border-radius:50%;overflow:hidden;flex-shrink:0;border:3px solid var(--c2);}
.show-avatar img{width:100%;height:100%;object-fit:cover;}
.show-avatar-ph{width:100%;height:100%;background:linear-gradient(135deg,var(--c3),var(--c5));display:flex;align-items:center;justify-content:center;color:#fff;font-size:2rem;}
.show-name{font-family:'Cormorant Garamond',serif;font-size:1.75rem;font-weight:600;color:var(--c5);margin-bottom:6px;line-height:1.2;}
.show-nisn{display:flex;align-items:center;gap:6px;color:var(--c3);font-size:.82rem;font-weight:500;margin-bottom:8px;}
.show-badges{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:8px;}
.m-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:600;white-space:nowrap;}
.mb-ang{background:rgba(176,128,96,.12);color:var(--c4);}
.mb-lulus{background:#D1FAE5;color:#065F46;}
.mb-laki{background:rgba(120,168,200,.15);color:#2A5A80;}
.mb-perempuan{background:#FCE7F3;color:#BE185D;}
.mb-jenjang{background:var(--c1);color:var(--c4);}
.show-contacts{display:flex;flex-direction:column;gap:4px;}
.show-contact{display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--muted);}
.show-contact i{color:var(--c2);font-size:.75rem;width:14px;}

.show-head-actions{display:flex;gap:8px;flex-wrap:wrap;}
.btn-act{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:50px;font-size:.82rem;font-weight:500;text-decoration:none;border:none;cursor:pointer;transition:all .2s;font-family:'Outfit',sans-serif;white-space:nowrap;}
.btn-edit{background:var(--c3);color:var(--white);box-shadow:0 3px 10px rgba(176,128,96,.3);}
.btn-edit:hover{background:var(--c4);color:var(--white);transform:translateY(-1px);}
.btn-back{background:var(--c1);color:var(--c4);border:1px solid var(--c2);}
.btn-back:hover{background:var(--c2);}
.btn-print{background:var(--c5);color:var(--white);}
.btn-print:hover{background:var(--c4);transform:translateY(-1px);}

/* ── GRID ── */
.show-grid{display:grid;grid-template-columns:1fr 300px;gap:20px;}

/* ── CARD ── */
.s-card{background:var(--white);border-radius:16px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 12px rgba(74,48,32,.06);overflow:hidden;margin-bottom:16px;}
.s-card:last-child{margin-bottom:0;}
.s-card-head{display:flex;align-items:center;gap:8px;padding:14px 20px;background:var(--c0);border-bottom:1px solid rgba(212,184,150,.2);}
.s-card-head i{color:var(--c3);font-size:.95rem;}
.s-card-head h3{font-family:'Cormorant Garamond',serif;font-size:1rem;font-weight:600;color:var(--c5);margin:0;}
.s-card-body{padding:20px;}

/* Info grid */
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.info-item{display:flex;flex-direction:column;gap:3px;}
.info-lbl{font-size:.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:.04em;}
.info-val{font-size:.875rem;font-weight:500;color:var(--c5);}

/* Info box */
.info-box{background:var(--c0);border-radius:10px;padding:14px;border:1px solid rgba(212,184,150,.2);}
.info-box p{font-size:.875rem;color:var(--text);line-height:1.65;margin:0;}

/* Stat items */
.stat-item{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(212,184,150,.15);}
.stat-item:last-child{border-bottom:none;}
.stat-ico{width:36px;height:36px;border-radius:9px;background:var(--c1);display:flex;align-items:center;justify-content:center;color:var(--c3);font-size:.82rem;flex-shrink:0;}
.stat-lbl{font-size:.72rem;color:var(--muted);display:block;margin-bottom:2px;}
.stat-val{font-size:.85rem;font-weight:600;color:var(--c5);}

/* Quick actions */
.quick-btn{display:flex;align-items:center;gap:10px;width:100%;padding:12px 14px;background:var(--c0);border:none;border-radius:10px;text-decoration:none;color:var(--text);margin-bottom:8px;cursor:pointer;transition:all .2s;font-size:.82rem;font-family:'Outfit',sans-serif;border:1px solid rgba(212,184,150,.2);}
.quick-btn:last-child{margin-bottom:0;}
.quick-btn:hover{background:var(--c1);transform:translateX(4px);}
.quick-btn i{color:var(--c3);width:16px;font-size:.85rem;}

@media(max-width:1000px){.show-grid{grid-template-columns:1fr;}}
@media(max-width:768px){.show-head{flex-direction:column;align-items:flex-start;}.show-head-left{flex-direction:column;}.show-head-actions{width:100%;}.info-grid{grid-template-columns:1fr;}}
@media print{.show-head-actions,.quick-btn{display:none!important;}.s-card{box-shadow:none;border:1px solid var(--c2);page-break-inside:avoid;}}
</style>

<div class="show-wrap">

    {{-- HEADER --}}
    <div class="show-head">
        <div class="show-head-left">
            <div class="show-avatar">
                @if($alumni->foto)
                    <img src="{{ asset('storage/'.$alumni->foto) }}" alt="{{ $alumni->nama_lengkap }}">
                @else
                    <div class="show-avatar-ph"><i class="fas fa-user-graduate"></i></div>
                @endif
            </div>
            <div>
                <h1 class="show-name">{{ $alumni->nama_lengkap }}</h1>
                @if($alumni->nisn)
                <div class="show-nisn"><i class="fas fa-id-card"></i> NISN: {{ $alumni->nisn }}</div>
                @endif
                <div class="show-badges">
                    @if($alumni->angkatan)  <span class="m-badge mb-ang">Angkatan {{ $alumni->angkatan }}</span> @endif
                    @if($alumni->tahun_lulus) <span class="m-badge mb-lulus">Lulus {{ $alumni->tahun_lulus }}</span> @endif
                    @if($alumni->jenis_kelamin == 'Laki-laki' || $alumni->jenis_kelamin == 'L')
                        <span class="m-badge mb-laki">Laki-laki</span>
                    @elseif($alumni->jenis_kelamin == 'Perempuan' || $alumni->jenis_kelamin == 'P')
                        <span class="m-badge mb-perempuan">Perempuan</span>
                    @endif
                    @if($alumni->jenjang_selanjutnya) <span class="m-badge mb-jenjang">{{ $alumni->jenjang_selanjutnya }}</span> @endif
                </div>
                <div class="show-contacts">
                    @if($alumni->email) <div class="show-contact"><i class="fas fa-envelope"></i> {{ $alumni->email }}</div> @endif
                    @if($alumni->no_telp) <div class="show-contact"><i class="fas fa-phone"></i> {{ $alumni->no_telp }}</div> @endif
                </div>
            </div>
        </div>
        <div class="show-head-actions">
            <a href="{{ route('alumni.edit', $alumni->id_alumni) }}" class="btn-act btn-edit"><i class="fas fa-edit"></i> Edit</a>
            <button onclick="window.print()" class="btn-act btn-print"><i class="fas fa-print"></i> Cetak</button>
            <a href="{{ route('alumni.index') }}" class="btn-act btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>

    {{-- GRID --}}
    <div class="show-grid">

        {{-- KIRI --}}
        <div>
            {{-- Data Pribadi --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-user"></i><h3>Data Pribadi</h3></div>
                <div class="s-card-body">
                    <div class="info-grid">
                        <div class="info-item"><span class="info-lbl">Nama Lengkap</span><span class="info-val">{{ $alumni->nama_lengkap ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">NISN</span><span class="info-val">{{ $alumni->nisn ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">Jenis Kelamin</span><span class="info-val">{{ $alumni->jenis_kelamin ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">Agama</span><span class="info-val">{{ $alumni->agama ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">Tempat, Tanggal Lahir</span><span class="info-val">{{ $alumni->tempat_lahir ?? '' }}{{ ($alumni->tempat_lahir && $alumni->tanggal_lahir) ? ', ' : '' }}{{ $alumni->tanggal_lahir ? \Carbon\Carbon::parse($alumni->tanggal_lahir)->format('d M Y') : '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">Angkatan</span><span class="info-val">{{ $alumni->angkatan ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">Tahun Lulus</span><span class="info-val">{{ $alumni->tahun_lulus ?? '-' }}</span></div>
                    </div>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-map-marker-alt"></i><h3>Alamat Domisili</h3></div>
                <div class="s-card-body">
                    <div class="info-box"><p>{{ $alumni->alamat_domisili ?? '—' }}</p></div>
                </div>
            </div>

            {{-- Jenjang Selanjutnya --}}
            @if($alumni->jenjang_selanjutnya)
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-graduation-cap"></i><h3>Jenjang Selanjutnya</h3></div>
                <div class="s-card-body">
                    <div class="info-grid">
                        <div class="info-item"><span class="info-lbl">Status</span><span class="info-val">{{ $alumni->jenjang_selanjutnya }}</span></div>
                        @if(in_array($alumni->jenjang_selanjutnya, ['SMK/MA/SMA','SMA','SMK','MA']))
                            <div class="info-item"><span class="info-lbl">Nama Sekolah</span><span class="info-val">{{ $alumni->nama_sekolah_lanjut ?? '-' }}</span></div>
                        @elseif($alumni->jenjang_selanjutnya == 'Kuliah' || $alumni->jenjang_selanjutnya == 'KULIAH')
                            <div class="info-item"><span class="info-lbl">Universitas</span><span class="info-val">{{ $alumni->nama_universitas ?? '-' }}</span></div>
                            <div class="info-item"><span class="info-lbl">Jurusan</span><span class="info-val">{{ $alumni->jurusan ?? '-' }}</span></div>
                        @elseif($alumni->jenjang_selanjutnya == 'Kerja' || $alumni->jenjang_selanjutnya == 'KERJA')
                            <div class="info-item"><span class="info-lbl">Perusahaan</span><span class="info-val">{{ $alumni->nama_perusahaan ?? '-' }}</span></div>
                            <div class="info-item"><span class="info-lbl">Posisi</span><span class="info-val">{{ $alumni->posisi_kerja ?? '-' }}</span></div>
                        @elseif($alumni->jenjang_selanjutnya == 'Wirausaha' || $alumni->jenjang_selanjutnya == 'WIRAUSAHA')
                            <div class="info-item"><span class="info-lbl">Jenis Usaha</span><span class="info-val">{{ $alumni->jenis_usaha ?? '-' }}</span></div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Data Orang Tua --}}
            @if($alumni->orangTua)
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-users"></i><h3>Data Orang Tua</h3></div>
                <div class="s-card-body">
                    <div class="info-grid">
                        <div class="info-item"><span class="info-lbl">Nama Ayah</span><span class="info-val">{{ $alumni->orangTua->nama_ayah ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">Nama Ibu</span><span class="info-val">{{ $alumni->orangTua->nama_ibu ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">Pekerjaan</span><span class="info-val">{{ $alumni->orangTua->pekerjaan ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">No. Telepon</span><span class="info-val">{{ $alumni->orangTua->no_telp ?? '-' }}</span></div>
                        <div class="info-item" style="grid-column:1/-1"><span class="info-lbl">Alamat</span><span class="info-val">{{ $alumni->orangTua->alamat ?? '-' }}</span></div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- KANAN --}}
        <div>
            {{-- Status --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-info-circle"></i><h3>Info Data</h3></div>
                <div class="s-card-body">
                    <div class="stat-item"><div class="stat-ico"><i class="fas fa-calendar-plus"></i></div><div><span class="stat-lbl">Dibuat</span><span class="stat-val">{{ $alumni->created_at ? $alumni->created_at->format('d M Y, H:i') : '-' }}</span></div></div>
                    <div class="stat-item"><div class="stat-ico"><i class="fas fa-user-check"></i></div><div><span class="stat-lbl">Dibuat Oleh</span><span class="stat-val">{{ $alumni->createdBy->nama_pengguna ?? 'System' }}</span></div></div>
                    @if($alumni->updated_by)
                    <div class="stat-item"><div class="stat-ico"><i class="fas fa-clock"></i></div><div><span class="stat-lbl">Terakhir Update</span><span class="stat-val">{{ $alumni->updated_at ? $alumni->updated_at->format('d M Y, H:i') : '-' }}</span></div></div>
                    <div class="stat-item"><div class="stat-ico"><i class="fas fa-user-edit"></i></div><div><span class="stat-lbl">Diupdate Oleh</span><span class="stat-val">{{ $alumni->updatedBy->nama_pengguna ?? 'System' }}</span></div></div>
                    @endif
                </div>
            </div>

            {{-- Aksi --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-bolt"></i><h3>Aksi Cepat</h3></div>
                <div class="s-card-body">
                    <a href="{{ route('alumni.edit', $alumni->id_alumni) }}" class="quick-btn"><i class="fas fa-edit"></i> Edit Data Alumni</a>
                    <button onclick="window.print()" class="quick-btn"><i class="fas fa-print"></i> Cetak Data</button>
                    <button onclick="shareAlumni()" class="quick-btn"><i class="fas fa-share-alt"></i> Bagikan Profil</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function shareAlumni(){
    if(navigator.share){
        navigator.share({title:'{{ $alumni->nama_lengkap }}',url:window.location.href}).catch(()=>{});
    } else {
        navigator.clipboard.writeText(window.location.href).then(()=>alert('Link disalin!')).catch(()=>alert('Gagal menyalin'));
    }
}
</script>
@endpush
@endsection