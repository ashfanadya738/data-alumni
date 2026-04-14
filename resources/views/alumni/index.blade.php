        @extends('layouts.app')
        @section('title', 'Data Alumni')
        @section('page-title', 'Data Alumni')
        @section('breadcrumb', 'Alumni')

        @section('content')
        <style>
        :root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
        *{box-sizing:border-box;}
        .sfbar{background:var(--white);border-radius:16px;padding:14px 18px;margin-bottom:20px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 12px rgba(74,48,32,.06);display:flex;flex-wrap:wrap;gap:10px;align-items:center;}
        .sfbar-search{flex:1;min-width:220px;position:relative;}
        .sfbar-search i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--c2);font-size:.85rem;}
        .sfbar-input{width:100%;padding:10px 36px 10px 40px;border:1.5px solid rgba(212,184,150,.35);border-radius:12px;font-size:.875rem;color:var(--text);background:var(--c0);transition:border-color .2s;font-family:inherit;}
        .sfbar-input:focus{outline:none;border-color:var(--c3);box-shadow:0 0 0 3px rgba(176,128,96,.1);background:var(--white);}
        .sfbar-clear{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--c2);cursor:pointer;font-size:.8rem;}
        .sfbar-select{padding:10px 30px 10px 12px;border:1.5px solid rgba(212,184,150,.35);border-radius:12px;font-size:.82rem;color:var(--text);background:var(--c0) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23907060' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 10px center;cursor:pointer;min-width:110px;appearance:none;font-family:inherit;}
        .sfbar-select:focus{outline:none;border-color:var(--c3);}
        .btn-act{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:50px;border:none;font-size:.82rem;font-weight:500;cursor:pointer;text-decoration:none;transition:all .2s;white-space:nowrap;font-family:inherit;}
        .btn-primary{background:var(--c3);color:var(--white);box-shadow:0 3px 12px rgba(176,128,96,.3);}
        .btn-primary:hover{background:var(--c4);transform:translateY(-1px);color:var(--white);}
        .btn-sec{background:var(--c1);color:var(--c4);border:1px solid var(--c2);}
        .btn-sec:hover{background:var(--c2);}

        .m-card{background:var(--white);border-radius:18px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 16px rgba(74,48,32,.07);overflow:hidden;}
        .m-head{padding:16px 24px;border-bottom:1px solid rgba(212,184,150,.2);background:var(--c0);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
        .m-title{font-size:1rem;font-weight:600;color:var(--c5);display:flex;align-items:center;gap:8px;}
        .m-title i{color:var(--c3);}
        .total-badge{background:var(--c1);color:var(--c4);font-size:.72rem;font-weight:700;padding:3px 10px;border-radius:50px;}
        .m-foot{padding:12px 24px;border-top:1px solid rgba(212,184,150,.15);background:var(--c0);}
        .head-actions{display:flex;gap:8px;flex-wrap:wrap;}

        /* School Group */
        .sg{border-bottom:1px solid rgba(212,184,150,.2);}
        .sg:last-child{border-bottom:none;}
        .sg-head{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;cursor:pointer;background:var(--c0);transition:background .2s;border-left:4px solid var(--c3);user-select:none;}
        .sg-head:hover{background:var(--c1);}
        .sg-left{display:flex;align-items:center;gap:12px;}
        .sg-logo{width:42px;height:42px;border-radius:10px;object-fit:cover;border:1.5px solid var(--c2);flex-shrink:0;}
        .sg-logo-ph{width:42px;height:42px;border-radius:10px;background:var(--c1);display:flex;align-items:center;justify-content:center;color:var(--c3);font-size:1rem;flex-shrink:0;}
        .sg-name{font-weight:600;color:var(--c5);font-size:.9rem;margin-bottom:3px;}
        .sg-meta{display:flex;align-items:center;gap:5px;flex-wrap:wrap;}
        .sg-chevron{color:var(--muted);font-size:.85rem;transition:transform .25s;}
        .sg-chevron.open{transform:rotate(180deg);}
        .sg-table-wrap{overflow:hidden;}
        .sg-table-wrap.collapsed{display:none;}

        .m-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:600;white-space:nowrap;}
        .mb-smp{background:rgba(176,128,96,.12);color:var(--c4);}
        .mb-negeri{background:#D1FAE5;color:#065F46;}
        .mb-swasta{background:rgba(176,128,96,.12);color:var(--c4);}
        .mb-count{background:var(--c1);color:var(--c4);}
        .mb-laki{background:rgba(120,168,200,.15);color:#2A5A80;}
        .mb-perempuan{background:#FCE7F3;color:#BE185D;}

        .m-table-wrap{overflow-x:auto;}
        .m-table{width:100%;border-collapse:collapse;}
        .m-table thead{background:var(--c1);border-bottom:2px solid var(--c2);}
        .alumni-g-table thead{background:#F5EFE8;}
        .m-table th{padding:10px 14px;font-size:.7rem;font-weight:600;color:var(--c4);text-transform:uppercase;letter-spacing:.07em;text-align:left;white-space:nowrap;}
        .m-table tbody tr{border-bottom:1px solid rgba(212,184,150,.12);transition:background .15s;}
        .m-table tbody tr:last-child{border-bottom:none;}
        .m-table tbody tr:hover{background:var(--c0);}
        .m-table td{padding:11px 14px;font-size:.875rem;color:var(--text);vertical-align:middle;}
        .text-center{text-align:center;}

        .row-num{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;background:var(--c1);color:var(--muted);font-size:.72rem;font-weight:600;}
        .alumni-photo{width:36px;height:36px;border-radius:50%;object-fit:cover;border:1.5px solid var(--c2);}
        .alumni-photo-ph{width:36px;height:36px;border-radius:50%;background:var(--c1);display:flex;align-items:center;justify-content:center;color:var(--c3);font-size:.85rem;}
        .alumni-name{font-weight:600;color:var(--c5);font-size:.875rem;margin-bottom:1px;}
        .alumni-detail{font-size:.72rem;color:var(--muted);}

        .angkatan-pill{display:inline-block;background:var(--c1);color:var(--c4);padding:2px 9px;border-radius:50px;font-size:.72rem;font-weight:600;}
        .tahun-pill{display:inline-block;background:rgba(176,128,96,.1);color:var(--c3);padding:2px 9px;border-radius:50px;font-size:.72rem;font-weight:700;}
        .jenjang-next-pill{display:inline-block;background:#D1FAE5;color:#065F46;padding:2px 9px;border-radius:50px;font-size:.72rem;font-weight:600;}

        .contact-cell{font-size:.75rem;color:var(--muted);}
        .contact-cell div{display:flex;align-items:center;gap:4px;margin-bottom:2px;}
        .contact-cell i{color:var(--c2);font-size:.65rem;}

        .m-actions{display:flex;gap:5px;justify-content:center;}
        .m-btn{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;border:none;cursor:pointer;font-size:.78rem;text-decoration:none;transition:all .2s;}
        .mb-view{background:#D1FAE5;color:#065F46;}
        .mb-view:hover{background:#A7F3D0;transform:scale(1.1);}
        .mb-edit{background:#FEF3C7;color:#92400E;}
        .mb-edit:hover{background:#FDE68A;transform:scale(1.1);}
        .mb-delete{background:#FEE2E2;color:#DC2626;}
        .mb-delete:hover{background:#FECACA;transform:scale(1.1);}

        .m-empty{text-align:center;padding:52px 20px;}
        .m-empty i{font-size:2.5rem;color:var(--c2);display:block;margin-bottom:14px;}
        .m-empty h3{font-size:1.1rem;font-weight:600;color:var(--c5);margin-bottom:6px;}
        .m-empty p{font-size:.85rem;color:var(--muted);}

        .m-pag-wrap{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;}
        .m-pag-info{font-size:.78rem;color:var(--muted);}
        .m-pag{display:flex;gap:5px;}
        .m-pag-btn{min-width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;border:1.5px solid rgba(212,184,150,.3);background:var(--white);color:var(--muted);cursor:pointer;font-size:.78rem;transition:all .2s;padding:0 6px;font-family:inherit;}
        .m-pag-btn:hover:not(.disabled):not(.active){border-color:var(--c3);color:var(--c4);}
        .m-pag-btn.active{background:var(--c4);border-color:var(--c4);color:var(--white);}
        .m-pag-btn.disabled{opacity:.35;cursor:not-allowed;pointer-events:none;}

        .hidden-row{display:none!important;}
        @media(max-width:768px){.sfbar{flex-direction:column;}.m-table th,.m-table td{padding:8px 10px;}.m-head{flex-direction:column;align-items:flex-start;}}
        @media print{.sfbar,.m-actions,.m-foot,.btn-act{display:none!important;}.sg-table-wrap.collapsed{display:block!important;}}
        </style>

        <div class="sfbar">
            <div class="sfbar-search">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari nama, NISN, atau email alumni..." class="sfbar-input">
                <button class="sfbar-clear" id="clearSearch" style="display:none;"><i class="fas fa-times"></i></button>
            </div>

            <select id="filterAngkatan" class="sfbar-select">
                <option value="">Semua Angkatan</option>
                @php $angkatanList = $alumni->pluck('angkatan')->filter()->unique()->sort()->reverse()->values(); @endphp
                @foreach($angkatanList as $thn)
                    <option value="{{ $thn }}">{{ $thn }}</option>
                @endforeach
            </select>
            @if(auth()->user()->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN)
            <select id="filterSekolah" class="sfbar-select">
                <option value="">Semua Sekolah</option>
                @foreach($sekolahList as $sk)
                    <option value="{{ $sk->id_sekolah }}">{{ $sk->nama_sekolah }}</option>
                @endforeach
                <option value="0">Tanpa Sekolah</option>
            </select>
            @endif
        <select id="limitData" class="sfbar-select">
                <option value="10">10</option>
                <option value="25" selected>25</option>
                <option value="50">50</option>
            </select>
           @if(auth()->user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN)
<a href="{{ route('alumni.cetak-pdf') }}" target="_blank" class="btn-act btn-sec">
    <i class="fas fa-print"></i> Cetak PDF
</a>
<a href="{{ route('alumni.export.excel') }}" target="_blank" class="btn-act btn-sec">
    <i class="fas fa-print"></i> Export Excel 
</a>
@endif
        </div>

        <div class="m-card">
    {{-- SESUDAH --}}
<div class="m-head">
    <span class="m-title"><i class="fas fa-user-graduate"></i> Data Alumni <span class="total-badge" id="totalBadge">{{ $alumni->count() }}</span></span>
    @if(auth()->user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN)
    <div class="head-actions">
        <a href="{{ route('alumni.create') }}" class="btn-act btn-primary"><i class="fas fa-user-plus"></i> Tambah</a>
        <a href="{{ route('alumni.import.form') }}" class="btn-act btn-sec"><i class="fas fa-file-excel"></i> Import Excel</a>
    </div>
    @endif
</div>

            <div id="alumniContent">

            @if(auth()->user()->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN)
            {{-- SUPERADMIN: grouped by sekolah --}}
            @php
                $grouped = $alumni->groupBy(function($a){
                    return $a->createdBy && $a->createdBy->id_sekolah ? $a->createdBy->id_sekolah : 0;
                })->sortBy(fn($items,$key) => $key == 0 ? 999999 : $key);
            @endphp

            @forelse($grouped as $skId => $alumniGrup)
                @php
                    if($skId == 0){ $skNama='Tanpa Sekolah'; $skStatus=null; $skJenjang=null; $skLogo=null; }
                    else { $sk=$alumniGrup->first()->createdBy->sekolah??null; $skNama=$sk->nama_sekolah??'Sekolah #'.$skId; $skStatus=$sk->status_sekolah??null; $skJenjang=$sk->jenjang_sekolah??null; $skLogo=$sk->logo_sekolah??null; }
                @endphp
                <div class="sg" data-sk="{{ $skId }}" id="sg-{{ $skId }}">
                    <div class="sg-head" onclick="toggleSG({{ $skId }})">
                        <div class="sg-left">
                            @if($skLogo)
                                <img src="{{ asset('storage/'.$skLogo) }}" class="sg-logo" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                <div class="sg-logo-ph" style="display:none;"><i class="fas fa-school"></i></div>
                            @else
                                <div class="sg-logo-ph"><i class="fas {{ $skId==0 ? 'fa-question' : 'fa-school' }}"></i></div>
                            @endif
                            <div>
                                <div class="sg-name">{{ $skNama }}</div>
                                <div class="sg-meta">
                                    @if($skJenjang) <span class="m-badge mb-smp">{{ $skJenjang }}</span> @endif
                                    @if($skStatus) <span class="m-badge {{ $skStatus==='NEGERI'?'mb-negeri':'mb-swasta' }}">{{ $skStatus }}</span> @endif
                                    <span class="m-badge mb-count" id="sgc-{{ $skId }}"><i class="fas fa-user-graduate"></i> {{ $alumniGrup->count() }} alumni</span>
                                </div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-down sg-chevron open" id="sgch-{{ $skId }}"></i>
                    </div>
                    <div class="sg-table-wrap" id="sgt-{{ $skId }}">
                        <table class="m-table alumni-g-table">
                            <thead>
                                <tr>
                                    <th style="width:40px;">No</th>
                                    <th style="width:42px;">Foto</th>
                                    <th style="width:110px;">NISN</th>
                                    <th>Nama Alumni</th>
                                    <th style="width:100px;">Gender</th>
                                    <th style="width:82px;">Angkatan</th>
                                    <th style="width:90px;">Lulus</th>
                                    <th>Jenjang Lanjut</th>
                                    <th>Kontak</th>
                                    @if(auth()->user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN)
<th style="width:95px;" class="text-center">Aksi</th>
@endif                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alumniGrup->values() as $idx => $item)
                                <tr class="alumni-row"
                                    data-sk="{{ $skId }}"
                                    data-jk="{{ $item->jenis_kelamin ?? '' }}"
                                    data-angkatan="{{ $item->angkatan ?? '' }}"
                                    data-search="{{ strtolower($item->nama_lengkap.' '.($item->nisn??'').' '.($item->email??'')) }}">
                                    <td class="text-center"><span class="row-num">{{ $idx+1 }}</span></td>
                                    <td>
                                        @if($item->foto)
                                            <img src="{{ asset('storage/'.$item->foto) }}" alt="" class="alumni-photo" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                            <div class="alumni-photo-ph" style="display:none;"><i class="fas fa-user-graduate"></i></div>
                                        @else
                                            <div class="alumni-photo-ph"><i class="fas fa-user-graduate"></i></div>
                                        @endif
                                    </td>
                                    <td style="font-family:ui-monospace,monospace;font-size:.78rem;">{{ $item->nisn ?? '-' }}</td>
                                    <td>
                                        <div class="alumni-name">{{ $item->nama_lengkap }}</div>
                                        @if($item->tempat_lahir && $item->tanggal_lahir)
                                        <div class="alumni-detail">{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d M Y') }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="m-badge {{ $item->jenis_kelamin==='Laki-laki'?'mb-laki':'mb-perempuan' }}">{{ $item->jenis_kelamin??'-' }}</span>
                                    </td>
                                    <td><span class="angkatan-pill">{{ $item->angkatan??'-' }}</span></td>
                                    <td><span class="tahun-pill">{{ $item->tahun_lulus??'-' }}</span></td>
                                    <td>@if($item->jenjang_selanjutnya??false)<span class="jenjang-next-pill">{{ $item->jenjang_selanjutnya }}</span>@else<span style="color:var(--muted);font-size:.8rem;">—</span>@endif</td>
                                    <td>
                                        <div class="contact-cell">
                                            @if($item->email)<div><i class="fas fa-envelope"></i>{{ Str::limit($item->email,22) }}</div>@endif
                                            @if($item->no_telp)<div><i class="fas fa-phone"></i>{{ $item->no_telp }}</div>@endif
                                        </div>
                                    </td>
                                   @if(auth()->user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN)
<td>
    <div class="m-actions">
        <a href="{{ route('alumni.show', $item->id_alumni) }}" class="m-btn mb-view" title="Detail"><i class="fas fa-eye"></i></a>
        <a href="{{ route('alumni.edit', $item->id_alumni) }}" class="m-btn mb-edit" title="Edit"><i class="fas fa-edit"></i></a>
        <button class="m-btn mb-delete" onclick="confirmDelete({{ $item->id_alumni }},'{{ addslashes($item->nama_lengkap) }}')" title="Hapus"><i class="fas fa-trash"></i></button>
    </div>
</td>
@endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="m-empty"><i class="fas fa-user-graduate"></i><h3>Belum ada data alumni</h3><p>Tambah alumni pertama</p></div>
            @endforelse

            @else
            {{-- ADMIN SEKOLAH: flat table --}}
            <div class="m-table-wrap">
                <table class="m-table">
                    <thead>
                        <tr>
                            <th style="width:40px;">No</th><th style="width:42px;">Foto</th>
                            <th style="width:110px;">NISN</th><th>Nama Alumni</th>
                            <th style="width:100px;">Gender</th><th style="width:82px;">Angkatan</th>
                            <th style="width:90px;">Lulus</th><th>Jenjang Lanjut</th>
                            <th>Kontak</th>@if(auth()->user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN)
<th style="width:95px;" class="text-center">Aksi</th>
@endif                        </tr>
                    </thead>
                    <tbody id="flatBody">
                        @forelse($alumni as $index => $item)
                        <tr data-jk="{{ $item->jenis_kelamin??'' }}"
                            data-angkatan="{{ $item->angkatan??'' }}"
                            data-search="{{ strtolower($item->nama_lengkap.' '.($item->nisn??'').' '.($item->email??'')) }}">
                            <td class="text-center"><span class="row-num">{{ $index+1 }}</span></td>
                            <td>
                                @if($item->foto)<img src="{{ asset('storage/'.$item->foto) }}" class="alumni-photo">
                                @else<div class="alumni-photo-ph"><i class="fas fa-user-graduate"></i></div>@endif
                            </td>
                            <td style="font-family:ui-monospace,monospace;font-size:.78rem;">{{ $item->nisn??'-' }}</td>
                            <td><div class="alumni-name">{{ $item->nama_lengkap }}</div>
                                @if($item->tempat_lahir&&$item->tanggal_lahir)<div class="alumni-detail">{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d M Y') }}</div>@endif</td>
                            <td><span class="m-badge {{ $item->jenis_kelamin==='Laki-laki'?'mb-laki':'mb-perempuan' }}">{{ $item->jenis_kelamin??'-' }}</span></td>
                            <td><span class="angkatan-pill">{{ $item->angkatan??'-' }}</span></td>
                            <td><span class="tahun-pill">{{ $item->tahun_lulus??'-' }}</span></td>
                            <td>@if($item->jenjang_selanjutnya??false)<span class="jenjang-next-pill">{{ $item->jenjang_selanjutnya }}</span>@else<span style="color:var(--muted);">—</span>@endif</td>
                            <td><div class="contact-cell">
                                @if($item->email)<div><i class="fas fa-envelope"></i>{{ Str::limit($item->email,22) }}</div>@endif
                                @if($item->no_telp)<div><i class="fas fa-phone"></i>{{ $item->no_telp }}</div>@endif
                            </div></td>
                            <td>
                        <div class="m-actions">
                                <a href="{{ route('alumni.show', $item->id_alumni) }}" class="m-btn mb-view"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('alumni.edit', $item->id_alumni) }}" class="m-btn mb-edit"><i class="fas fa-edit"></i></a>
                                <a href="{{ route('alumni.kartu', $item->id_alumni) }}" class="m-btn" style="background:#EDE9FE;color:#5B21B6;" target="_blank" title="Cetak Kartu"><i class="fas fa-id-card"></i></a>
                                <button class="m-btn mb-delete" onclick="confirmDelete({{ $item->id_alumni }},'{{ addslashes($item->nama_lengkap) }}')"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                        </tr>
                        @empty
                        <tr id="emptyRow"><td colspan="10"><div class="m-empty"><i class="fas fa-user-graduate"></i><h3>Belum ada alumni</h3><p>Tambah alumni pertama</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="m-foot">
                <div class="m-pag-wrap"><span class="m-pag-info" id="pagInfo"></span><nav class="m-pag" id="pagNav"></nav></div>
            </div>
            @endif

            </div>
        </div>

        @push('scripts')
        <script>
        const isSA={{ auth()->user()->jenis_pengguna===\App\Models\Pengguna::SUPERADMIN?'true':'false' }};
        document.addEventListener('DOMContentLoaded',()=>{
            const search=document.getElementById('searchInput'),clear=document.getElementById('clearSearch'),
                fJK=document.getElementById('filterJK'),fAng=document.getElementById('filterAngkatan'),
                fSk=document.getElementById('filterSekolah'),fL=document.getElementById('limitData'),
                badge=document.getElementById('totalBadge');
            search.addEventListener('input',()=>{clear.style.display=search.value?'block':'none';applyFilter();});
            clear.addEventListener('click',()=>{search.value='';clear.style.display='none';applyFilter();});
            [fJK,fAng,fSk,fL].forEach(el=>el&&el.addEventListener('change',applyFilter));

            function applyFilter(){
                const q=search.value.toLowerCase().trim(),jk=fJK?fJK.value:'',ang=fAng?fAng.value:'',sk=fSk?fSk.value:'';
                if(isSA){
                    let total=0;
                    document.querySelectorAll('.sg').forEach(group=>{
                        const gSk=group.dataset.sk;
                        let vis=0;
                        group.querySelectorAll('.alumni-row').forEach(r=>{
                            const match=(!q||(r.dataset.search||'').includes(q))&&(!jk||r.dataset.jk===jk)&&(!ang||r.dataset.angkatan===ang)&&(!sk||gSk===sk);
                            r.classList.toggle('hidden-row',!match);
                            if(match)vis++;
                        });
                        group.style.display=vis>0?'':'none';
                        const cnt=document.getElementById(`sgc-${gSk}`);
                        if(cnt)cnt.innerHTML=`<i class="fas fa-user-graduate"></i> ${vis} alumni`;
                        if(q||jk||ang||sk){
                            const wrap=document.getElementById(`sgt-${gSk}`),chevron=document.getElementById(`sgch-${gSk}`);
                            if(wrap&&vis>0){wrap.classList.remove('collapsed');if(chevron)chevron.classList.add('open');}
                        }
                        total+=vis;
                    });
                    if(badge)badge.textContent=total;
                } else {
                    const lim=fL?+fL.value:25;
                    let page=1,rows=[];
                    const all=[...document.querySelectorAll('#flatBody tr[data-search]')];
                    rows=all.filter(r=>(!q||(r.dataset.search||'').includes(q))&&(!jk||r.dataset.jk===jk)&&(!ang||r.dataset.angkatan===ang));
                    all.forEach(r=>r.style.display='none');
                    const empty=document.getElementById('emptyRow');
                    if(!rows.length){if(empty)empty.style.display='';if(badge)badge.textContent='0';return;}
                    if(empty)empty.style.display='none';
                    rows.forEach((r,i)=>{r.style.display=i<lim?'':'none';const n=r.querySelector('.row-num');if(n)n.textContent=i+1;});
                    if(badge)badge.textContent=rows.length;
                }
            }
            applyFilter();
        });

        function toggleSG(id){
            const wrap=document.getElementById(`sgt-${id}`),ch=document.getElementById(`sgch-${id}`);
            if(!wrap)return;
            const col=wrap.classList.contains('collapsed');
            wrap.classList.toggle('collapsed',!col);
            ch.classList.toggle('open',!col);
        }

        function confirmDelete(id,name){
            if(!confirm(`Hapus alumni "${name}"?`))return;
            const f=document.createElement('form');f.method='POST';f.action=`/alumni/${id}`;
            f.innerHTML=`<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">`;
            document.body.appendChild(f);f.submit();
        }
        </script>
        @endpush
        @endsection