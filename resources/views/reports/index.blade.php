{{-- resources/views/reports/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title mb-0">
                    <i class="bi bi-bar-chart me-2"></i>
                    Laporan & Analisis
                </h1>
                <p class="mb-0">Dashboard laporan dan analisis inventaris</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-lg-2 col-md-4 col-sm-6">
            <div class="card text-center" style="background: linear-gradient(135deg, #2d1b69 0%, #1a0d3d 100%); color: white; border: none;">
                <div class="card-body">
                    <i class="bi bi-calendar-day fs-1 opacity-75 mb-2"></i>
                    <h3 class="mb-1">{{ number_format($total_transactions_today, 0) }}</h3>
                    <p class="mb-0">Transaksi Hari Ini</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-lg-2 col-md-4 col-sm-6">
            <div class="card text-center" style="background: linear-gradient(135deg, #2d1b69 0%, #1a0d3d 100%); color: white; border: none;">
                <div class="card-body">
                    <i class="bi bi-calendar-week fs-1 opacity-75 mb-2"></i>
                    <h3 class="mb-1">{{ number_format($total_transactions_week, 0) }}</h3>
                    <p class="mb-0">Minggu Ini</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-lg-2 col-md-4 col-sm-6">
            <div class="card text-center" style="background: linear-gradient(135deg, #2d1b69 0%, #1a0d3d 100%); color: white; border: none;">
                <div class="card-body">
                    <i class="bi bi-calendar-month fs-1 opacity-75 mb-2"></i>
                    <h3 class="mb-1">{{ number_format($total_transactions_month, 0) }}</h3>
                    <p class="mb-0">Bulan Ini</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-lg-2 col-md-4 col-sm-6">
            <div class="card text-center" style="background: linear-gradient(135deg, #2d1b69 0%, #1a0d3d 100%); color: white; border: none;">
                <div class="card-body">
                    <i class="bi bi-box fs-1 opacity-75 mb-2"></i>
                    <h3 class="mb-1">{{ number_format($total_items, 0) }}</h3>
                    <p class="mb-0">Total Barang</p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6">
            <div class="card text-center" style="background: linear-gradient(135deg, #2d1b69 0%, #1a0d3d 100%); color: white; border: none;">
                <div class="card-body">
                    <i class="bi bi-tags fs-1 opacity-75 mb-2"></i>
                    <h3 class="mb-1">{{ number_format($total_categories, 0) }}</h3>
                    <p class="mb-0">Kategori</p>
                </div>
            </div>
        </div>
        
        <!-- Menu Hari Ini card removed but data still processed -->
        {{-- Hidden processing for menu data --}}
        @php
            // Data tetap diproses untuk keperluan lain
            $menu_count = $total_menus_today;
        @endphp
    </div>
    
    <!-- Report Types -->
    <div class="row g-4">
        <!-- Daily Report -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-calendar-day text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Laporan Harian</h5>
                    <p class="text-muted mb-4">
                        Lihat semua transaksi dan menu untuk hari tertentu
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('reports.daily') }}" class="btn btn-primary">
                            <i class="bi bi-eye me-2"></i>
                            Lihat Laporan
                        </a>
                        <div class="btn-group" role="group">
                            <a href="{{ route('reports.export.daily', ['format' => 'pdf']) }}" 
                               class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-file-pdf me-1"></i>
                                PDF
                            </a>
                            <a href="{{ route('reports.export.daily', ['format' => 'excel']) }}" 
                               class="btn btn-outline-success btn-sm">
                                <i class="bi bi-file-excel me-1"></i>
                                Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Weekly Report -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-calendar-week text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Laporan Mingguan</h5>
                    <p class="text-muted mb-4">
                        Analisis transaksi dan menu dalam rentang waktu tertentu
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('reports.weekly') }}" class="btn btn-success">
                            <i class="bi bi-eye me-2"></i>
                            Lihat Laporan
                        </a>
                        <div class="btn-group" role="group">
                            <a href="{{ route('reports.export.weekly', ['format' => 'pdf']) }}" 
                               class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-file-pdf me-1"></i>
                                PDF
                            </a>
                            <a href="{{ route('reports.export.weekly', ['format' => 'excel']) }}" 
                               class="btn btn-outline-success btn-sm">
                                <i class="bi bi-file-excel me-1"></i>
                                Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stock Card -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-card-list text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Kartu Stok</h5>
                    <p class="text-muted mb-4">
                        Lihat pergerakan stok barang secara detail
                    </p>
                    <div class="d-grid gap-2">
                        <div class="dropdown">
                            <button class="btn btn-warning dropdown-toggle w-100" 
                                    type="button" 
                                    data-bs-toggle="dropdown">
                                <i class="bi bi-eye me-2"></i>
                                Pilih Barang
                            </button>
                            <ul class="dropdown-menu w-100" style="max-height: 300px; overflow-y: auto;">
                                @foreach(\App\Models\Item::with('category')->orderBy('name')->get() as $item)
                                <li>
                                    <a class="dropdown-item" href="{{ route('reports.stock-card', $item) }}">
                                        <strong>{{ $item->name }}</strong><br>
                                        <small class="text-muted">{{ $item->category->name }}</small>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-activity me-2 text-info"></i>
                        Aktivitas Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">
                                <i class="bi bi-arrow-left-right me-1"></i>
                                5 Transaksi Terakhir
                            </h6>
                            @php $recentTransactions = \App\Models\Transaction::with(['item', 'user'])->latest()->take(5)->get(); @endphp
                            @foreach($recentTransactions as $transaction)
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-3">
                                    @if($transaction->type === 'in')
                                        <i class="bi bi-arrow-down-circle text-success"></i>
                                    @else
                                        <i class="bi bi-arrow-up-circle text-danger"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <strong>{{ $transaction->item->name }}</strong>
                                    <div class="small text-muted">
                                        {{ number_format($transaction->quantity, 0) }} {{ $transaction->item->unit }} • 
                                        {{ $transaction->transaction_date->format('d/m/Y') }} • 
                                        {{ $transaction->user->name }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">
                                <!-- Icon removed but section maintained -->
                                5 Menu Terakhir
                            </h6>
                            @php $recentMenus = \App\Models\Menu::with('creator')->latest()->take(5)->get(); @endphp
                            @foreach($recentMenus as $menu)
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-3">
                                    <!-- Icon removed but spacing preserved -->
                                </div>
                                <div class="flex-grow-1">
                                    <strong>{{ $menu->name }}</strong>
                                    <div class="small text-muted">
                                        {{ $menu->menu_date->format('d/m/Y') }} • 
                                        {{ $menu->creator->name }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection