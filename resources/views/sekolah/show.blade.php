@extends('layouts.app')

@section('title', 'Detail Alumni - ' . $alumni->nama_lengkap)
@section('page-title', 'Detail Alumni')
@section('breadcrumb', 'Detail Alumni')

@section('content')

<div class="detail-container">
    <!-- Header -->
    <div class="detail-header">
        <div class="header-left">
            <div class="alumni-avatar">
                @if($alumni->foto)
                    <img src="{{ asset('storage/'.$alumni->foto) }}" alt="{{ $alumni->nama_lengkap }}">
                @else
                    <div class="avatar-placeholder">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                @endif
            </div>
            
            <div class="alumni-info">
                <h1 class="alumni-name">{{ $alumni->nama_lengkap }}</h1>
                <div class="badges">
                    <span class="badge badge-angkatan">Angkatan {{ $alumni->angkatan ?? '-' }}</span>
                    <span class="badge badge-tahun-lulus">Lulus {{ $alumni->tahun_lulus ?? '-' }}</span>
                    
                    @if($alumni->jenis_kelamin == 'L')
                        <span class="badge badge-laki">Laki-laki</span>
                    @elseif($alumni->jenis_kelamin == 'P')
                        <span class="badge badge-perempuan">Perempuan</span>
                    @endif
                    
                    @if($alumni->jenjang_selanjutnya)
                        @switch($alumni->jenjang_selanjutnya)
                            @case('SMA')
                            @case('SMK')
                            @case('MA')
                                <span class="badge badge-sekolah-lanjut">Sekolah Lanjutan</span>
                                @break
                            @case('KULIAH')
                                <span class="badge badge-kuliah">Mahasiswa</span>
                                @break
                            @case('KERJA')
                                <span class="badge badge-kerja">Bekerja</span>
                                @break
                            @case('WIRAUSAHA')
                                <span class="badge badge-wirausaha">Wirausaha</span>
                                @break
                        @endswitch
                    @endif
                </div>
                
                @if($alumni->nisn)
                <div class="identity-number">
                    <i class="fas fa-id-card"></i>
                    <span>NISN: {{ $alumni->nisn }}</span>
                </div>
                @endif
                
                @if($alumni->email)
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>{{ $alumni->email }}</span>
                </div>
                @endif
                
                @if($alumni->no_telp)
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>{{ $alumni->no_telp }}</span>
                </div>
                @endif
            </div>
        </div>
        
        <div class="header-actions">
            <a href="{{ route('alumni.index') }}" class="btn-action btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            <a href="{{ route('alumni.edit', $alumni->id_alumni) }}" class="btn-action btn-edit">
                <i class="fas fa-edit"></i>
                Edit
            </a>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Left Column -->
        <div class="main-column">
            <!-- Data Pribadi -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user"></i>
                    <h3>Data Pribadi</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="label">NISN</span>
                            <span class="value">{{ $alumni->nisn ?? '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Nama Lengkap</span>
                            <span class="value">{{ $alumni->nama_lengkap ?? '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Jenis Kelamin</span>
                            <span class="value">
                                @if($alumni->jenis_kelamin == 'L')
                                    Laki-laki
                                @elseif($alumni->jenis_kelamin == 'P')
                                    Perempuan
                                @else
                                    {{ $alumni->jenis_kelamin ?? '-' }}
                                @endif
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Agama</span>
                            <span class="value">{{ $alumni->agama ?? '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Tempat Lahir</span>
                            <span class="value">{{ $alumni->tempat_lahir ?? '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Tanggal Lahir</span>
                            <span class="value">{{ $alumni->tanggal_lahir ? \Carbon\Carbon::parse($alumni->tanggal_lahir)->format('d M Y') : '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Angkatan</span>
                            <span class="value">{{ $alumni->angkatan ?? '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Tahun Lulus</span>
                            <span class="value">{{ $alumni->tahun_lulus ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alamat -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Alamat Domisili</h3>
                </div>
                <div class="card-body">
                    <div class="info-box">
                        <p>{{ $alumni->alamat_domisili ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Jenjang Selanjutnya -->
            @if($alumni->jenjang_selanjutnya)
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>Jenjang Selanjutnya</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="label">Status</span>
                            <span class="value">
                                @switch($alumni->jenjang_selanjutnya)
                                    @case('SMA')
                                    @case('SMK')
                                    @case('MA')
                                        Sekolah Lanjutan
                                        @break
                                    @case('KULIAH')
                                        Kuliah/Perguruan Tinggi
                                        @break
                                    @case('KERJA')
                                        Bekerja
                                        @break
                                    @case('WIRAUSAHA')
                                        Wirausaha
                                        @break
                                    @default
                                        {{ $alumni->jenjang_selanjutnya }}
                                @endswitch
                            </span>
                        </div>
                        
                        @if(in_array($alumni->jenjang_selanjutnya, ['SMA', 'SMK', 'MA']))
                        <div class="info-item">
                            <span class="label">Nama Sekolah</span>
                            <span class="value">{{ $alumni->nama_sekolah_lanjut ?? '-' }}</span>
                        </div>
                        @endif
                        
                        @if($alumni->jenjang_selanjutnya == 'KULIAH')
                        <div class="info-item">
                            <span class="label">Universitas</span>
                            <span class="value">{{ $alumni->nama_universitas ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="label">Jurusan</span>
                            <span class="value">{{ $alumni->jurusan ?? '-' }}</span>
                        </div>
                        @endif
                        
                        @if($alumni->jenjang_selanjutnya == 'KERJA')
                        <div class="info-item">
                            <span class="label">Perusahaan</span>
                            <span class="value">{{ $alumni->nama_perusahaan ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="label">Posisi</span>
                            <span class="value">{{ $alumni->posisi_kerja ?? '-' }}</span>
                        </div>
                        @endif
                        
                        @if($alumni->jenjang_selanjutnya == 'WIRAUSAHA')
                        <div class="info-item">
                            <span class="label">Jenis Usaha</span>
                            <span class="value">{{ $alumni->jenis_usaha ?? '-' }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Data Orang Tua -->
            @if($alumni->orangTua)
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-users"></i>
                    <h3>Data Orang Tua</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="label">Nama Ayah</span>
                            <span class="value">{{ $alumni->orangTua->nama_ayah ?? '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Nama Ibu</span>
                            <span class="value">{{ $alumni->orangTua->nama_ibu ?? '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Pekerjaan Orang Tua</span>
                            <span class="value">{{ $alumni->orangTua->pekerjaan ?? '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">No. Telepon Orang Tua</span>
                            <span class="value">{{ $alumni->orangTua->no_telp ?? '-' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="label">Alamat Orang Tua</span>
                            <span class="value">{{ $alumni->orangTua->alamat ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="side-column">
            <!-- Status -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-line"></i>
                    <h3>Status</h3>
                </div>
                <div class="card-body">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-text">
                            <span class="stat-label">Status Data</span>
                            <span class="stat-value active">Aktif</span>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-text">
                            <span class="stat-label">Update Terakhir</span>
                            <span class="stat-value">{{ $alumni->updated_at ? $alumni->updated_at->diffForHumans() : '-' }}</span>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div class="stat-text">
                            <span class="stat-label">Dibuat</span>
                            <span class="stat-value">{{ $alumni->created_at ? $alumni->created_at->format('d M Y') : '-' }}</span>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-text">
                            <span class="stat-label">Dibuat Oleh</span>
                            <span class="stat-value">{{ $alumni->createdBy->name ?? 'System' }}</span>
                        </div>
                    </div>
                    
                    @if($alumni->updated_by)
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div class="stat-text">
                            <span class="stat-label">Diupdate Oleh</span>
                            <span class="stat-value">{{ $alumni->updatedBy->name ?? 'System' }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-bolt"></i>
                    <h3>Aksi Cepat</h3>
                </div>
                <div class="card-body">
                    <a href="#" class="quick-btn" onclick="shareAlumni()">
                        <i class="fas fa-share-alt"></i>
                        <span>Bagikan Profil</span>
                    </a>
                    <a href="#" class="quick-btn">
                        <i class="fas fa-print"></i>
                        <span>Cetak Data</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .detail-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    /* Header */
    .detail-header {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    .header-left {
        display: flex;
        gap: 1.5rem;
        align-items: center;
        flex: 1;
    }
    
    .alumni-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        border: 3px solid #4f46e5;
    }
    
    .alumni-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .avatar-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
    }
    
    .alumni-info {
        flex: 1;
    }
    
    .alumni-name {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.75rem;
    }
    
    .badges {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        flex-wrap: wrap;
    }
    
    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    .badge-angkatan {
        background: #e0e7ff;
        color: #3730a3;
    }
    
    .badge-tahun-lulus {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-laki {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-perempuan {
        background: #fce7f3;
        color: #be185d;
    }
    
    .badge-sekolah-lanjut {
        background: #cffafe;
        color: #0e7490;
    }
    
    .badge-kuliah {
        background: #ede9fe;
        color: #5b21b6;
    }
    
    .badge-kerja {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-wirausaha {
        background: #fef3c7;
        color: #92400e;
    }
    
    .identity-number {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #4f46e5;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }
    
    .contact-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #475569;
        font-size: 0.9375rem;
        margin-bottom: 0.25rem;
    }
    
    .contact-item i {
        color: #4f46e5;
        width: 20px;
    }
    
    .header-actions {
        display: flex;
        gap: 0.75rem;
    }
    
    .btn-action {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        font-size: 0.9375rem;
    }
    
    .btn-back {
        background: #f1f5f9;
        color: #475569;
    }
    
    .btn-back:hover {
        background: #e2e8f0;
    }
    
    .btn-edit {
        background: #4f46e5;
        color: white;
    }
    
    .btn-edit:hover {
        background: #4338ca;
    }
    
    /* Content Grid */
    .content-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 1.5rem;
    }
    
    /* Card */
    .card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }
    
    .card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1.25rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .card-header i {
        color: #4f46e5;
        font-size: 1.125rem;
    }
    
    .card-header h3 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }
    
    .card-body {
        padding: 1.25rem;
    }
    
    /* Info Box */
    .info-box {
        padding: 1rem;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 1.25rem;
    }
    
    .info-box h4 {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.5rem;
        font-size: 0.9375rem;
    }
    
    .info-box p {
        color: #475569;
        line-height: 1.5;
    }
    
    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .info-item .label {
        font-size: 0.875rem;
        color: #64748b;
    }
    
    .info-item .value {
        font-weight: 500;
        color: #1f2937;
    }
    
    /* Stat Item */
    .stat-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .stat-item:last-child {
        border-bottom: none;
    }
    
    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4f46e5;
    }
    
    .stat-text {
        flex: 1;
    }
    
    .stat-label {
        display: block;
        font-size: 0.875rem;
        color: #64748b;
        margin-bottom: 0.25rem;
    }
    
    .stat-value {
        font-weight: 600;
        color: #1f2937;
    }
    
    .stat-value.active {
        color: #10b981;
    }
    
    /* Quick Button */
    .quick-btn {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        width: 100%;
        padding: 0.875rem;
        background: #f8fafc;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        color: #475569;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.9375rem;
    }
    
    .quick-btn:last-child {
        margin-bottom: 0;
    }
    
    .quick-btn:hover {
        background: #e2e8f0;
        transform: translateX(4px);
    }
    
    .quick-btn i {
        color: #4f46e5;
        width: 20px;
    }
    
    /* Responsive */
    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .detail-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .header-left {
            flex-direction: column;
            text-align: center;
            width: 100%;
        }
        
        .header-actions {
            width: 100%;
        }
        
        .btn-action {
            flex: 1;
            justify-content: center;
        }
        
        .alumni-name {
            font-size: 1.5rem;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
    
    /* Print Styles */
    @media print {
        .header-actions,
        .quick-btn {
            display: none !important;
        }
        
        .detail-container {
            padding: 0;
        }
        
        .card {
            box-shadow: none;
            border: 1px solid #e2e8f0;
            page-break-inside: avoid;
        }
    }
</style>

<script>
function shareAlumni() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $alumni->nama_lengkap }}',
            text: 'Data alumni {{ $alumni->nama_lengkap }}',
            url: window.location.href
        }).catch(err => console.log('Error:', err));
    } else {
        navigator.clipboard.writeText(window.location.href)
            .then(() => alert('Link berhasil disalin!'))
            .catch(() => alert('Gagal menyalin link'));
    }
}
</script>

@endsection