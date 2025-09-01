{{-- resources/views/reports/stock-card.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="mb-0">
                    <i class="bi bi-card-list me-2"></i>
                    Kartu Stok
                </h1>
                <p class="mb-0 mt-2">{{ $item->name }} ({{ $item->category->name }})</p>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    <a href="{{ route('reports.export.stock-card', ['item' => $item->id, 'format' => 'pdf', 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
                       class="btn btn-danger">
                        <i class="bi bi-file-pdf me-1"></i> PDF
                    </a>
                    <a href="{{ route('reports.export.stock-card', ['item' => $item->id, 'format' => 'excel', 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
                       class="btn btn-success">
                        <i class="bi bi-file-excel me-1"></i> Excel
                    </a>
                    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter dan Info -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="GET" class="row align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                        <a href="{{ route('reports.stock-card', $item) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset
                        </a>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group btn-group-sm w-100">
                            <button type="button" class="btn btn-outline-info" onclick="setDateRange('week')">Minggu Ini</button>
                            <button type="button" class="btn btn-outline-info" onclick="setDateRange('month')">Bulan Ini</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card stat-card info">
            <div class="card-body text-center">
                <i class="bi bi-box fs-1 mb-2"></i>
                <h3 class="mb-1">{{ number_format($currentStock, 0) }} {{ $item->unit }}</h3>
                <p class="mb-0">Stok Saat Ini</p>
            </div>
        </div>
    </div>
</div>

<!-- Informasi Barang -->
<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="bi bi-info-circle me-2"></i>
            Informasi Barang
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Nama Barang:</th>
                        <td><strong>{{ $item->name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Kategori:</th>
                        <td><span class="badge bg-primary">{{ $item->category->name }}</span></td>
                    </tr>
                    <tr>
                        <th>Satuan:</th>
                        <td>{{ $item->unit }}</td>
                    </tr>
                    <tr>
                        <th>Harga Satuan:</th>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Stok Awal:</th>
                        <td>{{ number_format($item->initial_stock, 0) }} {{ $item->unit }}</td>
                    </tr>
                    <tr>
                        <th>Stok Saat Ini:</th>
                        <td>
                            <span class="badge fs-6 {{ $currentStock < 10 ? 'bg-danger' : ($currentStock < 50 ? 'bg-warning text-dark' : 'bg-success') }}">
                                {{ number_format($currentStock, 0) }} {{ $item->unit }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Total Masuk:</th>
                        <td class="text-success">
                            <strong>+{{ number_format($stockCard->where('type', 'in')->sum('quantity'), 0) }} {{ $item->unit }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <th>Total Keluar:</th>
                        <td class="text-danger">
                            <strong>-{{ number_format($stockCard->where('type', 'out')->sum('quantity'), 0) }} {{ $item->unit }}</strong>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Grafik -->
@if($stockCard->count() > 0)
<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="bi bi-graph-up me-2"></i>
            Grafik Pergerakan Stok
            @if($startDate && $endDate)
                <small class="text-muted">({{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})</small>
            @endif
        </h5>
    </div>
    <div class="card-body">
        <canvas id="stockChart" height="100"></canvas>
    </div>
</div>
@endif

<!-- Tabel Kartu Stok -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="bi bi-table me-2"></i>
            Kartu Stok - {{ $item->name }}
            <span class="badge bg-secondary ms-2">{{ $stockCard->count() }} transaksi</span>
        </h5>
    </div>
    <div class="card-body">
        @if($stockCard->count() > 0)
            <div class="table-responsive">
                <!-- PENTING: Jangan gunakan class 'data-table' karena akan conflict dengan DataTables -->
                <table class="table table-hover table-striped">
                    <thead class="table-light">
                        <tr>
                            <th width="15%">Tanggal</th>
                            <th width="20%">Keterangan</th>
                            <th width="15%" class="text-center">Masuk</th>
                            <th width="15%" class="text-center">Keluar</th>
                            <th width="15%" class="text-center">Saldo</th>
                            <th width="20%">User & Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $runningBalance = $item->initial_stock;
                            // Dapatkan tanggal pembuatan item atau tanggal transaksi pertama sebagai referensi untuk stok awal
                            $initialDate = $item->created_at ?? ($stockCard->first() ? $stockCard->first()->created_at->subDay() : now());
                        @endphp
                        <!-- Row Stok Awal - Sejajar dengan format tanggal transaksi -->
                        <tr class="table-info fw-bold">
                            <td>
                                <strong>{{ $initialDate->format('d/m/Y') }}</strong><br>
                                <small class="text-muted">00:00</small>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <i class="bi bi-flag me-1"></i> STOK AWAL
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="text-muted">-</span>
                            </td>
                            <td class="text-center">
                                <span class="text-muted">-</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ number_format($runningBalance, 0) }} {{ $item->unit }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-info rounded-circle d-flex align-items-center justify-content-center me-2" 
                                         style="width: 24px; height: 24px;">
                                        <i class="bi bi-gear-fill text-white" style="font-size: 0.7rem;"></i>
                                    </div>
                                    <div>
                                        <strong class="small">Sistem</strong>
                                        <br><small class="text-muted">Stok awal sistem</small>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <!-- Transaction Rows -->
                        @foreach($stockCard as $transaction)
                            @php
                                if ($transaction->type === 'in') {
                                    $runningBalance += $transaction->quantity;
                                } else {
                                    $runningBalance -= $transaction->quantity;
                                }
                                // Convert timezone to Asia/Jakarta
                                $jakartaTime = $transaction->created_at->setTimezone('Asia/Jakarta');
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $transaction->transaction_date->format('d/m/Y') }}</strong><br>
                                    <small class="text-muted">{{ $jakartaTime->format('H:i') }}</small>
                                </td>
                                <td>
                                    @if($transaction->type === 'in')
                                        <span class="badge bg-success">
                                            <i class="bi bi-arrow-down-circle me-1"></i> Barang Masuk
                                        </span>
                                        @if($transaction->expired_date)
                                            <br><small class="text-warning">
                                                <i class="bi bi-calendar-x me-1"></i>Exp: {{ $transaction->expired_date->format('d/m/Y') }}
                                            </small>
                                        @endif
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="bi bi-arrow-up-circle me-1"></i> Barang Keluar
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($transaction->type === 'in')
                                        <strong class="text-success">+{{ number_format($transaction->quantity, 0) }}</strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($transaction->type === 'out')
                                        <strong class="text-danger">{{ number_format($transaction->quantity, 0) }}</strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $runningBalance < 10 ? 'danger' : ($runningBalance < 50 ? 'warning text-dark' : 'info') }}">
                                        {{ number_format($runningBalance, 0) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                             style="width: 24px; height: 24px;">
                                            <i class="bi bi-person-fill text-white" style="font-size: 0.7rem;"></i>
                                        </div>
                                        <div>
                                            <strong class="small">{{ $transaction->user->name }}</strong>
                                            @if($transaction->notes)
                                                <br><small class="text-muted">{{ Str::limit($transaction->notes, 30) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="2" class="text-center">TOTAL</th>
                            <th class="text-center text-success">
                                +{{ number_format($stockCard->where('type', 'in')->sum('quantity'), 0) }}
                            </th>
                            <th class="text-center text-danger">
                                {{ number_format($stockCard->where('type', 'out')->sum('quantity'), 0) }}
                            </th>
                            <th class="text-center">
                                <span class="badge bg-primary fs-6">{{ number_format($currentStock, 0) }} {{ $item->unit }}</span>
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-card-list text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3 text-muted">Tidak ada data kartu stok</h5>
                <p class="text-muted">Belum ada transaksi untuk periode yang dipilih</p>
                <a href="{{ route('transactions.create', ['item_id' => $item->id]) }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Transaksi
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if($stockCard->count() > 0)
    // Data untuk chart
    const stockData = @json($stockCard);
    const initialStock = {{ $item->initial_stock }};
    const itemUnit = '{{ $item->unit }}';
    
    const chartLabels = ['Stok Awal'];
    const chartData = [initialStock];
    let currentBalance = initialStock;

    stockData.forEach(entry => {
        const date = new Date(entry.transaction_date).toLocaleDateString('id-ID', { 
            day: '2-digit', 
            month: '2-digit' 
        });
        
        if (entry.type === 'in') {
            currentBalance += parseFloat(entry.quantity);
        } else {
            currentBalance -= parseFloat(entry.quantity);
        }
        
        chartLabels.push(`${date} (${entry.type === 'in' ? 'Masuk' : 'Keluar'})`);
        chartData.push(currentBalance);
    });

    // Create chart
    const ctx = document.getElementById('stockChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: `Stok (${itemUnit})`,
                data: chartData,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#0d6efd',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: `Jumlah (${itemUnit})`
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Timeline'
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
    @endif

    // Real-time clock display (optional)
    function updateClock() {
        const now = new Date();
        const jakartaTime = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }).format(now);
        
        const clockElement = document.querySelector('.current-time');
        if (clockElement) {
            clockElement.textContent = jakartaTime;
        }
    }
    
    // Update clock every second
    updateClock();
    setInterval(updateClock, 1000);
});

// Date range helper functions
function setDateRange(type) {
    const startDateInput = document.querySelector('input[name="start_date"]');
    const endDateInput = document.querySelector('input[name="end_date"]');
    
    const now = new Date();
    let startDate, endDate;
    
    if (type === 'week') {
        // Start of this week (Monday)
        const day = now.getDay();
        const diff = now.getDate() - day + (day == 0 ? -6 : 1);
        startDate = new Date(now.setDate(diff));
        
        // End of this week (Sunday)
        endDate = new Date(startDate);
        endDate.setDate(startDate.getDate() + 6);
    } else if (type === 'month') {
        // Start of this month
        startDate = new Date(now.getFullYear(), now.getMonth(), 1);
        // End of this month
        endDate = new Date(now.getFullYear(), now.getMonth() + 1, 0);
    }
    
    startDateInput.value = startDate.toISOString().split('T')[0];
    endDateInput.value = endDate.toISOString().split('T')[0];
}
</script>
@endpush