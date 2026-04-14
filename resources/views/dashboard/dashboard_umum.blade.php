@extends('layouts.app')

@section('title', 'Dashboard User')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<style>
    .dashboard-wrapper {
        padding: 2rem;
        background: #f8fafc;
        min-height: 100vh;
    }

    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .dashboard-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    }

    .card-title {
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .card-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0.5rem 0;
    }

    .info-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    .info-item {
        background: #f8fafc;
        padding: 1.5rem;
        border-radius: 10px;
    }

    .info-label {
        color: #667eea;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .info-value {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1e293b;
    }

    .text-green-600 {
        color: #10b981;
    }

    .text-yellow-600 {
        color: #f59e0b;
    }
</style>

<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Dashboard User</h1>
        <p>Selamat datang kembali, {{ auth()->user()->nama_pengguna }} • {{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Statistik Cards --}}
    <div class="card-grid">
        <div class="card">
            <div class="card-title">Total Alumni</div>
            <div class="card-value">0</div>
            <div style="color: #64748b; font-size: 0.875rem;">Terdaftar di sistem</div>
        </div>
        
        <div class="card">
            <div class="card-title">Total Sekolah</div>
            <div class="card-value">0</div>
            <div style="color: #64748b; font-size: 0.875rem;">Sekolah mitra</div>
        </div>
        
        <div class="card">
            <div class="card-title">Total Pengguna</div>
            <div class="card-value">0</div>
            <div style="color: #64748b; font-size: 0.875rem;">Aktif</div>
        </div>
    </div>

    {{-- Informasi Akun --}}
    <div class="info-card">
        <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: #1e293b;">Informasi Akun</h2>
        
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Nama Pengguna</div>
                <div class="info-value">{{ auth()->user()->nama_pengguna }}</div>
            </div>
            
            <div class="info-item">
                <div class="info-label">Email</div>
                <div class="info-value">{{ auth()->user()->email }}</div>
            </div>
            
            <div class="info-item">
                <div class="info-label">Jenis Pengguna</div>
                <div class="info-value">
                    @switch(auth()->user()->jenis_pengguna)
                        @case('superadmin')
                            Super Admin
                            @break
                        @case('admin_smp')
                            Admin SMP
                            @break
                        @case('guru_smp')
                            Guru SMP
                            @break
                        @case('admin_sekolah_luar')
                            Admin Sekolah Luar
                            @break
                        @default
                            {{ auth()->user()->jenis_pengguna }}
                    @endswitch
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-label">Status Verifikasi</div>
                <div class="info-value">
                    @if(auth()->user()->email_verified_at)
                        <span class="text-green-600">✓ Terverifikasi</span>
                    @else
                        <span class="text-yellow-600">⏳ Belum Verifikasi</span>
                    @endif
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-label">ID Sekolah</div>
                <div class="info-value">{{ auth()->user()->id_sekolah ?? '-' }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Sekolah</div>
                <div class="info-value">
                    @if(auth()->user()->sekolah)
                        {{ auth()->user()->sekolah->nama_sekolah }}
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection