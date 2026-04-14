@extends('layouts.app')
@section('title', 'Permohonan Sekolah')
@section('page-title', 'Permohonan Sekolah')
@section('breadcrumb', 'Permohonan')

@section('content')
<style>
:root{--c0:#FAF6F0;--c1:#EDE0D0;--c2:#D4B896;--c3:#B08060;--c4:#856040;--c5:#4A3020;--text:#2D1A0A;--muted:#907060;--white:#FFFFFF;}
*{box-sizing:border-box;}
.sfbar{background:var(--white);border-radius:16px;padding:14px 18px;margin-bottom:20px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 12px rgba(74,48,32,.06);display:flex;flex-wrap:wrap;gap:10px;align-items:center;}
.sfbar-search{flex:1;min-width:220px;position:relative;}
.sfbar-search i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--c2);font-size:.85rem;}
.sfbar-input{width:100%;padding:10px 36px 10px 40px;border:1.5px solid rgba(212,184,150,.35);border-radius:12px;font-size:.875rem;color:var(--text);background:var(--c0);transition:border-color .2s,box-shadow .2s;font-family:inherit;}
.sfbar-input:focus{outline:none;border-color:var(--c3);box-shadow:0 0 0 3px rgba(176,128,96,.1);background:var(--white);}
.sfbar-clear{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--c2);cursor:pointer;font-size:.8rem;}
.sfbar-select{padding:10px 30px 10px 12px;border:1.5px solid rgba(212,184,150,.35);border-radius:12px;font-size:.82rem;color:var(--text);background:var(--c0) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23907060' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 10px center;cursor:pointer;transition:border-color .2s;min-width:120px;appearance:none;font-family:inherit;}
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
.kode-pill{font-family:ui-monospace,monospace;font-size:.78rem;font-weight:700;color:var(--c4);background:var(--c1);padding:3px 10px;border-radius:6px;}
.m-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:600;white-space:nowrap;}
.mb-pending{background:#FEF3C7;color:#92400E;}
.mb-approved{background:#D1FAE5;color:#065F46;}
.mb-rejected{background:#FEE2E2;color:#991B1B;}
.mb-smp{background:rgba(176,128,96,.12);color:var(--c4);}
.contact-cell{font-size:.78rem;color:var(--muted);}
.contact-cell div{display:flex;align-items:center;gap:5px;margin-bottom:2px;}
.contact-cell i{color:var(--c2);font-size:.65rem;}
.m-actions{display:flex;gap:5px;justify-content:center;}
.m-btn{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;border:none;cursor:pointer;font-size:.78rem;text-decoration:none;transition:all .2s;}
.mb-view{background:var(--c1);color:var(--c4);}
.mb-view:hover{background:var(--c2);transform:scale(1.1);}
.mb-approve{background:#D1FAE5;color:#065F46;}
.mb-approve:hover{background:#A7F3D0;transform:scale(1.1);}
.mb-reject{background:#FEE2E2;color:#DC2626;}
.mb-reject:hover{background:#FECACA;transform:scale(1.1);}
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
.toast{position:fixed;top:20px;right:20px;z-index:9999;padding:12px 20px;border-radius:10px;color:#fff;font-size:.875rem;font-weight:500;box-shadow:0 4px 20px rgba(0,0,0,.2);animation:toastIn .3s ease;}
@keyframes toastIn{from{opacity:0;transform:translateY(-10px);}to{opacity:1;transform:translateY(0);}}
.toast.success{background:var(--c4);}
.toast.error{background:#DC2626;}
.alasan-opt:hover{border-color:var(--c3)!important;background:#FAF6F0;}
.alasan-opt:has(input:checked){border-color:var(--c4)!important;background:rgba(176,128,96,.07);}
@media(max-width:768px){.sfbar{flex-direction:column;}.sfbar-search{width:100%;}.m-table th,.m-table td{padding:9px 10px;}.m-head{flex-direction:column;align-items:flex-start;}}
</style>

{{-- SEARCH FILTER BAR --}}
<div class="sfbar">
    <div class="sfbar-search">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Cari kode, nama sekolah, email, atau no kontak..." class="sfbar-input">
        <button class="sfbar-clear" id="clearSearch" style="display:none;"><i class="fas fa-times"></i></button>
    </div>
    <select id="filterStatus" class="sfbar-select">
        <option value="">Semua Status</option>
        <option value="pending">Pending</option>
        <option value="disetujui">Disetujui</option>
        <option value="ditolak">Ditolak</option>
    </select>
    <select id="filterProvinsi" class="sfbar-select">
        <option value="">Semua Provinsi</option>
        @foreach($provinsi as $prov)
            <option value="{{ $prov->provinsiID }}">{{ $prov->nama_provinsi }}</option>
        @endforeach
    </select>
    <select id="limitData" class="sfbar-select">
        <option value="10">10 data</option>
        <option value="25" selected>25 data</option>
        <option value="50">50 data</option>
        <option value="100">100 data</option>
    </select>
</div>

{{-- TABLE CARD --}}
<div class="m-card">
    <div class="m-head">
        <span class="m-title"><i class="fas fa-file-signature"></i> Data Permohonan Sekolah</span>

    </div>

    <div class="m-table-wrap">
        <table class="m-table" id="tblPermohonan">
            <thead>
                <tr>
                    <th style="width:46px;">No</th>
                    <th style="width:130px;">Kode</th>
                    <th style="width:110px;">Tanggal</th>
                    <th>Nama Sekolah</th>
                    <th style="width:80px;">Jenjang</th>
                    <th>Kontak</th>
                    <th style="width:110px;">Status</th>
                    <th style="width:110px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="tblBody">
                @forelse($permohonan as $index => $p)
                <tr data-status="{{ $p->status_permohonan }}"
                    data-provinsi="{{ $p->provinsiID }}"
                    data-search="{{ strtolower($p->kode_permohonan.' '.$p->nama_sekolah.' '.$p->email_kontak.' '.$p->no_kontak) }}">
                    <td class="text-center"><span class="row-num">{{ $index + 1 }}</span></td>
                    <td><span class="kode-pill">{{ $p->kode_permohonan }}</span></td>
                    <td>
                        <div style="font-size:.82rem;font-weight:500;color:var(--c5);">{{ \Carbon\Carbon::parse($p->tanggal_permohonan)->format('d M Y') }}</div>
                        <div style="font-size:.72rem;color:var(--muted);">{{ \Carbon\Carbon::parse($p->tanggal_permohonan)->diffForHumans() }}</div>
                    </td>
                    <td><span style="font-weight:600;color:var(--c5);">{{ $p->nama_sekolah }}</span></td>
                    <td><span class="m-badge mb-smp">{{ $p->jenjang_sekolah }}</span></td>
                    <td>
                        <div class="contact-cell">
                            <div><i class="fas fa-envelope"></i> {{ $p->email_kontak }}</div>
                            <div><i class="fas fa-phone"></i> {{ $p->no_kontak }}</div>
                        </div>
                    </td>
                    <td>
                        @if($p->status_permohonan === 'pending')
                            <span class="m-badge mb-pending"><i class="fas fa-clock"></i> Pending</span>
                        @elseif($p->status_permohonan === 'disetujui')
                            <span class="m-badge mb-approved"><i class="fas fa-check-circle"></i> Disetujui</span>
                        @else
                            <span class="m-badge mb-rejected"><i class="fas fa-times-circle"></i> Ditolak</span>
                        @endif
                    </td>
                    <td>
                        <div class="m-actions">
                            <a href="{{ route('permohonan-sekolah.show', $p->id) }}" class="m-btn mb-view" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($p->status_permohonan === 'pending')
                            <button class="m-btn mb-approve"
                                    onclick="approvePermohonan({{ $p->id }})"
                                    title="Setujui">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="m-btn mb-reject"
                                    onclick="openRejectPanel({{ $p->id }}, '{{ addslashes($p->nama_sekolah) }}')"
                                    title="Tolak">
                                <i class="fas fa-times"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr id="emptyRow">
                    <td colspan="8">
                        <div class="m-empty">
                            <i class="fas fa-file-alt"></i>
                            <h3>Belum ada permohonan</h3>
                            <p>Belum ada permohonan sekolah yang masuk</p>
                        </div>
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

{{-- REJECT SLIDE PANEL --}}
<div id="rejectOverlay"
     style="display:none;position:fixed;inset:0;background:rgba(45,26,10,.45);z-index:200;backdrop-filter:blur(2px);"
     onclick="closeRejectPanel()"></div>

<div id="rejectPanel"
     style="position:fixed;top:0;right:0;height:100vh;width:420px;max-width:100vw;
            background:#fff;z-index:201;box-shadow:-8px 0 40px rgba(74,48,32,.18);
            transform:translateX(100%);transition:transform .35s cubic-bezier(.4,0,.2,1);
            display:flex;flex-direction:column;overflow:hidden;">

    <div style="padding:22px 24px 18px;background:var(--c5);flex-shrink:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
            <span style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;font-weight:600;color:#fff;">
                Tolak Permohonan
            </span>
            <button onclick="closeRejectPanel()"
                    style="background:rgba(255,255,255,.1);border:none;color:rgba(255,255,255,.7);
                           width:32px;height:32px;border-radius:8px;cursor:pointer;font-size:1rem;
                           display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="rejectSchoolName" style="font-size:.78rem;color:rgba(255,255,255,.5);"></div>
    </div>

    <div style="flex:1;overflow-y:auto;padding:24px;">

        <div style="margin-bottom:20px;">
            <label style="display:block;font-size:.72rem;font-weight:600;text-transform:uppercase;
                          letter-spacing:.07em;color:var(--c3);margin-bottom:10px;">
                Pilih Alasan Penolakan
            </label>
            <div style="display:flex;flex-direction:column;gap:8px;">
                @php
                $alasanOptions = [
                    'Data sekolah tidak lengkap atau tidak valid',
                    'Lokasi sekolah tidak termasuk wilayah yang dilayani',
                    'Jenjang sekolah tidak sesuai (bukan SMP)',
                    'Email atau nomor kontak tidak dapat diverifikasi',
                    'Sekolah sudah terdaftar sebelumnya dengan nama berbeda',
                    'Dokumen pendukung tidak memenuhi syarat',
                ];
                @endphp
                @foreach($alasanOptions as $opt)
                <label class="alasan-opt"
                       style="display:flex;align-items:flex-start;gap:10px;padding:10px 14px;
                              border:1.5px solid rgba(212,184,150,.35);border-radius:10px;
                              cursor:pointer;transition:all .2s;font-size:.82rem;color:var(--text);">
                    <input type="radio" name="alasan_reject" value="{{ $opt }}"
                           style="margin-top:2px;accent-color:var(--c4);cursor:pointer;flex-shrink:0;">
                    {{ $opt }}
                </label>
                @endforeach
                <label class="alasan-opt"
                       style="display:flex;align-items:flex-start;gap:10px;padding:10px 14px;
                              border:1.5px solid rgba(212,184,150,.35);border-radius:10px;
                              cursor:pointer;transition:all .2s;font-size:.82rem;color:var(--text);">
                    <input type="radio" name="alasan_reject" value="lainnya"
                           style="margin-top:2px;accent-color:var(--c4);cursor:pointer;flex-shrink:0;"
                           onchange="toggleAlasanLain(this)">
                    Lainnya (tulis sendiri)
                </label>
                <textarea id="alasanLainInput" placeholder="Tulis alasan penolakan..."
                          style="display:none;width:100%;padding:10px 14px;border:1.5px solid var(--c3);
                                 border-radius:10px;font-family:'Outfit',sans-serif;font-size:.82rem;
                                 color:var(--text);background:#FAF6F0;resize:vertical;min-height:80px;outline:none;"></textarea>
            </div>
        </div>

        <div>
            <label style="display:block;font-size:.72rem;font-weight:600;text-transform:uppercase;
                          letter-spacing:.07em;color:var(--c3);margin-bottom:8px;">
                Catatan Tambahan
                <span style="color:var(--muted);font-weight:400;text-transform:none;font-size:.72rem;">(Opsional)</span>
            </label>
            <textarea id="catatanInput"
                      placeholder="Tambahkan catatan untuk pemohon, misal: saran perbaikan, langkah selanjutnya, dll."
                      style="width:100%;padding:12px 14px;border:1.5px solid rgba(212,184,150,.35);
                             border-radius:10px;font-family:'Outfit',sans-serif;font-size:.82rem;
                             color:var(--text);background:#FAF6F0;resize:vertical;min-height:100px;
                             outline:none;line-height:1.6;transition:border-color .2s;"
                      onfocus="this.style.borderColor='var(--c3)'"
                      onblur="this.style.borderColor='rgba(212,184,150,.35)'"></textarea>
        </div>

        <div style="margin-top:16px;padding:12px 14px;background:#FEF3C7;border:1px solid #FDE68A;
                    border-radius:10px;font-size:.75rem;color:#92400E;line-height:1.5;">
            <i class="fas fa-info-circle" style="margin-right:5px;"></i>
            Email notifikasi beserta alasan penolakan akan dikirim otomatis ke pemohon.
        </div>
    </div>

    <div style="padding:16px 24px;border-top:1px solid rgba(212,184,150,.2);background:#FAF6F0;
                display:flex;gap:10px;flex-shrink:0;">
        <button onclick="closeRejectPanel()"
                style="flex:1;padding:11px;border-radius:50px;border:1.5px solid var(--c2);
                       background:transparent;color:var(--c4);font-size:.85rem;font-weight:500;
                       cursor:pointer;font-family:'Outfit',sans-serif;">
            Batal
        </button>
        <button id="submitRejectBtn" onclick="submitReject()"
                style="flex:2;padding:11px;border-radius:50px;border:none;
                       background:#DC2626;color:#fff;font-size:.85rem;font-weight:600;
                       cursor:pointer;font-family:'Outfit',sans-serif;
                       box-shadow:0 4px 16px rgba(220,38,38,.3);">
            <i class="fas fa-times-circle"></i> Tolak & Kirim Email
        </button>
    </div>
</div>

@push('scripts')
<script>
(function(){
    const search  = document.getElementById('searchInput');
    const clear   = document.getElementById('clearSearch');
    const fStatus = document.getElementById('filterStatus');
    const fProv   = document.getElementById('filterProvinsi');
    const fLimit  = document.getElementById('limitData');
    const body    = document.getElementById('tblBody');
    const info    = document.getElementById('pagInfo');
    const nav     = document.getElementById('pagNav');
    let page = 1, rows = [];

    search.addEventListener('input', () => { clear.style.display = search.value ? 'block' : 'none'; page=1; run(); });
    clear.addEventListener('click', () => { search.value=''; clear.style.display='none'; page=1; run(); });
    [fStatus,fProv,fLimit].forEach(el => el && el.addEventListener('change', () => { page=1; run(); }));

    function run(){
        const q    = search.value.toLowerCase().trim();
        const st   = fStatus.value;
        const prov = fProv.value;
        const lim  = +fLimit.value;
        const all  = [...body.querySelectorAll('tr[data-search]')];
        rows = all.filter(r =>
            (!q    || r.dataset.search.includes(q)) &&
            (!st   || r.dataset.status   === st) &&
            (!prov || r.dataset.provinsi === prov)
        );
        all.forEach(r => r.style.display='none');
        const empty = document.getElementById('emptyRow');
        if(!rows.length){ if(empty) empty.style.display=''; nav.innerHTML=''; info.textContent='Tidak ada data'; return; }
        if(empty) empty.style.display='none';
        const pages = Math.ceil(rows.length/lim);
        if(page>pages) page=pages;
        const s=(page-1)*lim, e=Math.min(s+lim,rows.length);
        rows.forEach((r,i)=>{ if(i>=s&&i<e){ r.style.display=''; const n=r.querySelector('.row-num'); if(n) n.textContent=i+1; } });
        info.textContent=`Menampilkan ${s+1}–${e} dari ${rows.length} data`;
        renderPag(pages);
    }

    function renderPag(total){
        nav.innerHTML=''; if(total<=1) return;
        const mk=(html,p,dis,act)=>{const b=document.createElement('button');b.className='m-pag-btn'+(dis?' disabled':'')+(act?' active':'');b.innerHTML=html;if(!dis&&!act)b.onclick=()=>{page=p;run();};return b;};
        nav.appendChild(mk('<i class="fas fa-chevron-left"></i>',page-1,page===1,false));
        let s=Math.max(1,page-2),e=Math.min(total,s+4); if(e-s<4)s=Math.max(1,e-4);
        for(let i=s;i<=e;i++) nav.appendChild(mk(i,i,false,i===page));
        nav.appendChild(mk('<i class="fas fa-chevron-right"></i>',page+1,page===total,false));
    }
    run();
})();

function approvePermohonan(id) {
    if (!id || !confirm('Setujui permohonan ini?')) return;
    fetch(`/permohonan-sekolah/${id}/approve`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(r => r.json())
    .then(d => {
        showToast(d.success ? 'success' : 'error', d.message);
        if (d.success) setTimeout(() => location.reload(), 1500);
    })
    .catch(() => showToast('error', 'Terjadi kesalahan jaringan'));
}

// ── REJECT PANEL ────────────────────────────
let _rejectId = null;

function openRejectPanel(id, name) {
    _rejectId = id;
    document.getElementById('rejectSchoolName').textContent = name || '';
    document.querySelectorAll('input[name="alasan_reject"]').forEach(r => r.checked = false);
    document.getElementById('alasanLainInput').style.display = 'none';
    document.getElementById('alasanLainInput').value = '';
    document.getElementById('catatanInput').value = '';
    document.getElementById('rejectOverlay').style.display = 'block';
    setTimeout(() => document.getElementById('rejectPanel').style.transform = 'translateX(0)', 10);
    document.body.style.overflow = 'hidden';
}

function closeRejectPanel() {
    document.getElementById('rejectPanel').style.transform = 'translateX(100%)';
    setTimeout(() => document.getElementById('rejectOverlay').style.display = 'none', 350);
    document.body.style.overflow = '';
}

function toggleAlasanLain(el) {
    const ta = document.getElementById('alasanLainInput');
    if (el.checked && el.value === 'lainnya') { ta.style.display = 'block'; ta.focus(); }
    else { ta.style.display = 'none'; }
}

function submitReject() {
    const selected = document.querySelector('input[name="alasan_reject"]:checked');
    if (!selected) { alert('Pilih alasan penolakan terlebih dahulu!'); return; }

    let alasan = selected.value;
    if (alasan === 'lainnya') {
        alasan = document.getElementById('alasanLainInput').value.trim();
        if (!alasan) { alert('Tulis alasan penolakan!'); return; }
    }

    const catatan = document.getElementById('catatanInput').value.trim();
    const btn = document.getElementById('submitRejectBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

    fetch(`/permohonan-sekolah/${_rejectId}/reject`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ alasan, catatan })
    })
    .then(r => r.json())
    .then(d => {
        closeRejectPanel();
        showToast(d.success ? 'success' : 'error', d.message || (d.success ? 'Permohonan ditolak' : 'Gagal'));
        if (d.success) setTimeout(() => location.reload(), 1500);
    })
    .catch(() => showToast('error', 'Terjadi kesalahan jaringan'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-times-circle"></i> Tolak & Kirim Email';
    });
}

function showToast(type, msg) {
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => { t.style.opacity='0'; t.style.transition='opacity .4s'; setTimeout(()=>t.remove(),400); }, 3000);
}
</script>
@endpush
@endsection