@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('breadcrumb', 'Pengguna')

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
.sfbar-select{padding:10px 30px 10px 12px;border:1.5px solid rgba(212,184,150,.35);border-radius:12px;font-size:.82rem;color:var(--text);background:var(--c0) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23907060' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 10px center;cursor:pointer;min-width:130px;appearance:none;font-family:inherit;}
.sfbar-select:focus{outline:none;border-color:var(--c3);}
.btn-act{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:50px;border:none;font-size:.82rem;font-weight:500;cursor:pointer;text-decoration:none;transition:all .2s;white-space:nowrap;font-family:inherit;}
.btn-primary{background:var(--c3);color:var(--white);box-shadow:0 3px 12px rgba(176,128,96,.3);}
.btn-primary:hover{background:var(--c4);transform:translateY(-1px);color:var(--white);}
.btn-sec{background:var(--c1);color:var(--c4);border:1px solid var(--c2);}
.btn-sec:hover{background:var(--c2);}
.m-alert{display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:12px;margin-bottom:18px;font-size:.85rem;font-weight:500;}
.m-alert button{margin-left:auto;background:none;border:none;cursor:pointer;opacity:.6;}
.m-alert-s{background:#EDFAF1;border:1px solid #A8E6BF;color:#1A6B38;}
.m-card{background:var(--white);border-radius:18px;border:1px solid rgba(212,184,150,.2);box-shadow:0 2px 16px rgba(74,48,32,.07);overflow:hidden;}
.m-head{padding:16px 24px;border-bottom:1px solid rgba(212,184,150,.2);background:var(--c0);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
.m-title{font-size:1rem;font-weight:600;color:var(--c5);display:flex;align-items:center;gap:8px;}
.m-title i{color:var(--c3);}
.total-badge{background:var(--c1);color:var(--c4);font-size:.72rem;font-weight:700;padding:3px 10px;border-radius:50px;}
.m-foot{padding:12px 24px;border-top:1px solid rgba(212,184,150,.15);background:var(--c0);}

/* School Group - sama persis kayak sekolah/alumni */
.sg{border-bottom:1px solid rgba(212,184,150,.2);}
.sg:last-child{border-bottom:none;}
.sg-head{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;cursor:pointer;background:var(--c0);transition:background .2s;border-left:4px solid var(--c3);user-select:none;}
.sg-head:hover{background:var(--c1);}
.sg-left{display:flex;align-items:center;gap:12px;}
.sg-logo-ph{width:40px;height:40px;border-radius:10px;background:var(--c1);display:flex;align-items:center;justify-content:center;color:var(--c3);font-size:.9rem;flex-shrink:0;}
.sg-name{font-weight:600;color:var(--c5);font-size:.9rem;margin-bottom:3px;}
.sg-meta{display:flex;align-items:center;gap:5px;flex-wrap:wrap;}
.sg-chevron{color:var(--muted);font-size:.85rem;transition:transform .25s;}
.sg-chevron.open{transform:rotate(180deg);}
.sg-table-wrap{overflow:hidden;}
.sg-table-wrap.collapsed{display:none;}

.m-table-wrap{overflow-x:auto;}
.m-table{width:100%;border-collapse:collapse;}
.m-table thead{background:var(--c1);border-bottom:2px solid var(--c2);}
.pg-table thead{background:#F5EFE8;}
.m-table th{padding:10px 14px;font-size:.7rem;font-weight:600;color:var(--c4);text-transform:uppercase;letter-spacing:.07em;text-align:left;white-space:nowrap;}
.m-table tbody tr{border-bottom:1px solid rgba(212,184,150,.12);transition:background .15s;}
.m-table tbody tr:last-child{border-bottom:none;}
.m-table tbody tr:hover{background:var(--c0);}
.m-table td{padding:11px 14px;font-size:.875rem;color:var(--text);vertical-align:middle;}
.text-center{text-align:center;}
.row-num{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;background:var(--c1);color:var(--muted);font-size:.72rem;font-weight:600;}
.user-ava{width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,var(--c3),var(--c5));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.82rem;flex-shrink:0;}
.user-cell{display:flex;align-items:center;gap:10px;}
.user-name{font-weight:600;color:var(--c5);font-size:.875rem;}
.user-email{font-size:.72rem;color:var(--muted);}

.m-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:600;white-space:nowrap;}
.mb-superadmin{background:rgba(74,48,32,.1);color:var(--c5);}
.mb-admin{background:rgba(120,168,200,.15);color:#2A5A80;}
.mb-guru{background:rgba(160,200,120,.15);color:#3A6A20;}
.mb-luar{background:rgba(176,128,96,.12);color:var(--c4);}
.mb-count{background:var(--c1);color:var(--c4);}
.mb-default{background:var(--c1);color:var(--c4);}

.m-actions{display:flex;gap:5px;justify-content:center;}
.m-btn{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;border:none;cursor:pointer;font-size:.78rem;text-decoration:none;transition:all .2s;}
.mb-edit{background:#FEF3C7;color:#92400E;}
.mb-edit:hover{background:#FDE68A;transform:scale(1.1);}
.mb-delete{background:#FEE2E2;color:#DC2626;}
.mb-delete:hover{background:#FECACA;transform:scale(1.1);}

.m-empty{text-align:center;padding:52px 20px;}
.m-empty i{font-size:2.5rem;color:var(--c2);display:block;margin-bottom:14px;}
.m-empty h3{font-size:1.1rem;font-weight:600;color:var(--c5);margin-bottom:6px;}
.m-empty p{font-size:.85rem;color:var(--muted);}
.hidden-row{display:none!important;}
@media(max-width:768px){.sfbar{flex-direction:column;}.m-table th,.m-table td{padding:8px 10px;}}
</style>

@if(session('success'))
<div class="m-alert m-alert-s" id="alertOk"><i class="fas fa-check-circle"></i> {{ session('success') }}<button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button></div>
@endif

<div class="sfbar">
    <div class="sfbar-search">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Cari nama atau email pengguna..." class="sfbar-input">
        <button class="sfbar-clear" id="clearSearch" style="display:none;"><i class="fas fa-times"></i></button>
    </div>
    <select id="filterJenis" class="sfbar-select">
        <option value="">Semua Jenis</option>
        <option value="superadmin">Super Admin</option>
        <option value="admin_smp">Admin SMP</option>
        <option value="guru_smp">Guru SMP</option>
        <option value="admin_sekolah_luar">Admin Sekolah Luar</option>
    </select>
</div>

<div class="m-card">
    <div class="m-head">
        <span class="m-title"><i class="fas fa-users"></i> Data Pengguna <span class="total-badge" id="totalBadge">{{ $pengguna->count() }}</span></span>
        <a href="{{ route('pengguna.create') }}" class="btn-act btn-primary"><i class="fas fa-user-plus"></i> Tambah Pengguna</a>
    </div>

    @php
        $grouped = $pengguna->groupBy(function($p) {
            return $p->id_sekolah ?? 0;
        })->sortBy(fn($items, $key) => $key == 0 ? 999999 : $key);
    @endphp

    @forelse($grouped as $skId => $penggunaGrup)
        @php
            if($skId == 0) {
                $skNama = 'Tanpa Sekolah / Global';
                $skIcon = 'fa-globe';
            } else {
                $sk = $penggunaGrup->first()->sekolah;
                $skNama = $sk->nama_sekolah ?? 'Sekolah #'.$skId;
                $skIcon = 'fa-school';
            }
        @endphp
        <div class="sg" id="sg-{{ $skId }}">
            <div class="sg-head" onclick="toggleSG('{{ $skId }}')">
                <div class="sg-left">
                    <div class="sg-logo-ph"><i class="fas {{ $skIcon }}"></i></div>
                    <div>
                        <div class="sg-name">{{ $skNama }}</div>
                        <div class="sg-meta">
                            <span class="m-badge mb-count" id="sgc-{{ $skId }}">
                                <i class="fas fa-user"></i> {{ $penggunaGrup->count() }} pengguna
                            </span>
                        </div>
                    </div>
                </div>
                <i class="fas fa-chevron-down sg-chevron open" id="sgch-{{ $skId }}"></i>
            </div>
            <div class="sg-table-wrap" id="sgt-{{ $skId }}">
                <table class="m-table pg-table">
                    <thead>
                        <tr>
                            <th style="width:40px;">No</th>
                            <th>Pengguna</th>
                            <th style="width:150px;">Jenis</th>
                            @if($skId == 0)
                            <th style="width:90px;" class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penggunaGrup->values() as $idx => $p)
                        <tr class="pg-row"
                            data-jenis="{{ $p->jenis_pengguna }}"
                            data-sk="{{ $skId }}"
                            data-search="{{ strtolower($p->nama_pengguna.' '.$p->email) }}">
                            <td class="text-center"><span class="row-num">{{ $idx+1 }}</span></td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-ava">{{ strtoupper(substr($p->nama_pengguna,0,1)) }}</div>
                                    <div>
                                        <div class="user-name">{{ $p->nama_pengguna }}</div>
                                        <div class="user-email">{{ $p->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $bm=['superadmin'=>'mb-superadmin','admin_smp'=>'mb-admin','guru_smp'=>'mb-guru','admin_sekolah_luar'=>'mb-luar'];
                                    $bl=['superadmin'=>'Super Admin','admin_smp'=>'Admin SMP','guru_smp'=>'Guru SMP','admin_sekolah_luar'=>'Admin Sekolah Luar'];
                                @endphp
                                <span class="m-badge {{ $bm[$p->jenis_pengguna] ?? 'mb-default' }}">
                                    {{ $bl[$p->jenis_pengguna] ?? $p->jenis_pengguna }}
                                </span>
                            </td>
                            @if($skId == 0)
                            <td>
                                <div class="m-actions">
                                    <a href="{{ route('pengguna.edit', $p->id_pengguna) }}" class="m-btn mb-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                    <button class="m-btn mb-delete" onclick="confirmDelete({{ $p->id_pengguna }},'{{ addslashes($p->nama_pengguna) }}')" title="Hapus"><i class="fas fa-trash"></i></button>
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
        <div class="m-empty"><i class="fas fa-users"></i><h3>Belum ada pengguna</h3><p>Tambah pengguna pertama ke sistem</p></div>
    @endforelse

    <div class="m-foot">
        <span style="font-size:.78rem;color:var(--muted);" id="totalInfo"></span>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('searchInput');
    const clear  = document.getElementById('clearSearch');
    const fJenis = document.getElementById('filterJenis');
    const badge  = document.getElementById('totalBadge');
    const info   = document.getElementById('totalInfo');

    search.addEventListener('input', () => { clear.style.display = search.value ? 'block' : 'none'; applyFilter(); });
    clear.addEventListener('click', () => { search.value=''; clear.style.display='none'; applyFilter(); });
    fJenis.addEventListener('change', applyFilter);

    function applyFilter() {
        const q  = search.value.toLowerCase().trim();
        const jn = fJenis.value;
        let total = 0;

        document.querySelectorAll('.sg').forEach(group => {
            const skId = group.id.replace('sg-','');
            let vis = 0;
            group.querySelectorAll('.pg-row').forEach(r => {
                const match = (!q || r.dataset.search.includes(q)) && (!jn || r.dataset.jenis === jn);
                r.classList.toggle('hidden-row', !match);
                if(match) vis++;
            });
            group.style.display = vis > 0 ? '' : 'none';
            const cnt = document.getElementById(`sgc-${skId}`);
            if(cnt) cnt.innerHTML = `<i class="fas fa-user"></i> ${vis} pengguna`;
            if(q || jn) {
                const wrap = document.getElementById(`sgt-${skId}`);
                const chevron = document.getElementById(`sgch-${skId}`);
                if(wrap && vis > 0) { wrap.classList.remove('collapsed'); if(chevron) chevron.classList.add('open'); }
            }
            total += vis;
        });
        if(badge) badge.textContent = total;
        if(info) info.textContent = `Total ${total} pengguna`;
    }

    applyFilter();
    const al = document.getElementById('alertOk');
    if(al) setTimeout(() => al.remove(), 4000);
});

function toggleSG(id) {
    const wrap    = document.getElementById(`sgt-${id}`);
    const chevron = document.getElementById(`sgch-${id}`);
    if(!wrap) return;
    const col = wrap.classList.contains('collapsed');
    wrap.classList.toggle('collapsed', !col);
    chevron.classList.toggle('open', !col);
}

function confirmDelete(id, name) {
    if(!confirm(`Hapus pengguna "${name}"?`)) return;
    const f = document.createElement('form');
    f.method = 'POST';
    f.action = `/pengguna/${id}`;
    f.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">`;
    document.body.appendChild(f);
    f.submit();
}
</script>
@endpush
@endsection