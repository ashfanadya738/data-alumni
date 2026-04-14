@extends('layouts.app')

@section('title', 'Data Orang Tua')
@section('page-title', 'Data Orang Tua')
@section('breadcrumb', 'Orang Tua')

@section('content')

<!-- Alert -->
@if(session('success'))
<div class="alert-success">
    <i class="fas fa-check-circle"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

<!-- Search and Filter Bar -->
<div class="search-filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" 
               id="searchInput" 
               placeholder="Cari nama ayah, ibu, atau wali..."
               class="search-input">
        <button class="search-clear" id="clearSearch" style="display: none;">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="filter-controls">
        <select id="limitData" class="filter-select">
            <option value="10">10 data</option>
            <option value="25" selected>25 data</option>
            <option value="50">50 data</option>
            <option value="100">100 data</option>
        </select>
        
        <div>
            <button class="quick-action-btn btn-secondary" onclick="window.print()">
                <i class="fas fa-print"></i>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>
</div>

<!-- Orang Tua Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Orang Tua</h3>
        <div>
            <a href="{{ route('orang_tua.create') }}" class="quick-action-btn btn-primary">
                <i class="fas fa-plus-circle"></i>
                <span>Tambah Data Orang Tua</span>
            </a>
        </div>
    </div>
    
    <div class="table-container">
        <table class="data-table" id="ortuTable">
            <thead>
                <tr>
                    <th class="w-16">No</th>
                    <th>Data Ayah</th>
                    <th>Data Ibu</th>
                    <th>Data Wali</th>
                    <th>Alamat</th>
                    <th class="w-32">Aksi</th>
                </tr>
            </thead>
            <tbody id="ortuTableBody">
                @forelse($orangTua as $index => $o)
                <tr data-search="{{ strtolower(
                        ($o->nama_ayah ?? '') . ' ' .
                        ($o->nama_ibu ?? '') . ' ' .
                        ($o->nama_wali ?? '') . ' ' .
                        ($o->alamat ?? '')
                    ) }}">
                    <td class="text-center">
                        <span class="row-number">{{ $index + 1 }}</span>
                    </td>
                    <td>
                        <div class="parent-info">
                            <div class="parent-name">
                                {{-- ICON INI MUNGKIN YANG DIMAKSUD "ICON PORANG"? --}}
                                {{-- HAPUS ICON INI JIKA TIDAK INGIN ADA ICON --}}
                                {{-- <i class="fas fa-male text-blue-600"></i> --}}
                                <span>{{ $o->nama_ayah ?? '-' }}</span>
                            </div>
                            @if($o->no_hp_ayah)
                            <div class="parent-contact">
                                <i class="fas fa-phone"></i>
                                <span>{{ $o->no_hp_ayah }}</span>
                            </div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="parent-info">
                            <div class="parent-name">
                                {{-- HAPUS ICON INI JIKA TIDAK INGIN ADA ICON --}}
                                {{-- <i class="fas fa-female text-pink-600"></i> --}}
                                <span>{{ $o->nama_ibu ?? '-' }}</span>
                            </div>
                            @if($o->no_hp_ibu)
                            <div class="parent-contact">
                                <i class="fas fa-phone"></i>
                                <span>{{ $o->no_hp_ibu }}</span>
                            </div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="parent-info">
                            <div class="parent-name">
                                {{-- HAPUS ICON INI JIKA TIDAK INGIN ADA ICON --}}
                                {{-- <i class="fas fa-user-tie text-yellow-600"></i> --}}
                                <span>{{ $o->nama_wali ?? '-' }}</span>
                            </div>
                            @if($o->no_hp_wali)
                            <div class="parent-contact">
                                <i class="fas fa-phone"></i>
                                <span>{{ $o->no_hp_wali }}</span>
                            </div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="address-info">
                            {{ $o->alamat ?? '-' }}
                        </div>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('orang_tua.show', $o->id_orangtua) }}"
                               class="action-btn view-btn"
                               title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('orang_tua.edit', $o->id_orangtua) }}"
                               class="action-btn edit-btn"
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="action-btn delete-btn"
                                    title="Hapus"
                                    onclick="confirmDelete({{ $o->id_orangtua }}, '{{ addslashes($o->nama_ayah ?? $o->nama_ibu ?? $o->nama_wali ?? 'Data') }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr id="emptyRow">
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-user-friends empty-icon"></i>
                            <h3>Belum ada data orang tua</h3>
                            <p>Mulai dengan menambahkan data orang tua pertama Anda</p>
                            <a href="{{ route('orang_tua.create') }}" class="btn btn-primary mt-4">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Data
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="card-footer">
        <div class="pagination-wrapper">
            <div class="pagination-info">
                <span id="paginationInfo"></span>
            </div>
            <nav class="pagination" id="paginationNav">
                <!-- Pagination buttons akan di-generate oleh JavaScript -->
            </nav>
        </div>
    </div>
</div>

