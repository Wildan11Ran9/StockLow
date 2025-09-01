{{-- resources/views/reports/daily.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="mb-0">
                    <i class="bi bi-calendar-day me-2"></i>
                    Laporan Harian
                </h1>
                <p class="mb-0 mt-2">Laporan transaksi dan menu tanggal {{ $date->format('d F Y') }}</p>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-download me-2"></i>
                        Export
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('reports.export.daily', ['date' => $date->format('Y-m-d'), 'format' => 'pdf']) }}">
                                <i class="bi bi-file-earmark-pdf me-2"></i>
                                Export PDF
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('reports.export.daily', ['date' => $date->format('Y-m-d'), 'format' => 'excel']) }}">
                                <i class="bi bi-file-earmark-excel me-2"></i>
                                Export Excel
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Date Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row align-items-end">
            <div class="col-md-4">
                <label for="date" class="form-label">Pilih Tanggal</label>
                <input type="date" class="form-control" id="date" name="date" 
                       value="{{ $date->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>
                    Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Barang Masuk</h6>
                        <h3 class="mb-0">{{ $summary['total_in'] }}</h3>
                    </div>
                    <div class="text-white-50">
                        <i class="bi bi-arrow-down-circle" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stat-card danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Barang Keluar</h6>
                        <h3 class="mb-0">{{ $summary['total_out'] }}</h3>
                    </div>
                    <div class="text-white-50">
                        <i class="bi bi-arrow-up-circle" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stat-card info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Menu Dibuat</h6>
                        <h3 class="mb-0">{{ $summary['total_menus'] }}</h3>
                    </div>
                    <div class="text-white-50">
                        <i class="bi bi-journal-text" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Transaksi</h6>
                        <h3 class="mb-0">{{ $summary['total_in'] + $summary['total_out'] }}</h3>
                    </div>
                    <div class="text-white-50">
                        <i class="bi bi-arrow-left-right" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Transactions In -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-down-circle text-success me-2"></i>
                    Barang Masuk ({{ $transactions_in->count() }})
                </h5>
            </div>
            <div class="card-body p-0">
                @if($transactions_in->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Petugas</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions_in as $transaction)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $transaction->item->name }}</strong>
                                            @if($transaction->expired_date)
                                                <br><small class="text-muted">
                                                    <i class="bi bi-calendar-x me-1"></i>
                                                    Exp: {{ $transaction->expired_date->format('d/m/Y') }}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $transaction->item->category->name }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-success">
                                            {{ number_format($transaction->quantity, 0) }} {{ $transaction->item->unit }}
                                        </strong>
                                    </td>
                                    <td>{{ $transaction->user->name }}</td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $transaction->created_at->format('H:i') }}
                                        </small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="mt-2 text-muted">Tidak ada barang masuk hari ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Transactions Out -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-up-circle text-danger me-2"></i>
                    Barang Keluar ({{ $transactions_out->count() }})
                </h5>
            </div>
            <div class="card-body p-0">
                @if($transactions_out->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Petugas</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions_out as $transaction)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $transaction->item->name }}</strong>
                                            @if($transaction->notes)
                                                <br><small class="text-muted">
                                                    <i class="bi bi-sticky me-1"></i>
                                                    {{ Str::limit($transaction->notes, 30) }}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $transaction->item->category->name }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-danger">
                                            {{ number_format($transaction->quantity, 0) }} {{ $transaction->item->unit }}
                                        </strong>
                                    </td>
                                    <td>{{ $transaction->user->name }}</td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $transaction->created_at->format('H:i') }}
                                        </small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="mt-2 text-muted">Tidak ada barang keluar hari ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Menu Section -->
@if($menus->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-journal-text me-2"></i>
                    Menu Harian ({{ $menus->count() }})
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Menu</th>
                                <th>Bahan yang Digunakan</th>
                                <th>Dibuat Oleh</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menus as $menu)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $menu->name }}</strong>
                                        @if($menu->description)
                                            <br><small class="text-muted">{{ Str::limit($menu->description, 50) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @foreach($menu->menuItems->take(3) as $menuItem)
                                        <div class="mb-1">
                                            <span class="badge bg-light text-dark">
                                                {{ $menuItem->item->name }}: {{ number_format($menuItem->quantity_used, 0) }} {{ $menuItem->item->unit }}
                                            </span>
                                        </div>
                                    @endforeach
                                    @if($menu->menuItems->count() > 3)
                                        <small class="text-muted">+{{ $menu->menuItems->count() - 3 }} lainnya</small>
                                    @endif
                                </td>
                                <td>{{ $menu->creator->name }}</td>
                                <td>
                                    <small class="text-muted">
                                        {{ $menu->created_at->format('H:i') }}
                                    </small>
                                </td>
                                <td>
                                    <a href="{{ route('menus.show', $menu) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Category Summary -->
@if($summary['categories_in']->count() > 0 || $summary['categories_out']->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-pie-chart me-2"></i>
                    Ringkasan per Kategori
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success">Barang Masuk per Kategori</h6>
                        @if($summary['categories_in']->count() > 0)
                            @foreach($summary['categories_in'] as $categoryName => $items)
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span>{{ $categoryName }}</span>
                                    <span class="badge bg-success">{{ $items->count() }} transaksi</span>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted">Tidak ada data</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-danger">Barang Keluar per Kategori</h6>
                        @if($summary['categories_out']->count() > 0)
                            @foreach($summary['categories_out'] as $categoryName => $items)
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span>{{ $categoryName }}</span>
                                    <span class="badge bg-danger">{{ $items->count() }} transaksi</span>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted">Tidak ada data</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto submit form when date changes
    document.getElementById('date').addEventListener('change', function() {
        this.closest('form').submit();
    });
});
</script>
@endpush