@extends('layouts.app')
@section('title', 'Detail Permohonan - ' . $permohonan->nama_sekolah)
@section('page-title', 'Detail Permohonan')
@section('breadcrumb', 'Detail Permohonan')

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
.show-school-logo{width:80px;height:80px;border-radius:14px;overflow:hidden;flex-shrink:0;border:2px solid var(--c2);}
.show-school-logo-ph{width:100%;height:100%;background:linear-gradient(135deg,var(--c3),var(--c5));display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.75rem;}
.show-name{font-family:'Cormorant Garamond',serif;font-size:1.7rem;font-weight:600;color:var(--c5);margin-bottom:8px;line-height:1.2;}
.show-badges{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:8px;}
.m-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:600;white-space:nowrap;}
.mb-smp{background:rgba(176,128,96,.12);color:var(--c4);}
.mb-pending{background:#FEF3C7;color:#92400E;}
.mb-disetujui{background:#D1FAE5;color:#065F46;}
.mb-ditolak{background:#FEE2E2;color:#991B1B;}
.mb-kode{background:var(--c1);color:var(--c5);font-family:ui-monospace,monospace;}
.show-contacts{display:flex;flex-direction:column;gap:4px;}
.show-contact{display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--muted);}
.show-contact i{color:var(--c2);font-size:.75rem;width:14px;}

.show-head-actions{display:flex;gap:8px;flex-wrap:wrap;}
.btn-act{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:50px;font-size:.82rem;font-weight:500;text-decoration:none;border:none;cursor:pointer;transition:all .2s;font-family:'Outfit',sans-serif;white-space:nowrap;}
.btn-approve{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;}
.btn-approve:hover{background:#A7F3D0;transform:translateY(-1px);}
.btn-reject{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;}
.btn-reject:hover{background:#FECACA;transform:translateY(-1px);}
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

/* Status big */
.status-big{display:flex;align-items:center;justify-content:center;gap:10px;padding:20px;border-radius:12px;font-size:1.1rem;font-weight:600;margin-bottom:16px;}
.status-big i{font-size:1.3rem;}
.sb-pending{background:#FEF3C7;color:#92400E;}
.sb-disetujui{background:#D1FAE5;color:#065F46;}
.sb-ditolak{background:#FEE2E2;color:#991B1B;}
.sb-default{background:var(--c1);color:var(--c4);}

/* Stat items */
.stat-item{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(212,184,150,.15);}
.stat-item:last-child{border-bottom:none;}
.stat-ico{width:36px;height:36px;border-radius:9px;background:var(--c1);display:flex;align-items:center;justify-content:center;color:var(--c3);font-size:.82rem;flex-shrink:0;}
.stat-lbl{font-size:.72rem;color:var(--muted);display:block;margin-bottom:2px;}
.stat-val{font-size:.85rem;font-weight:600;color:var(--c5);}

/* Contact info */
.contact-block{display:flex;flex-direction:column;gap:0;}
.contact-row{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(212,184,150,.15);}
.contact-row:last-child{border-bottom:none;}
.contact-row i{color:var(--c3);width:16px;font-size:.85rem;flex-shrink:0;}
.contact-row-lbl{font-size:.72rem;color:var(--muted);display:block;margin-bottom:1px;}
.contact-row-val{font-size:.85rem;font-weight:500;color:var(--c5);}

/* Info note */
.info-note{padding:14px 16px;border-radius:12px;font-size:.82rem;line-height:1.6;}
.note-pending{background:#FFFBF0;border:1px solid var(--c2);color:var(--c4);}
.note-disetujui{background:#EDFAF1;border:1px solid #A8E6BF;color:#1A6B38;}
.note-ditolak{background:#FEF0EE;border:1px solid #F4B8B0;color:#A1200F;}

/* Quick actions */
.quick-btn{display:flex;align-items:center;gap:10px;width:100%;padding:12px 14px;background:var(--c0);border-radius:10px;text-decoration:none;color:var(--text);margin-bottom:8px;cursor:pointer;transition:all .2s;font-size:.82rem;font-family:'Outfit',sans-serif;border:1px solid rgba(212,184,150,.2);}
.quick-btn:last-child{margin-bottom:0;}
.quick-btn:hover{background:var(--c1);transform:translateX(4px);}
.quick-btn i{color:var(--c3);width:16px;}
.quick-btn.danger i{color:#DC2626;}
.quick-btn.danger{color:#DC2626;}
.quick-btn.danger:hover{background:#FEF0EE;}

/* Approve/reject action buttons */
.action-row{display:flex;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid rgba(212,184,150,.2);}
.btn-full-approve{flex:1;padding:11px;border-radius:50px;background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;font-size:.82rem;font-weight:600;cursor:pointer;font-family:'Outfit',sans-serif;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:6px;}
.btn-full-approve:hover{background:#A7F3D0;}
.btn-full-reject{flex:1;padding:11px;border-radius:50px;background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;font-size:.82rem;font-weight:600;cursor:pointer;font-family:'Outfit',sans-serif;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:6px;}
.btn-full-reject:hover{background:#FECACA;}

/* Toast */
.toast{position:fixed;top:20px;right:20px;z-index:9999;padding:12px 20px;border-radius:10px;color:#fff;font-size:.875rem;font-weight:500;box-shadow:0 4px 20px rgba(0,0,0,.2);}
.toast.success{background:var(--c4);}
.toast.error{background:#DC2626;}

@media(max-width:1000px){.show-grid{grid-template-columns:1fr;}}
@media(max-width:768px){.show-head{flex-direction:column;align-items:flex-start;}.show-head-left{flex-direction:column;}.show-head-actions{width:100%;}.info-grid{grid-template-columns:1fr;}}
@media print{.show-head-actions,.quick-btn,.action-row{display:none!important;}.s-card{box-shadow:none;border:1px solid var(--c2);page-break-inside:avoid;}}
</style>

<div class="show-wrap">

    {{-- HEADER --}}
    <div class="show-head">
        <div class="show-head-left">
            <div class="show-school-logo">
                <div class="show-school-logo-ph"><i class="fas fa-school"></i></div>
            </div>
            <div>
                <h1 class="show-name">{{ $permohonan->nama_sekolah }}</h1>
                <div class="show-badges">
                    <span class="m-badge mb-smp">{{ $permohonan->jenjang_sekolah }}</span>
                    @if($permohonan->status_permohonan === 'pending')
                        <span class="m-badge mb-pending"><i class="fas fa-clock"></i> Pending</span>
                    @elseif($permohonan->status_permohonan === 'disetujui')
                        <span class="m-badge mb-disetujui"><i class="fas fa-check-circle"></i> Disetujui</span>
                    @else
                        <span class="m-badge mb-ditolak"><i class="fas fa-times-circle"></i> Ditolak</span>
                    @endif
                    @if($permohonan->kode_permohonan)
                        <span class="m-badge mb-kode">{{ $permohonan->kode_permohonan }}</span>
                    @endif
                </div>
                <div class="show-contacts">
                    @if($permohonan->email_kontak) <div class="show-contact"><i class="fas fa-envelope"></i> {{ $permohonan->email_kontak }}</div> @endif
                    @if($permohonan->no_kontak)    <div class="show-contact"><i class="fas fa-phone"></i> {{ $permohonan->no_kontak }}</div> @endif
                </div>
            </div>
        </div>
        <div class="show-head-actions">
            @if($permohonan->status_permohonan === 'pending')
                <button onclick="approvePermohonan({{ $permohonan->id }})" class="btn-act btn-approve"><i class="fas fa-check"></i> Setujui</button>
                <button onclick="rejectPermohonan({{ $permohonan->id }})"  class="btn-act btn-reject"><i class="fas fa-times"></i> Tolak</button>
            @endif
            <a href="{{ route('permohonan-sekolah.index') }}" class="btn-act btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>

    {{-- GRID --}}
    <div class="show-grid">

        {{-- KIRI --}}
        <div>
            {{-- Lokasi --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-map-marker-alt"></i><h3>Lokasi Sekolah</h3></div>
                <div class="s-card-body">
                    <div class="info-grid">
                        <div class="info-item"><span class="info-lbl">Provinsi</span><span class="info-val">{{ $permohonan->provinsi->nama_provinsi ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">Kabupaten / Kota</span><span class="info-val">{{ $permohonan->kabupaten->nama_kabupaten ?? '-' }}</span></div>
                        @if($permohonan->kecamatan)
                        <div class="info-item"><span class="info-lbl">Kecamatan</span><span class="info-val">{{ $permohonan->kecamatan->nama_kecamatan }}</span></div>
                        @endif
                        @if($permohonan->desa)
                        <div class="info-item"><span class="info-lbl">Desa / Kelurahan</span><span class="info-val">{{ $permohonan->desa->nama_desa }}</span></div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Info Permohonan --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-file-signature"></i><h3>Informasi Permohonan</h3></div>
                <div class="s-card-body">
                    <div class="info-grid">
                        <div class="info-item"><span class="info-lbl">Kode Permohonan</span><span class="info-val" style="font-family:ui-monospace,monospace;color:var(--c3);">{{ $permohonan->kode_permohonan ?? '-' }}</span></div>
                        <div class="info-item"><span class="info-lbl">Jenjang</span><span class="info-val">{{ $permohonan->jenjang_sekolah }}</span></div>
                        <div class="info-item"><span class="info-lbl">Tanggal Pengajuan</span><span class="info-val">{{ \Carbon\Carbon::parse($permohonan->created_at)->format('d F Y') }}</span></div>
                        <div class="info-item"><span class="info-lbl">Waktu</span><span class="info-val">{{ \Carbon\Carbon::parse($permohonan->created_at)->format('H:i') }} WIB</span></div>
                        <div class="info-item"><span class="info-lbl">Status</span>
                            <span class="info-val">
                                @if($permohonan->status_permohonan==='pending') ⏳ Pending
                                @elseif($permohonan->status_permohonan==='disetujui') ✅ Disetujui
                                @else ❌ Ditolak
                                @endif
                            </span>
                        </div>
                        <div class="info-item"><span class="info-lbl">Terakhir Update</span><span class="info-val">{{ $permohonan->updated_at->diffForHumans() }}</span></div>
                    </div>
                </div>
            </div>

            {{-- Catatan admin --}}
            @if($permohonan->catatan_admin)
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-comment-alt"></i><h3>Catatan Admin</h3></div>
                <div class="s-card-body">
                    <div style="background:var(--c0);border-radius:10px;padding:14px;border:1px solid rgba(212,184,150,.2);">
                        <p style="font-size:.875rem;color:var(--text);line-height:1.65;margin:0;">{{ $permohonan->catatan_admin }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- KANAN --}}
        <div>
            {{-- Status --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-chart-line"></i><h3>Status Permohonan</h3></div>
                <div class="s-card-body">
                    @php
                        $sbClass = ['pending'=>'sb-pending','disetujui'=>'sb-disetujui','ditolak'=>'sb-ditolak'];
                        $sbIcon  = ['pending'=>'fa-clock','disetujui'=>'fa-check-circle','ditolak'=>'fa-times-circle'];
                    @endphp
                    <div class="status-big {{ $sbClass[$permohonan->status_permohonan] ?? 'sb-default' }}">
                        <i class="fas {{ $sbIcon[$permohonan->status_permohonan] ?? 'fa-info-circle' }}"></i>
                        {{ ucfirst($permohonan->status_permohonan) }}
                    </div>

                    <div class="stat-item"><div class="stat-ico"><i class="fas fa-calendar-plus"></i></div><div><span class="stat-lbl">Diajukan</span><span class="stat-val">{{ $permohonan->created_at->format('d M Y') }}</span></div></div>
                    <div class="stat-item"><div class="stat-ico"><i class="fas fa-clock"></i></div><div><span class="stat-lbl">Terakhir Update</span><span class="stat-val">{{ $permohonan->updated_at->diffForHumans() }}</span></div></div>

                    @if($permohonan->status_permohonan === 'pending')
                    <div class="action-row">
                        <button onclick="approvePermohonan({{ $permohonan->id }})" class="btn-full-approve"><i class="fas fa-check"></i> Setujui</button>
                        <button onclick="rejectPermohonan({{ $permohonan->id }})"  class="btn-full-reject"><i class="fas fa-times"></i> Tolak</button>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Kontak --}}
            <div class="s-card">
                <div class="s-card-head"><i class="fas fa-address-card"></i><h3>Kontak Pemohon</h3></div>
                <div class="s-card-body">
                    <div class="contact-block">
                        <div class="contact-row"><i class="fas fa-envelope"></i><div><span class="contact-row-lbl">Email</span><span class="contact-row-val">{{ $permohonan->email_kontak }}</span></div></div>
                        <div class="contact-row"><i class="fas fa-phone"></i><div><span class="contact-row-lbl">No. Kontak</span><span class="contact-row-val">{{ $permohonan->no_kontak }}</span></div></div>
                    </div>
                </div>
            </div>

           

        </div>
    </div>
</div>

@push('scripts')
<script>
function approvePermohonan(id){
    if(!confirm('Setujui permohonan ini?'))return;
    fetch(`/permohonan-sekolah/${id}/approve`,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'}})
    .then(r=>r.json()).then(d=>{showToast(d.success?'success':'error',d.message);if(d.success)setTimeout(()=>location.reload(),1500);})
    .catch(()=>showToast('error','Terjadi kesalahan'));
}
function rejectPermohonan(id){
    if(!confirm('Tolak permohonan ini?'))return;
    fetch(`/permohonan-sekolah/${id}/reject`,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'}})
    .then(r=>r.json()).then(d=>{showToast(d.success?'success':'error',d.message);if(d.success)setTimeout(()=>location.reload(),1500);})
    .catch(()=>showToast('error','Terjadi kesalahan'));
}
function sharePermohonan(){
    if(navigator.share){navigator.share({title:'{{ $permohonan->nama_sekolah }}',url:window.location.href}).catch(()=>{});}
    else{navigator.clipboard.writeText(window.location.href).then(()=>alert('Link disalin!'));}
}
function showToast(type,msg){
    const t=document.createElement('div');
    t.className=`toast ${type}`;t.textContent=msg;
    document.body.appendChild(t);
    setTimeout(()=>{t.style.opacity='0';t.style.transition='opacity .4s';setTimeout(()=>t.remove(),400);},3000);
}
</script>
@endpush
@endsection 