<style>
    /* ========== ALERT ========== */
    .alert-success {
        background: #d1fae5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.9375rem;
    }
    
    .alert-success i {
        font-size: 1.25rem;
    }

    /* ========== SEARCH & FILTER BAR ========== */
    .search-filter-bar {
        background: white;
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    @media (min-width: 768px) {
        .search-filter-bar {
            flex-direction: row;
            align-items: center;
        }
    }
    
    .search-box {
        flex: 1;
        position: relative;
    }
    
    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }
    
    .search-input {
        width: 100%;
        padding: 0.75rem 2.5rem 0.75rem 3rem;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9375rem;
        transition: all 0.2s;
        background: white;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }
    
    .search-clear {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 0.25rem;
        border-radius: 4px;
    }
    
    .search-clear:hover {
        color: #64748b;
        background: #f1f5f9;
    }
    
    .filter-controls {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .filter-select {
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.875rem;
        background: white;
        min-width: 140px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .filter-select:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* ========== QUICK ACTION BUTTONS ========== */
    .quick-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 10px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        font-size: 0.9375rem;
        white-space: nowrap;
    }
    
    .quick-action-btn i {
        font-size: 1.125rem;
    }
    
    .quick-action-btn.btn-primary {
        background: #4f46e5;
        color: white;
    }
    
    .quick-action-btn.btn-primary:hover {
        background: #4338ca;
        transform: translateY(-2px);
    }
    
    .quick-action-btn.btn-secondary {
        background: #f1f5f9;
        color: #475569;
    }
    
    .quick-action-btn.btn-secondary:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
    }

    /* ========== CARD ========== */
    .card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    
    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .card-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
    }
    
    .card-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid #f1f5f9;
        background: #f9fafb;
    }

    /* ========== TABLE ========== */
    .table-container {
        overflow-x: auto;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table thead {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .data-table th {
        padding: 1rem;
        font-weight: 600;
        color: #475569;
        text-align: left;
        font-size: 0.8125rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
    }
    
    .data-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
    }
    
    .data-table tbody tr:hover {
        background: #f8fafc;
    }
    
    .data-table td {
        padding: 1rem;
        color: #475569;
        font-size: 0.875rem;
        vertical-align: middle;
    }
    
    .text-center {
        text-align: center;
    }

    /* ========== PARENT INFO ========== */
    .parent-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        min-width: 150px;
    }
    
    .parent-name {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        color: #1f2937;
    }
    
    .parent-contact {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        color: #6b7280;
    }
    
    .parent-contact i {
        color: #4f46e5;
        font-size: 0.75rem;
    }
    
    /* ========== ADDRESS INFO ========== */
    .address-info {
        max-width: 250px;
        color: #475569;
        line-height: 1.5;
    }

    /* ========== ACTION BUTTONS ========== */
   /* ========== ACTION BUTTONS - VERSION SUPER RAPAT ========== */
.action-buttons {
    display: flex;
    gap: 0.125rem;  /* Gap sangat kecil (2px) */
    justify-content: center;
    align-items: center;
    flex-wrap: nowrap;
}

