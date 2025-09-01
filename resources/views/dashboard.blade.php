{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header position-relative overflow-hidden">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col" style="position: relative; z-index: 10;">
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h1 class="mb-1 fw-bold">Sistem Stok Barang</h1>
                        <p class="mb-0 opacity-75">Selamat datang {{ Auth::user()->name }}</p>
                        <small class="opacity-50"></small>
                    </div>
                </div>
            </div>
            <div class="col-auto">
                <div class="text-end" style="position: relative; z-index: 10;">
                    <div class="bg-white bg-opacity-10 rounded-3 p-3 shadow-sm">
                        <div class="d-flex align-items-center">
                            <div>
                                <small class="d-block opacity-75">{{ now()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</small>
                                <div class="h4 mb-0 fw-bold">{{ now()->setTimezone('Asia/Jakarta')->format('H:i') }} <small class="fs-6">WIB</small></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-5 fade-in">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-0 shadow-lg h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-white-50 mb-1 small text-uppercase fw-semibold">Total Barang</p>
                        <h2 class="mb-0 text-white fw-bold">{{ number_format($total_items ?? 0, 0) }}</h2>
                        <small class="text-white-50">Item terdaftar</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card success border-0 shadow-lg h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-white-50 mb-1 small text-uppercase fw-semibold">Stok Aman</p>
                        <h2 class="mb-0 text-white fw-bold">{{ number_format($total_categories ?? 0, 0) }}</h2>
                        <small class="text-white-50">Kategori aktif</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card warning border-0 shadow-lg h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-white-50 mb-1 small text-uppercase fw-semibold">Stok Menipis</p>
                        <h2 class="mb-0 text-white fw-bold">{{ number_format(count($low_stock_items ?? []), 0) }}</h2>
                        <small class="text-white-50">Perlu restok</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card info border-0 shadow-lg h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-white-50 mb-1 small text-uppercase fw-semibold">Transaksi Hari Ini</p>
                        <h2 class="mb-0 text-white fw-bold">{{ number_format($total_transactions_today ?? 0, 0) }}</h2>
                        <small class="text-white-50">Aktivitas</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4 slide-in-left">
    <!-- Chart Section -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm h-100 card-hover-effect">
            <div class="card-header bg-transparent border-0 pt-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3"></div>
                    <div>
                        <h5 class="mb-0 fw-bold">Grafik Stok Bulanan</h5>
                        <small class="text-muted">Tren pergerakan stok barang</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <canvas id="stockChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Category Distribution -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100 card-hover-effect">
            <div class="card-header bg-transparent border-0 pt-4">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3"></div>
                    <div>
                        <h5 class="mb-0 fw-bold">Distribusi Kategori</h5>
                        <small class="text-muted">Persentase per kategori</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4 fade-in">
    <!-- Low Stock Alert - Enhanced Version -->
<div class="col-lg-6 mb-4">
    <div class="card border-0 shadow-sm h-100 card-hover-effect position-relative overflow-hidden">
        <!-- Header with gradient background -->
        <div class="card-header bg-gradient-warning border-0 d-flex justify-content-between align-items-center pt-4 pb-3">
            <div class="d-flex align-items-center">
                <div class="">
                    <i class="bi bi-exclamation-triangle-fill text-white" style="font-size: 1.2rem;"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-white">Stok Menipis</h5>
                    <small class="text-white opacity-75">Perlu perhatian segera</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge bg-white text-warning rounded-pill px-3 py-2 fw-semibold shadow-sm">
                    <i class="bi bi-box-seam me-1"></i>
                    {{ number_format(count($low_stock_items ?? []), 0) }}
                </span>
            </div>
        </div>

        <!-- Enhanced body content -->
        <div class="card-body p-0 position-relative">
            @if(!empty($low_stock_items) && count($low_stock_items) > 0)
                <!-- Progress indicator -->
                <div class="px-4 py-3 border-bottom bg-light">
                    <div class="d-flex align-items-center justify-content-between">
                        <small class="text-muted fw-medium">
                            <i class="bi bi-info-circle me-1"></i>
                            {{ count($low_stock_items) }} item perlu restok
                        </small>
                        <div class="d-flex align-items-center">
                            <div class="bg-danger rounded-circle me-2" style="width: 8px; height: 8px;"></div>
                            <small class="text-muted">Stok < 10</small>
                        </div>
                    </div>
                </div>

                <!-- Enhanced item list -->
                <div class="list-group list-group-flush">
                    @foreach($low_stock_items as $index => $item)
                        <div class="list-group-item border-0 py-3 px-4 position-relative {{ $index >= 3 ? 'd-none' : '' }}" 
                             data-item-index="{{ $index }}">
                            <!-- Priority indicator -->
                            <div class="position-absolute start-0 top-0 bottom-0 bg-{{ $item['current_stock'] <= 5 ? 'danger' : ($item['current_stock'] <= 10 ? 'warning' : 'info') }}" 
                                 style="width: 4px;"></div>
                            
                            <div class="d-flex justify-content-between align-items-center ms-2">
                                <div class="d-flex align-items-center flex-grow-1">
                                    <!-- Item icon with stock level indicator -->
                                    <div class="position-relative me-3">
                                        <div class="bg-{{ $item['current_stock'] <= 5 ? 'danger' : ($item['current_stock'] <= 10 ? 'warning' : 'info') }} bg-opacity-10 rounded-3 p-3">
                                            <i class="bi bi-box text-{{ $item['current_stock'] <= 5 ? 'danger' : ($item['current_stock'] <= 10 ? 'warning' : 'info') }}" 
                                               style="font-size: 1.1rem;"></i>
                                        </div>
                                        <!-- Stock level dot indicator -->
                                        <span class="position-absolute top-0 end-0 translate-middle p-1 bg-{{ $item['current_stock'] <= 5 ? 'danger' : 'warning' }} border border-light rounded-circle">
                                            <span class="visually-hidden">Stock level</span>
                                        </span>
                                    </div>
                                    
                                    <div class="flex-grow-1 min-width-0">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <h6 class="mb-1 fw-semibold text-truncate">
                                                    {{ $item['item']->name ?? 'Nama tidak tersedia' }}
                                                </h6>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-light text-dark rounded-pill me-2 px-2 py-1">
                                                        <i class="bi bi-tag-fill me-1" style="font-size: 0.7rem;"></i>
                                                        {{ $item['item']->category->name ?? 'Kategori tidak tersedia' }}
                                                    </span>
                                                    <small class="text-muted">
                                                        <i class="bi bi-clock me-1"></i>
                                                        Diperbarui {{ $item['item']->transaction_date ? $item['item']->transaction_datet->diffForHumans() : 'baru saja' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Stock display with progress -->
                                <div class="text-end ms-3">
                                    <div class="d-flex flex-column align-items-end">
                                        <span class="badge bg-{{ $item['current_stock'] <= 5 ? 'danger' : 'warning' }} rounded-pill px-3 py-2 fw-bold shadow-sm">
                                            {{ number_format($item['current_stock'] ?? 0, 0) }}
                                            <small class="opacity-75">{{ $item['item']->unit ?? '' }}</small>
                                        </span>
                                        <!-- Mini progress bar -->
                                        <div class="progress mt-2" style="height: 4px; width: 60px;">
                                            <div class="progress-bar bg-{{ $item['current_stock'] <= 5 ? 'danger' : 'warning' }}" 
                                                 style="width: {{ min(($item['current_stock'] / 20) * 100, 100) }}%"></div>
                                        </div>
                                        <small class="text-muted mt-1">
                                            {{ $item['current_stock'] <= 5 ? 'Kritis' : 'Rendah' }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Show more button if there are more than 3 items -->
                @if(count($low_stock_items) > 3)
                    <div class="px-4 py-3 border-top bg-light">
                        <button class="btn btn-outline-warning btn-sm w-100 rounded-pill" 
                                onclick="toggleLowStockItems(this)">
                            <i class="bi bi-chevron-down me-1"></i>
                            Lihat {{ count($low_stock_items) - 3 }} item lainnya
                        </button>
                    </div>
                @endif

                {{-- Action buttons section dihapus dari tampilan tapi fungsi tetap tersedia --}}
                {{-- 
                <!-- Action buttons -->
                <div class="px-4 py-3 bg-light border-top" style="display: none;">
                    <div class="row g-2">
                        <div class="col">
                            <button class="btn btn-warning btn-sm w-100 rounded-pill" id="restokSemuaBtn">
                                <i class="bi bi-plus-circle me-1"></i>
                                Restok Semua
                            </button>
                        </div>
                        <div class="col">
                            <button class="btn btn-outline-warning btn-sm w-100 rounded-pill" id="exportListBtn">
                                <i class="bi bi-download me-1"></i>
                                Export List
                            </button>
                        </div>
                    </div>
                </div>
                --}}

            @else
                <!-- Enhanced empty state -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <div class="bg-success bg-opacity-10 rounded-circle p-4 d-inline-flex">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <h6 class="text-success fw-bold mb-2">Semua Stok Aman!</h6>
                    <p class="text-muted mb-3">Tidak ada barang dengan stok menipis saat ini</p>
                    <div class="d-flex justify-content-center">
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                            <i class="bi bi-shield-check me-1"></i>
                            Status: Optimal
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .stat-card {
    background: linear-gradient(135deg, #2d1b2e 0%, #4a2c4a 100%);
    color: white;
    border: 2px solid #8b5a8c;
}

.stat-card.success {
    background: linear-gradient(135deg, #2d1b2e 0%, #4a2c4a 100%);
    border: 2px solid #a855a7;
}

.stat-card.warning {
    background: linear-gradient(135deg, #2d1b2e 0%, #4a2c4a 100%);
    border: 2px solid #d946ef;
}

.stat-card.info {
    background: linear-gradient(135deg, #2d1b2e 0%, #4a2c4a 100%);
    border: 2px solid #c084fc;
}
.bg-gradient-warning {
    background: linear-gradient(135deg, #000000 0%, #d90669 100%);
}

.stat-card {
    background-color: #161f1d; /* hijau custom */
    color: white; /* biar teksnya putih */
}

.card-hover-effect {
    transition: all 0.3s ease;
}

.card-hover-effect:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.progress {
    border-radius: 10px;
    background-color: rgba(0,0,0,0.1);
}

.progress-bar {
    border-radius: 10px;
}

.min-width-0 {
    min-width: 0;
}
</style>

<script>
function toggleLowStockItems(button) {
    const hiddenItems = document.querySelectorAll('[data-item-index]');
    const icon = button.querySelector('i');
    const isExpanded = icon.classList.contains('bi-chevron-up');
    
    hiddenItems.forEach((item, index) => {
        if (index >= 3) {
            item.classList.toggle('d-none', isExpanded);
        }
    });
    
    if (isExpanded) {
        icon.className = 'bi bi-chevron-down me-1';
        button.innerHTML = '<i class="bi bi-chevron-down me-1"></i>Lihat {{ count($low_stock_items) - 3 }} item lainnya';
    } else {
        icon.className = 'bi bi-chevron-up me-1';
        button.innerHTML = '<i class="bi bi-chevron-up me-1"></i>Sembunyikan item';
    }
}

// Fungsi untuk Restok Semua tetap tersedia tapi tidak ditampilkan
function restokSemua() {
    // Implementasi logika restok semua
    console.log('Fungsi restok semua dipanggil');
    // Tambahkan logika sesuai kebutuhan
}

// Fungsi untuk Export List tetap tersedia tapi tidak ditampilkan  
function exportList() {
    // Implementasi logika export list
    console.log('Fungsi export list dipanggil');
    // Tambahkan logika sesuai kebutuhan
}

// Fungsi bisa dipanggil secara programatik jika diperlukan
// restokSemua();
// exportList();
</script>
    
    <!-- Recent Transactions -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100 card-hover-effect">
            <div class="card-header bg-pink border-0 d-flex justify-content-between align-items-center pt-4">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3"></div>
                    <div>
                        <h5 class="mb-0 fw-bold">Transaksi Terakhir</h5>
                        <small class="text-muted">Aktivitas terbaru</small>
                    </div>
                </div>
                <a href="{{ route('transactions.index') }}" class="btn btn-outline-info btn-sm rounded-pill px-3">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                @if(!empty($recent_transactions) && count($recent_transactions) > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recent_transactions as $transaction)
                            <div class="list-group-item border-0 py-3 px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-{{ $transaction->type == 'in' ? 'success' : 'danger' }} bg-opacity-10 rounded-circle p-2 me-3"></div>
                                        <div>
                                            <h6 class="mb-0 fw-semibold">{{ $transaction->item->name ?? 'Item tidak tersedia' }}</h6>
                                            <small class="text-muted">
                                                {{ $transaction->created_at ? $transaction->created_at->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') : now()->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                            </small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-{{ $transaction->type == 'in' ? 'success' : 'danger' }} rounded-pill">
                                            {{ $transaction->type == 'in' ? '+' : '-' }}{{ number_format($transaction->quantity ?? 0, 0) }}
                                        </span>
                                        <div>
                                            <small class="text-muted">{{ $transaction->item->unit ?? '' }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="bg-secondary bg-opacity-10 rounded-circle p-4 d-inline-flex mb-3"></div>
                        <h6 class="text-muted">Belum Ada Transaksi</h6>
                        <p class="text-muted mb-0">Mulai dengan membuat transaksi pertama</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Section -->
{{-- ... BAGIAN AKSI CEPAT & PANEL ADMIN TIDAK DIUBAH --}}
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Stock Chart
    const stockCtx = document.getElementById('stockChart').getContext('2d');
    new Chart(stockCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chart_data['stock_labels'] ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) !!},
            datasets: [{
                label: 'Stok Masuk',
                data: {!! json_encode($chart_data['stock_in'] ?? [10, 15, 20, 25, 30, 35]) !!},
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderColor: 'rgba(16, 185, 129, 1)',
                borderWidth: 2,
                fill: true
            }, {
                label: 'Stok Keluar',
                data: {!! json_encode($chart_data['stock_out'] ?? [8, 12, 18, 22, 28, 32]) !!},
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                borderColor: 'rgba(239, 68, 68, 1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + Math.round(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return Math.round(value);
                        }
                    }
                }
            }
        }
    });

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chart_data['category_labels'] ?? ['Sayuran', 'Daging', 'Bumbu', 'Minuman']) !!},
            datasets: [{
                data: {!! json_encode($chart_data['category_data'] ?? [30, 25, 20, 25]) !!},
                backgroundColor: [
                    '#10b981',
                    '#f59e0b', 
                    '#ef4444',
                    '#06b6d4'
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + Math.round(context.parsed);
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush