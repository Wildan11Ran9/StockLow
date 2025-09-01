{{-- resources/views/transactions/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title mb-0">
                    <i class="bi bi-arrow-left-right me-2"></i>
                    Transaksi Barang
                </h1>
                <p class="mb-0">Riwayat transaksi barang masuk dan keluar</p>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    @if(Auth::user()->isAdmin())
                    <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>
                        Tambah Transaksi
                    </a>
                    @else
                    <a href="{{ route('transactions.create') }}" class="btn btn-danger">
                        <i class="bi bi-arrow-up-circle me-2"></i>
                        Barang Keluar
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <!-- Quick Actions -->
    <div class="row g-3 mb-4">
        @if(Auth::user()->isAdmin())
        <div class="col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Quick In</h6>
                            <small>Catat barang masuk cepat</small>
                        </div>
                        <a href="{{ route('transactions.quick-in') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-arrow-down-circle"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <div class="col-md-6">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Quick Out</h6>
                            <small>Catat barang keluar cepat</small>
                        </div>
                        <a href="{{ route('transactions.quick-out') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-arrow-up-circle"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('transactions.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-2">
                        <label class="form-label">Jenis</label>
                        <select name="type" class="form-select">
                            <option value="">Semua</option>
                            <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Masuk</option>
                            <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Keluar</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Barang</label>
                        <select name="item" class="form-select">
                            <option value="">Semua Barang</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ request('item') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="bi bi-search me-1"></i>
                            Filter
                        </button>
                        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Transactions Table -->
    <div class="card">
        <div class="card-header bg-white border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    Daftar Transaksi ({{ $transactions->total() }} transaksi)
                </h5>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-secondary" onclick="window.print()">
                        <i class="bi bi-printer"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                                <th>User</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                            <tr>
                                <td>
                                    <strong>{{ $transaction->transaction_date->format('d/m/Y') }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        @php
                                            // Convert UTC time to Asia/Jakarta timezone
                                            $jakartaTime = $transaction->created_at->setTimezone('Asia/Jakarta');
                                        @endphp
                                        {{ $jakartaTime->format('H:i') }}
                                    </small>
                                </td>
                                <td>
                                    <strong>{{ $transaction->item->name }}</strong>
                                    <br>
                                    <span class="badge bg-secondary">{{ $transaction->item->category->name }}</span>
                                </td>
                                <td>
                                    @if($transaction->type === 'in')
                                        <span class="badge bg-success">
                                            <i class="bi bi-arrow-down-circle me-1"></i>
                                            Masuk
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="bi bi-arrow-up-circle me-1"></i>
                                            Keluar
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ number_format($transaction->quantity, 0) }}</strong>
                                    {{ $transaction->item->unit }}
                                </td>
                                <td>
                                    <small>{{ Str::limit($transaction->notes ?: 'Tidak ada keterangan', 30) }}</small>
                                </td>
                                <td>
                                    <small>{{ $transaction->user->name }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('transactions.show', $transaction) }}" 
                                           class="btn btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        @if(Auth::user()->isAdmin() || Auth::id() == $transaction->user_id)
                                        <a href="{{ route('transactions.edit', $transaction) }}" 
                                           class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        
                                        <button onclick="confirmDelete({{ $transaction->id }}, 'transaksi ini')" 
                                                class="btn btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        @endif
                                    </div>
                                    
                                    @if(Auth::user()->isAdmin() || Auth::id() == $transaction->user_id)
                                    <form id="delete-form-{{ $transaction->id }}" 
                                          action="{{ route('transactions.destroy', $transaction) }}" 
                                          method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Menampilkan {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }} 
                        dari {{ $transactions->total() }} data
                    </div>
                    {{ $transactions->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-arrow-left-right fs-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">Tidak ada data transaksi</h5>
                    <p class="text-muted">
                        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                            Buat Transaksi Pertama
                        </a>
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update current time display if needed
    const currentTimeElement = document.querySelector('.current-time');
    if (currentTimeElement) {
        function updateTime() {
            const now = new Date();
            const jakartaTime = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).format(now);
            currentTimeElement.textContent = jakartaTime;
        }
        
        updateTime();
        setInterval(updateTime, 60000); // Update every minute
    }
});
</script>
@endpush
@endsection