.action-btn {
    width: 24px;  /* Lebih kecil */
    height: 24px;  /* Lebih kecil */
    border-radius: 4px;  /* Lebih kecil */
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.7rem;  /* Lebih kecil */
    text-decoration: none;
    flex-shrink: 0;
    margin: 0;  /* Pastikan tidak ada margin */
    padding: 0;  /* Pastikan tidak ada padding */
}
    
    .view-btn {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .view-btn:hover {
        background: #bfdbfe;
        transform: scale(1.1);
    }
    
    .edit-btn {
        background: #fef3c7;
        color: #92400e;
    }
    
    .edit-btn:hover {
        background: #fde68a;
        transform: scale(1.1);
    }
    
    .delete-btn {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .delete-btn:hover {
        background: #fecaca;
        transform: scale(1.1);
    }

    /* ========== ROW NUMBER ========== */
    .row-number {
        display: inline-block;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 24px;
        text-align: center;
    }

    /* ========== EMPTY STATE ========== */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
    }
    
    .empty-icon {
        font-size: 3rem;
        color: #d1d5db;
        margin-bottom: 1rem;
    }
    
    .empty-state h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    
    .empty-state p {
        color: #6b7280;
        margin-bottom: 1rem;
    }
    
    .btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-primary {
        background: #4f46e5;
        color: white;
    }
    
    .btn-primary:hover {
        background: #4338ca;
    }
    
    .mt-4 {
        margin-top: 1rem;
    }
    
    .mr-2 {
        margin-right: 0.5rem;
    }

    /* ========== PAGINATION ========== */
    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .pagination-info {
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    .pagination {
        display: flex;
        gap: 0.5rem;
    }
    
    .pagination-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: white;
        color: #475569;
        cursor: pointer;
        font-size: 0.875rem;
        transition: all 0.2s;
    }
    
    .pagination-btn:hover:not(.disabled):not(.active) {
        border-color: #4f46e5;
        color: #4f46e5;
    }
    
    .pagination-btn.active {
        background: #4f46e5;
        border-color: #4f46e5;
        color: white;
    }
    
    .pagination-btn.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .filter-controls {
            width: 100%;
        }
        
        .filter-select {
            flex: 1;
            min-width: auto;
        }
        
        .data-table th,
        .data-table td {
            padding: 0.75rem 0.5rem;
            font-size: 0.8125rem;
        }
        
        .parent-info {
            min-width: 120px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - Orang Tua page');
    
    const searchInput = document.getElementById('searchInput');
    const clearSearch = document.getElementById('clearSearch');
    const limitData = document.getElementById('limitData');
    const ortuTableBody = document.getElementById('ortuTableBody');
    const paginationNav = document.getElementById('paginationNav');
    const paginationInfo = document.getElementById('paginationInfo');
    
    let currentPage = 1;
    let filteredRows = [];
    
    // Search functionality
    searchInput.addEventListener('input', function() {
        clearSearch.style.display = this.value ? 'block' : 'none';
        currentPage = 1;
        filterAndPaginate();
    });
    
    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        clearSearch.style.display = 'none';
        currentPage = 1;
        filterAndPaginate();
        searchInput.focus();
    });
    
    // Filter functionality
    limitData.addEventListener('change', function() {
        currentPage = 1;
        filterAndPaginate();
    });
    
    function filterAndPaginate() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const limit = parseInt(limitData.value);
        
        // Ambil semua row KECUALI empty row
        const allRows = Array.from(document.querySelectorAll('#ortuTableBody tr:not(#emptyRow)'));
        
        // Filter rows
        filteredRows = allRows.filter(row => {
            const searchData = row.getAttribute('data-search') || '';
            
            if (searchTerm) {
                const searchDataLower = searchData.toLowerCase();
                return searchDataLower.includes(searchTerm);
            }
            return true;
        });
        
        // Hide all rows first
        allRows.forEach(row => row.style.display = 'none');
        
        // Show empty state if no results
        const emptyRow = document.getElementById('emptyRow');
        if (filteredRows.length === 0) {
            if (emptyRow) {
                emptyRow.style.display = '';
                emptyRow.querySelector('.empty-state h3').textContent = 'Tidak ada data ditemukan';
                emptyRow.querySelector('.empty-state p').textContent = 'Coba ubah pencarian Anda';
            }
            paginationNav.innerHTML = '';
            paginationInfo.textContent = 'Tidak ada data';
            return;
        }
        
        if (emptyRow) {
            emptyRow.style.display = 'none';
        }
        
        // Calculate pagination
        const totalPages = Math.ceil(filteredRows.length / limit);
        if (currentPage > totalPages) currentPage = totalPages;
        
        const startIndex = (currentPage - 1) * limit;
        const endIndex = Math.min(startIndex + limit, filteredRows.length);
        
        // Show paginated rows
        filteredRows.forEach((row, index) => {
            if (index >= startIndex && index < endIndex) {
                row.style.display = '';
                // Update row number
                const rowNumber = row.querySelector('.row-number');
                if (rowNumber) {
                    rowNumber.textContent = (index + 1).toString();
                }
            }
        });
        
        // Update pagination info
        paginationInfo.textContent = `Menampilkan ${startIndex + 1}-${endIndex} dari ${filteredRows.length} data`;
        
        // Render pagination buttons
        renderPagination(totalPages);
    }
    
    function renderPagination(totalPages) {
        paginationNav.innerHTML = '';
        
        if (totalPages <= 1) return;
        
        // Previous button
        const prevBtn = document.createElement('button');
        prevBtn.className = 'pagination-btn';
        prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
        if (currentPage === 1) prevBtn.classList.add('disabled');
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                filterAndPaginate();
            }
        });
        paginationNav.appendChild(prevBtn);
        
        // Page buttons
        const maxButtons = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxButtons / 2));
        let endPage = Math.min(totalPages, startPage + maxButtons - 1);
        
        if (endPage - startPage < maxButtons - 1) {
            startPage = Math.max(1, endPage - maxButtons + 1);
        }
        
        for (let i = startPage; i <= endPage; i++) {
            const btn = document.createElement('button');
            btn.className = 'pagination-btn';
            btn.textContent = i;
            if (i === currentPage) btn.classList.add('active');
            btn.addEventListener('click', () => {
                currentPage = i;
                filterAndPaginate();
            });
            paginationNav.appendChild(btn);
        }
        
        // Next button
        const nextBtn = document.createElement('button');
        nextBtn.className = 'pagination-btn';
        nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
        if (currentPage === totalPages) nextBtn.classList.add('disabled');
        nextBtn.addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                filterAndPaginate();
            }
        });
        paginationNav.appendChild(nextBtn);
    }
    
    // Initialize
    filterAndPaginate();
    
    // Auto-hide alert after 5 seconds
    const alertEl = document.querySelector('.alert-success');
    if (alertEl) {
        setTimeout(() => {
            alertEl.style.transition = 'opacity 0.5s';
            alertEl.style.opacity = '0';
            setTimeout(() => alertEl.remove(), 500);
        }, 5000);
    }
});

function confirmDelete(id, name) {
    if (confirm(`Apakah Anda yakin ingin menghapus data "${name}"?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/orang_tua/${id}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

@endsection