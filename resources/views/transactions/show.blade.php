{{-- resources/views/transactions/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="mb-0">
                    <i class="bi bi-eye me-2"></i>
                    Detail Transaksi
                </h1>
                <p class="mb-0 mt-2">
                    Transaksi #{{ $transaction->id }} - 
                    <span class="badge bg-{{ $transaction->type == 'in' ? 'success' : 'danger' }}">
                        {{ $transaction->type == 'in' ? 'Barang Masuk' : 'Barang Keluar' }}
                    </span>
                </p>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali
                    </a>
                    <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil me-2"></i>
                        Edit
                    </a>
                    <button type="button" class="btn btn-outline-danger" 
                            onclick="confirmDelete({{ $transaction->id }}, '{{ $transaction->item->name }}')">
                        <i class="bi bi-trash me-2"></i>
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Main Transaction Details -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-receipt me-2"></i>
                    Informasi Transaksi
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Transaction Type Badge -->
                    <div class="col-12 mb-4">
                        <div class="text-center">
                            <div class="display-6 mb-3">
                                <i class="bi bi-arrow-{{ $transaction->type == 'in' ? 'down' : 'up' }}-circle 
                                   text-{{ $transaction->type == 'in' ? 'success' : 'danger' }}"></i>
                            </div>
                            <h3 class="text-{{ $transaction->type == 'in' ? 'success' : 'danger' }}">
                                {{ $transaction->type == 'in' ? 'BARANG MASUK' : 'BARANG KELUAR' }}
                            </h3>
                            <p class="text-muted">{{ $transaction->transaction_date->format('d F Y') }}</p>
                        </div>
                    </div>
                    
                    <!-- Transaction Details -->
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">
                            <i class="bi bi-info-circle me-2"></i>
                            Detail Transaksi
                        </h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">ID Transaksi:</td>
                                <td>#{{ $transaction->id }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Transaksi:</td>
                                <td>{{ $transaction->transaction_date->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Waktu Input:</td>
                                <td>{{ $transaction->created_at->format('d F Y, H:i') }} WIB</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Petugas:</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                             style="width: 32px; height: 32px;">
                                            <i class="bi bi-person-fill text-white"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $transaction->user->name }}</strong>
                                            <br><small class="text-muted">{{ ucfirst($transaction->user->role) }}</small>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @if($transaction->expired_date)
                            <tr>
                                <td class="fw-bold">Tanggal Kadaluarsa:</td>
                                <td>
                                    <span class="text-warning">
                                        <i class="bi bi-calendar-x me-1"></i>
                                        {{ $transaction->expired_date->format('d F Y') }}
                                    </span>
                                    @if($transaction->expired_date->isPast())
                                        <br><small class="text-danger">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            Sudah kadaluarsa
                                        </small>
                                    @elseif($transaction->expired_date->diffInDays(now()) <= 7)
                                        <br><small class="text-warning">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $transaction->expired_date->diffInDays(now()) }} hari lagi
                                        </small>
                                    @endif
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Item Details -->
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">
                            <i class="bi bi-box-seam me-2"></i>
                            Detail Barang
                        </h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Nama Barang:</td>
                                <td>
                                    <h5 class="mb-1">{{ $transaction->item->name }}</h5>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Kategori:</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $transaction->item->category->name }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Jumlah:</td>
                                <td>
                                    <h4 class="text-{{ $transaction->type == 'in' ? 'success' : 'danger' }} mb-0">
                                        {{ $transaction->type == 'in' ? '+' : '-' }}{{ number_format($transaction->quantity, 0) }} {{ $transaction->item->unit }}
                                    </h4>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Harga Satuan:</td>
                                <td>Rp {{ number_format($transaction->item->price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Total Nilai:</td>
                                <td>
                                    <strong>Rp {{ number_format($transaction->item->price * $transaction->quantity, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Notes Section -->
                @if($transaction->notes)
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="text-muted mb-3">
                            <i class="bi bi-sticky me-2"></i>
                            Catatan
                        </h6>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            {{ $transaction->notes }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Current Stock Info -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    Status Stok Saat Ini
                </h6>
            </div>
            <div class="card-body">
                @php
                    $currentStock = $transaction->item->getCurrentStock();
                    $stockStatus = 'success';
                    if ($currentStock < 10) $stockStatus = 'danger';
                    elseif ($currentStock < 20) $stockStatus = 'warning';
                @endphp
                
                <div class="text-center">
                    <h3 class="text-{{ $stockStatus }}">
                        {{ number_format($currentStock, 2) }} {{ $transaction->item->unit }}
                    </h3>
                    <p class="text-muted mb-3">Stok Tersedia</p>
                    
                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar bg-{{ $stockStatus }}" 
                             style="width: {{ min(($currentStock / max($transaction->item->initial_stock, 100)) * 100, 100) }}%"></div>
                    </div>
                    
                    @if($currentStock < 10)
                        <div class="alert alert-danger py-2">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            <small>Stok menipis!</small>
                        </div>
                    @elseif($currentStock < 20)
                        <div class="alert alert-warning py-2">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            <small>Stok perlu diperhatikan</small>
                        </div>
                    @else
                        <div class="alert alert-success py-2">
                            <i class="bi bi-check-circle me-1"></i>
                            <small>Stok dalam kondisi baik</small>
                        </div>
                    @endif
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between text-sm">
                    <span class="text-muted">Stok Awal:</span>
                    <span>{{ number_format($transaction->item->initial_stock, 0) }} {{ $transaction->item->unit }}</span>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Aksi Cepat
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('items.stock-card', $transaction->item) }}" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-card-list me-2"></i>
                        Lihat Kartu Stok
                    </a>
                    
                    @if($transaction->type == 'out')
                    <a href="{{ route('transactions.create', ['item_id' => $transaction->item->id, 'type' => 'in']) }}" 
                       class="btn btn-outline-success btn-sm">
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah Stok Masuk
                    </a>
                    @else
                    <a href="{{ route('transactions.create', ['item_id' => $transaction->item->id, 'type' => 'out']) }}" 
                       class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-dash-circle me-2"></i>
                        Tambah Stok Keluar
                    </a>
                    @endif
                    
                    <a href="{{ route('items.show', $transaction->item) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye me-2"></i>
                        Detail Barang
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Transaction History -->
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Transaksi
                </h6>
                <small class="text-muted">5 Terakhir</small>
            </div>
            <div class="card-body p-0">
                @php
                    $recentTransactions = $transaction->item->transactions()
                        ->with('user')
                        ->where('id', '!=', $transaction->id)
                        ->latest()
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($recentTransactions->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentTransactions as $recent)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="badge bg-{{ $recent->type == 'in' ? 'success' : 'danger' }} mb-1">
                                        <i class="bi bi-arrow-{{ $recent->type == 'in' ? 'down' : 'up' }}-circle me-1"></i>
                                        {{ $recent->type == 'in' ? 'Masuk' : 'Keluar' }}
                                    </span>
                                    <div class="small text-muted">
                                        {{ $recent->transaction_date->format('d/m/Y') }}
                                        <br>{{ $recent->user->name }}
                                    </div>
                                </div>
                                <div class="text-end">
                                    <strong class="text-{{ $recent->type == 'in' ? 'success' : 'danger' }}">
                                        {{ $recent->type == 'in' ? '+' : '-' }}{{ number_format($recent->quantity, 0) }}
                                    </strong>
                                    <div class="small text-muted">{{ $recent->item->unit }}</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-journal-x text-muted" style="font-size: 2rem;"></i>
                        <p class="mt-2 text-muted mb-0">Belum ada transaksi lain</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="delete-form-{{ $transaction->id }}" 
      action="{{ route('transactions.destroy', $transaction) }}" 
      method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
function confirmDelete(id, itemName) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: `Transaksi untuk barang "${itemName}" akan dihapus permanen!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}

// Auto refresh stock info every 30 seconds
setInterval(function() {
    // You can add AJAX call here to refresh stock info if needed
    // For now, we'll just add a subtle indicator
    console.log('Stock info refresh check...');
}, 30000);

// Print functionality
function printTransaction() {
    window.print();
}

// Add print styles
const printStyles = `
    @media print {
        .btn, .card-header, nav, .page-header {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        body {
            background: white !important;
        }
    }
`;

const style = document.createElement('style');
style.textContent = printStyles;
document.head.appendChild(style);
</script>
@endpush