@extends('layouts.app')
@section('title', 'Data Sekolah')
@section('page-title', 'Data Sekolah')
@section('breadcrumb', 'Sekolah')

@section('content')
<style>
:root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
*{box-sizing:border-box;}
.m-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
@media(max-width:900px){.m-stats{grid-template-columns:repeat(2,1fr);}}
@media(max-width:500px){.m-stats{grid-template-columns:1fr;}}
.m-stat{background:var(--white);border-radius:14px;padding:18px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 10px rgba(74,48,32,.06);display:flex;align-items:center;gap:14px;transition:transform .2s;}
.m-stat:hover{transform:translateY(-3px);}
.m-stat-ico{width:44px;height:44px;border-radius:11px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:1rem;}
.ico-brown{background:rgba(176,128,96,.12);color:var(--c3);}
.ico-green{background:rgba(160,200,120,.12);color:#4A8020;}
.ico-red{background:rgba(220,100,80,.12);color:#A03020;}
.ico-amber{background:rgba(200,160,80,.12);color:#806020;}
.m-stat-num{font-size:1.8rem;font-weight:600;color:var(--c5);line-height:1;}
.m-stat-lbl{font-size:.72rem;color:var(--muted);margin-top:2px;}

.sfbar{background:var(--white);border-radius:16px;padding:14px 18px;margin-bottom:20px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 12px rgba(74,48,32,.06);display:flex;flex-wrap:wrap;gap:10px;align-items:center;}
.sfbar-search{flex:1;min-width:220px;position:relative;}
.sfbar-search i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--c2);font-size:.85rem;}
.sfbar-input{width:100%;padding:10px 36px 10px 40px;border:1.5px solid rgba(212,184,150,.35);border-radius:12px;font-size:.875rem;color:var(--text);background:var(--c0);transition:border-color .2s;font-family:inherit;}
.sfbar-input:focus{outline:none;border-color:var(--c3);box-shadow:0 0 0 3px rgba(176,128,96,.1);background:var(--white);}
.sfbar-clear{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--c2);cursor:pointer;font-size:.8rem;}
.sfbar-select{padding:10px 30px 10px 12px;border:1.5px solid rgba(212,184,150,.35);border-radius:12px;font-size:.82rem;color:var(--text);background:var(--c0) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23907060' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 10px center;cursor:pointer;min-width:120px;appearance:none;font-family:inherit;}
.sfbar-select:focus{outline:none;border-color:var(--c3);}
.btn-act{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:50px;border:none;font-size:.82rem;font-weight:500;cursor:pointer;text-decoration:none;transition:all .2s;white-space:nowrap;font-family:inherit;}
.btn-primary{background:var(--c3);color:var(--white);box-shadow:0 3px 12px rgba(176,128,96,.3);}
.btn-primary:hover{background:var(--c4);transform:translateY(-1px);color:var(--white);}
.btn-sec{background:var(--c1);color:var(--c4);border:1px solid var(--c2);}
.btn-sec:hover{background:var(--c2);}

.m-alert{display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:12px;margin-bottom:18px;font-size:.85rem;font-weight:500;}
.m-alert button{margin-left:auto;background:none;border:none;cursor:pointer;opacity:.6;}
.m-alert-s{background:#EDFAF1;border:1px solid #A8E6BF;color:#1A6B38;}
.m-alert-e{background:#FEF0EE;border:1px solid #F4B8B0;color:#A1200F;}

.m-card{background:var(--white);border-radius:18px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 16px rgba(74,48,32,.07);overflow:hidden;}
.m-head{padding:16px 24px;border-bottom:1px solid rgba(212,184,150,.2);background:var(--c0);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
.m-title{font-size:1rem;font-weight:600;color:var(--c5);display:flex;align-items:center;gap:8px;}
.m-title i{color:var(--c3);}
.total-badge{background:var(--c1);color:var(--c4);font-size:.72rem;font-weight:700;padding:3px 10px;border-radius:50px;}
.m-foot{padding:12px 24px;border-top:1px solid rgba(212,184,150,.15);background:var(--c0);}

.m-table-wrap{overflow-x:auto;}
.m-table{width:100%;border-collapse:collapse;}
.m-table thead{background:var(--c1);border-bottom:2px solid var(--c2);}
.m-table th{padding:11px 16px;font-size:.7rem;font-weight:600;color:var(--c4);text-transform:uppercase;letter-spacing:.07em;text-align:left;white-space:nowrap;}
.m-table tbody tr{border-bottom:1px solid rgba(212,184,150,.15);transition:background .15s;}
.m-table tbody tr:last-child{border-bottom:none;}
.m-table tbody tr:hover{background:var(--c0);}
.m-table td{padding:12px 16px;font-size:.875rem;color:var(--text);vertical-align:middle;}
.text-center{text-align:center;}

.row-num{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;background:var(--c1);color:var(--muted);font-size:.72rem;font-weight:600;}
.school-logo{width:38px;height:38px;border-radius:8px;object-fit:cover;border:1.5px solid var(--c2);}
.logo-ph{width:38px;height:38px;border-radius:8px;background:var(--c1);display:flex;align-items:center;justify-content:center;color:var(--c3);font-size:.9rem;}
.school-name{font-weight:600;color:var(--c5);font-size:.875rem;margin-bottom:2px;}
.school-tel{font-size:.72rem;color:var(--muted);display:flex;align-items:center;gap:4px;}

.m-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:600;white-space:nowrap;}
.mb-smp{background:rgba(176,128,96,.12);color:var(--c4);}
.mb-negeri{background:#D1FAE5;color:#065F46;}
.mb-swasta{background:rgba(176,128,96,.12);color:var(--c4);}
.mb-akred-a{background:#D1FAE5;color:#065F46;}
.mb-akred-b{background:rgba(120,168,200,.15);color:#2A5A80;}
.mb-akred-c{background:#FEF3C7;color:#92400E;}
.mb-default{background:var(--c1);color:var(--muted);}

.addr-main{font-size:.82rem;color:var(--text);margin-bottom:2px;}
.addr-sub{font-size:.72rem;color:var(--muted);}

.alumni-cnt-btn{display:inline-flex;align-items:center;gap:5px;background:var(--c1);color:var(--c4);border:1px solid var(--c2);border-radius:50px;padding:4px 12px;cursor:pointer;font-size:.75rem;font-weight:600;transition:all .2s;font-family:inherit;}
.alumni-cnt-btn:hover,.alumni-cnt-btn.active{background:var(--c4);color:var(--white);border-color:var(--c4);}

.m-actions{display:flex;gap:5px;justify-content:center;}
.m-btn{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;border:none;cursor:pointer;font-size:.78rem;text-decoration:none;transition:all .2s;}
.mb-view{background:var(--c1);color:var(--c4);}
.mb-view:hover{background:var(--c2);transform:scale(1.1);}
.mb-edit{background:#FEF3C7;color:#92400E;}
.mb-edit:hover{background:#FDE68A;transform:scale(1.1);}
.mb-delete{background:#FEE2E2;color:#DC2626;}
.mb-delete:hover{background:#FECACA;transform:scale(1.1);}

.ae-row td{padding:0!important;}
.ae-content{padding:16px 20px;background:var(--c0);border-top:2px solid var(--c3);}
.ae-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.ae-title{font-weight:600;color:var(--c5);font-size:.9rem;display:flex;align-items:center;gap:6px;}
.ae-title i{color:var(--c3);}
.ae-close{background:none;border:none;cursor:pointer;color:var(--muted);font-size:1rem;padding:4px;border-radius:6px;}
.ae-close:hover{color:#DC2626;background:#FEE2E2;}
.ae-table{width:100%;border-collapse:collapse;background:var(--white);border-radius:10px;overflow:hidden;font-size:.82rem;box-shadow:0 1px 6px rgba(74,48,32,.08);}
.ae-table thead{background:var(--c4);}
.ae-table th{padding:8px 14px;color:#fff;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;text-align:left;}
.ae-table tbody tr{border-bottom:1px solid rgba(212,184,150,.15);}
.ae-table tbody tr:last-child{border-bottom:none;}
.ae-table tbody tr:hover{background:var(--c0);}
.ae-table td{padding:8px 14px;color:var(--text);}
.ae-loading{text-align:center;padding:20px;color:var(--muted);font-size:.85rem;}
.ae-empty{text-align:center;padding:20px;color:var(--muted);font-size:.85rem;}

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

@media(max-width:768px){.sfbar{flex-direction:column;}.m-table th,.m-table td{padding:9px 10px;}.m-head{flex-direction:column;align-items:flex-start;}}
</style>

@if(session('success'))
<div class="m-alert m-alert-s" id="alertOk"><i class="fas fa-check-circle"></i> {{ session('success') }}<button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button></div>
@endif
@if(session('error'))
<div class="m-alert m-alert-e" id="alertErr"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}<button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button></div>
@endif



{{-- SEARCH BAR --}}
<div class="sfbar">
    <div class="sfbar-search">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Cari nama sekolah, NPSN, atau alamat..." class="sfbar-input">
        <button class="sfbar-clear" id="clearSearch" style="display:none;"><i class="fas fa-times"></i></button>
    </div>
    <select id="filterStatus" class="sfbar-select">
        <option value="">Semua Status</option>
        <option value="NEGERI">Negeri</option>
        <option value="SWASTA">Swasta</option>
    </select>
    @if(auth()->user()->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN)
    <select id="filterProvinsi" class="sfbar-select">
        <option value="">Semua Provinsi</option>
        @foreach($provinsis as $prov)
            <option value="{{ $prov->provinsiID }}">{{ $prov->nama_provinsi }}</option>
        @endforeach
    </select>
    @endif
    <select id="limitData" class="sfbar-select">
        <option value="10">10 data</option>
        <option value="25" selected>25 data</option>
        <option value="50">50 data</option>
    </select>
</div>

{{-- TABLE --}}
<div class="m-card">
    <div class="m-head">
        <span class="m-title"><i class="fas fa-school"></i> Data Sekolah <span class="total-badge" id="totalBadge">{{ $sekolah->count() }}</span></span>
    </div>
    <div class="m-table-wrap">
        <table class="m-table">
            <thead>
                <tr>
                    <th style="width:46px;">No</th>
                    <th style="width:50px;">Logo</th>
                    <th style="width:110px;">NPSN</th>
                    <th>Nama Sekolah</th>
                    <th style="width:80px;">Jenjang</th>
                    <th style="width:90px;">Status</th>
                    <th>Alamat</th>
                    <th style="width:130px;">Kabupaten</th>
                    @if(auth()->user()->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN)
                    <th style="width:90px;" class="text-center">Alumni</th>
                    @endif
                    @if(auth()->user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN)
<th style="width:100px;" class="text-center">Aksi</th>
@endif                </tr>
            </thead>
            <tbody id="tblBody">
                @forelse($sekolah as $index => $s)
                <tr data-status="{{ $s->status_sekolah }}"
                    data-provinsi="{{ $s->provinsiID }}"
                    data-search="{{ strtolower($s->nama_sekolah.' '.$s->npsn_sekolah.' '.($s->alamat_sekolah ?? '')) }}">
                    <td class="text-center"><span class="row-num">{{ $index + 1 }}</span></td>
                    <td>
                        @if($s->logo_sekolah)
                            <img src="{{ asset('storage/'.$s->logo_sekolah) }}" class="school-logo" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                            <div class="logo-ph" style="display:none;"><i class="fas fa-school"></i></div>
                        @else
                            <div class="logo-ph"><i class="fas fa-school"></i></div>
                        @endif
                    </td>
                    <td><span style="font-family:ui-monospace,monospace;font-size:.78rem;">{{ $s->npsn_sekolah }}</span></td>
                    <td>
                        <div class="school-name">{{ $s->nama_sekolah }}</div>
                        <div class="school-tel"><i class="fas fa-phone"></i> {{ $s->telepon_sekolah ?? '—' }}</div>
                    </td>
                    <td><span class="m-badge mb-smp">{{ $s->jenjang_sekolah }}</span></td>
                    <td>
                        <span class="m-badge {{ $s->status_sekolah === 'NEGERI' ? 'mb-negeri' : 'mb-swasta' }}">
                            {{ $s->status_sekolah }}
                        </span>
                    </td>
                    <td>
                        <div class="addr-main">{{ Str::limit($s->alamat_sekolah ?? '—', 35) }}</div>
                        <div class="addr-sub">{{ optional($s->kecamatan)->nama_kecamatan }}</div>
                    </td>
                    <td style="font-size:.82rem;">{{ optional($s->kabupaten)->nama_kabupaten ?? '—' }}</td>
                    @if(auth()->user()->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN)
                    <td class="text-center">
                        <button class="alumni-cnt-btn" id="acb-{{ $s->id_sekolah }}"
                                onclick="toggleAlumni({{ $s->id_sekolah }})">
                            <i class="fas fa-users"></i>
                            <span id="acc-{{ $s->id_sekolah }}">—</span>                        </button>
                    </td>
                    @endif
@if(auth()->user()->jenis_pengguna !== \App\Models\Pengguna::SUPERADMIN)
<td>
    <div class="m-actions">
        <a href="{{ route('sekolah.show', $s->id_sekolah) }}" class="m-btn mb-view" title="Detail"><i class="fas fa-eye"></i></a>
        <a href="{{ route('sekolah.edit', $s->id_sekolah) }}" class="m-btn mb-edit" title="Edit"><i class="fas fa-edit"></i></a>
    </div>
</td>
@endif
                </tr>
                @if(auth()->user()->jenis_pengguna === \App\Models\Pengguna::SUPERADMIN)
                <tr class="ae-row" id="aer-{{ $s->id_sekolah }}" style="display:none;">
                    <td colspan="10">
                        <div class="ae-content" id="aec-{{ $s->id_sekolah }}">
                                                    </div>
                    </td>
                </tr>
                @endif
                @empty
                <tr id="emptyRow">
                    <td colspan="10">
                        <div class="m-empty"><i class="fas fa-school"></i><h3>Belum ada data sekolah</h3><p>Tambah sekolah pertama ke sistem</p></div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="m-foot">
        <div class="m-pag-wrap">
            <span class="m-pag-info" id="pagInfo"></span>
            <nav class="m-pag" id="pagNav"></nav>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function(){
    const search=document.getElementById('searchInput'),clear=document.getElementById('clearSearch'),
          fSt=document.getElementById('filterStatus'),fPr=document.getElementById('filterProvinsi'),
          fL=document.getElementById('limitData'),body=document.getElementById('tblBody'),
          info=document.getElementById('pagInfo'),nav=document.getElementById('pagNav'),
          badge=document.getElementById('totalBadge');
    let page=1,rows=[];
    search.addEventListener('input',()=>{clear.style.display=search.value?'block':'none';page=1;run();});
    clear.addEventListener('click',()=>{search.value='';clear.style.display='none';page=1;run();});
    [fSt,fPr,fL].forEach(el=>el&&el.addEventListener('change',()=>{page=1;run();}));
    function run(){
        const q=search.value.toLowerCase().trim(),st=fSt.value,pr=fPr?fPr.value:'',lim=+fL.value;
        const all=[...body.querySelectorAll('tr[data-search]')];
        rows=all.filter(r=>(!q||r.dataset.search.includes(q))&&(!st||r.dataset.status===st)&&(!pr||r.dataset.provinsi===pr));
        all.forEach(r=>r.style.display='none');
        document.querySelectorAll('.ae-row').forEach(r=>r.style.display='none');
        document.querySelectorAll('.alumni-cnt-btn').forEach(b=>b.classList.remove('active'));
        const empty=document.getElementById('emptyRow');
        if(!rows.length){if(empty)empty.style.display='';nav.innerHTML='';info.textContent='Tidak ada data';if(badge)badge.textContent='0';return;}
        if(empty)empty.style.display='none';
        const pages=Math.ceil(rows.length/lim);if(page>pages)page=pages;
        const s=(page-1)*lim,e=Math.min(s+lim,rows.length);
        rows.forEach((r,i)=>{if(i>=s&&i<e){r.style.display='';const n=r.querySelector('.row-num');if(n)n.textContent=i+1;}});
        info.textContent=`Menampilkan ${s+1}–${e} dari ${rows.length} data`;
        if(badge)badge.textContent=rows.length;
        renderPag(pages);
    }
    function renderPag(total){
        nav.innerHTML='';if(total<=1)return;
        const mk=(h,p,d,a)=>{const b=document.createElement('button');b.className='m-pag-btn'+(d?' disabled':'')+(a?' active':'');b.innerHTML=h;if(!d&&!a)b.onclick=()=>{page=p;run();};return b;};
        nav.appendChild(mk('<i class="fas fa-chevron-left"></i>',page-1,page===1,false));
        let s=Math.max(1,page-2),e=Math.min(total,s+4);if(e-s<4)s=Math.max(1,e-4);
        for(let i=s;i<=e;i++)nav.appendChild(mk(i,i,false,i===page));
        nav.appendChild(mk('<i class="fas fa-chevron-right"></i>',page+1,page===total,false));
    }
    run();
    ['alertOk','alertErr'].forEach(id=>{const el=document.getElementById(id);if(el)setTimeout(()=>el.remove(),4000);});
})();

const aCache={};

function fetchAlumni(id,expand){
    if(aCache[id]!==undefined){updateAE(id,aCache[id],expand);return;}
    fetch(`/sekolah/${id}/alumni`,{headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}})
    .then(r=>r.json())
    .then(d=>{aCache[id]=d;updateAE(id,d,expand);})
    .catch(()=>{
        const c=document.getElementById(`acc-${id}`);
        if(c)c.textContent='?';
        const row=document.getElementById(`aer-${id}`);
        if(row)row.style.display='none';
    });
}

function updateAE(id,data,expand){
    const cnt=document.getElementById(`acc-${id}`);
    if(cnt)cnt.textContent=data.total;
    if(!expand)return;
    const content=document.getElementById(`aec-${id}`);
    if(!content)return;
    let html='';
    if(data.total===0){
        html=`<div class="ae-empty"><i class="fas fa-user-graduate" style="font-size:1.5rem;color:var(--c2);display:block;margin-bottom:6px;"></i>Belum ada alumni untuk sekolah ini</div>`;
    } else {
        const r=data.alumni.map((a,i)=>`<tr>
            <td style="text-align:center;">${i+1}</td>
            <td><div style="font-weight:600;color:var(--c5);">${a.nama_lengkap??'-'}</div><div style="font-size:.72rem;color:var(--muted);">${a.email??''}</div></td>
            <td style="font-family:monospace;">${a.nisn??'-'}</td>
            <td><span style="background:var(--c1);color:var(--c4);padding:2px 8px;border-radius:50px;font-size:.72rem;font-weight:600;">${a.angkatan??'-'}</span></td>
            <td style="font-weight:700;color:var(--c3);">${a.tahun_lulus??'-'}</td>
            <td>${a.no_telp??'-'}</td>
        </tr>`).join('');
        html=`<table class="ae-table"><thead><tr><th style="width:40px;">No</th><th>Nama</th><th style="width:120px;">NISN</th><th style="width:80px;">Angkatan</th><th style="width:100px;">Lulus</th><th>Telepon</th></tr></thead><tbody>${r}</tbody></table>`;
    }
    content.innerHTML=`<div class="ae-head"><div class="ae-title"><i class="fas fa-user-graduate"></i> ${data.sekolah} <span style="background:var(--c4);color:#fff;font-size:.68rem;padding:2px 8px;border-radius:50px;margin-left:4px;">${data.total} alumni</span></div><button class="ae-close" onclick="closeAE(${id})"><i class="fas fa-times"></i></button></div>${html}`;
}

function toggleAlumni(id){
    const row=document.getElementById(`aer-${id}`),btn=document.getElementById(`acb-${id}`);
    const open=row.style.display!=='none';
    if(open){row.style.display='none';btn.classList.remove('active');}
    else{
        document.querySelectorAll('.ae-row').forEach(r=>r.style.display='none');
        document.querySelectorAll('.alumni-cnt-btn').forEach(b=>b.classList.remove('active'));
        row.style.display='';btn.classList.add('active');
        if(aCache[id]===undefined){
            const content=document.getElementById(`aec-${id}`);
            if(content)content.innerHTML='<div class="ae-loading"><i class="fas fa-spinner fa-spin"></i> Memuat data alumni...</div>';
        }
        fetchAlumni(id,true);
    }
}

function closeAE(id){
    const row=document.getElementById(`aer-${id}`),btn=document.getElementById(`acb-${id}`);
    if(row)row.style.display='none';
    if(btn)btn.classList.remove('active');
}
</script>
@endpush
@endsection