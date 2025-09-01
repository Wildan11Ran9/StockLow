{{-- resources/views/items/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="mb-0">
                    <i class="bi bi-box-seam me-2"></i>
                    Daftar Barang
                </h1>
                <p class="mb-0 mt-2" style="color: var(--gray-700);">Kelola Bata Barang dan Stok Barang</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('items.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Barang
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filters Section -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('items.index') }}" class="row align-items-end">
            <div class="col-md-5">
                <label for="search" class="form-label fw-semibold">
                    <i class="bi bi-search me-1"></i>
                    Cari Barang
                </label>
                <input type="text" 
                       class="form-control" 
                       id="search" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Masukkan nama barang...">
            </div>
            <div class="col-md-4">
                <label for="category" class="form-label fw-semibold">
                    <i class="bi bi-tags me-1"></i>
                    Kategori
                </label>
                <select class="form-select" id="category" name="category">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <div class="btn-group w-100">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>
                        Filter
                    </button>
                    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Items Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table me-2"></i>
                    Data Barang 
                    <span class="badge bg-secondary ms-2">{{ $items->total() }} item</span>
                </h5>
            </div>
            <div class="col-auto">
                <small class="text-muted">
                    Menampilkan {{ $items->firstItem() ?? 0 }} - {{ $items->lastItem() ?? 0 }} 
                    dari {{ $items->total() }} data
                </small>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        @if($items->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 fw-semibold">#</th>
                            <th class="border-0 fw-semibold">Nama Barang</th>
                            <th class="border-0 fw-semibold">Kategori</th>
                            <th class="border-0 fw-semibold">Satuan</th>
                            <th class="border-0 fw-semibold">Harga</th>
                            <th class="border-0 fw-semibold">Stok Awal</th>
                            <th class="border-0 fw-semibold">Stok Saat Ini</th>
                            <th class="border-0 fw-semibold">Status</th>
                            <th class="border-0 fw-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $index => $item)
                            @php
                                $currentStock = $item->getCurrentStock();
                                $stockStatus = $currentStock <= 10 ? 'danger' : ($currentStock <= 50 ? 'warning' : 'success');
                                $stockText = $currentStock <= 10 ? 'Stok Rendah' : ($currentStock <= 50 ? 'Stok Sedang' : 'Stok Aman');
                                $stockIcon = $currentStock <= 10 ? 'exclamation-triangle' : ($currentStock <= 50 ? 'exclamation-circle' : 'check-circle');
                            @endphp
                            <tr>
                                <td class="fw-bold text-muted">{{ $items->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->name }}</div>
                                    @if($item->description)
                                        <small class="text-muted">{{ Str::limit($item->description, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info text-white">
                                        <i class="bi bi-tag me-1"></i>
                                        {{ $item->category->name }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $item->unit }}</span>
                                </td>
                                <td class="fw-semibold">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-muted">{{ number_format($item->initial_stock, 0) }}</td>
                                <td>
                                    <span class="fw-bold text-{{ $stockStatus }}">
                                        {{ number_format($currentStock, 0) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $stockStatus }} text-white">
                                        <i class="bi bi-{{ $stockIcon }} me-1"></i>
                                        {{ $stockText }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('items.show', $item) }}" 
                                           class="btn btn-sm btn-outline-info" 
                                           title="Lihat Detail"
                                           data-bs-toggle="tooltip">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('items.stock-card', $item) }}" 
                                           class="btn btn-sm btn-outline-secondary" 
                                           title="Kartu Stok"
                                           data-bs-toggle="tooltip">
                                            <i class="bi bi-graph-up"></i>
                                        </a>
                                        <a href="{{ route('items.edit', $item) }}" 
                                           class="btn btn-sm btn-outline-warning" 
                                           title="Edit"
                                           data-bs-toggle="tooltip">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="Hapus"
                                                data-bs-toggle="tooltip"
                                                onclick="confirmDelete({{ $item->id }}, '{{ $item->name }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>

                                    <!-- Delete Form (Hidden) -->
                                    <form id="delete-form-{{ $item->id }}" 
                                          action="{{ route('items.destroy', $item) }}" 
                                          method="POST" 
                                          class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="bi bi-box text-muted" style="font-size: 4rem;"></i>
                </div>
                <h5 class="text-muted mb-3">Tidak ada data barang</h5>
                <p class="text-muted mb-4">
                    @if(request('search') || request('category'))
                        Tidak ditemukan barang sesuai kriteria pencarian.
                    @else
                        Belum ada barang yang ditambahkan ke sistem.
                    @endif
                </p>
                <div class="d-flex justify-content-center gap-2">
                    @if(request('search') || request('category'))
                        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-2"></i>
                            Reset Filter
                        </a>
                    @endif
                    <a href="{{ route('items.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah Barang Pertama
                    </a>
                </div>
            </div>
        @endif
    </div>
    
    @if($items->hasPages())
        <div class="card-footer">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Menampilkan {{ $items->firstItem() ?? 0 }} - {{ $items->lastItem() ?? 0 }} 
                        dari {{ $items->total() }} data
                    </small>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-end">
                        {{ $items->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Quick Statistics -->
@if($items->count() > 0)
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="bi bi-boxes mb-2" style="font-size: 2rem;"></i>
                <h4>{{ $items->total() }}</h4>
                <small>Total Barang</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body text-center">
                <i class="bi bi-check-circle mb-2" style="font-size: 2rem;"></i>
                <h4>{{ $items->filter(function($item) { return $item->getCurrentStock() > 50; })->count() }}</h4>
                <small>Stok Aman</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-circle mb-2" style="font-size: 2rem;"></i>
                <h4>{{ $items->filter(function($item) { return $item->getCurrentStock() > 10 && $item->getCurrentStock() <= 50; })->count() }}</h4>
                <small>Stok Sedang</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card danger">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-triangle mb-2" style="font-size: 2rem;"></i>
                <h4>{{ $items->filter(function($item) { return $item->getCurrentStock() <= 10; })->count() }}</h4>
                <small>Stok Rendah</small>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
// Enhanced confirm delete function using SweetAlert (already defined in layout)
function confirmDelete(itemId, itemName) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus barang "${itemName}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'btn btn-danger me-2',
            cancelButton: 'btn btn-secondary'
        },
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Menghapus...',
                text: 'Sedang memproses penghapusan barang',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            document.getElementById('delete-form-' + itemId).submit();
        }
    });
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            container: 'body'
        });
    });

    // Auto-submit form when pressing Enter in search input
    document.getElementById('search').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            this.form.submit();
        }
    });

    // Add smooth transitions to table rows
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(function(row) {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'rgba(var(--bs-primary-rgb), 0.05)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });

    // Add click effect to buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(function(button) {
        button.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
});

// Real-time search functionality (optional)
let searchTimeout;
document.getElementById('search').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const searchValue = this.value;
    
    if (searchValue.length >= 3) {
        searchTimeout = setTimeout(() => {
            // You can implement AJAX search here if needed
            console.log('Searching for:', searchValue);
        }, 500);
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + K to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('search').focus();
    }
    
    // Ctrl/Cmd + N to add new item
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        window.location.href = '{{ route("items.create") }}';
    }
});
</script>
@endpush