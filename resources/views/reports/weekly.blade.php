{{-- resources/views/reports/weekly.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="mb-0">
                    <i class="bi bi-calendar-week me-2"></i>
                    Laporan Mingguan
                </h1>
                <p class="mb-0 mt-2">
                    {{ $start_date->format('d F Y') }} - {{ $end_date->format('d F Y') }}
                </p>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-download me-2"></i>
                        Export
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('reports.export.weekly', ['start_date' => $start_date->format('Y-m-d'), 'end_date' => $end_date->format('Y-m-d'), 'format' => 'pdf']) }}">
                                <i class="bi bi-file-earmark-pdf me-2"></i>
                                Export PDF
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('reports.export.weekly', ['start_date' => $start_date->format('Y-m-d'), 'end_date' => $end_date->format('Y-m-d'), 'format' => 'excel']) }}">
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

<!-- Date Range Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row align-items-end">
            <div class="col-md-3">
                <label for="start_date" class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="start_date" name="start_date" 
                       value="{{ $start_date->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="end_date" name="end_date" 
                       value="{{ $end_date->format('Y-m-d') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>
                    Filter
                </button>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary" onclick="setThisWeek()">
                    Minggu Ini
                </button>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary" onclick="setLastWeek()">
                    Minggu Lalu
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-xl-4 col-md-4 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Transaksi</h6>
                        <h3 class="mb-0">{{ $summary['total_transactions'] }}</h3>
                    </div>
                    <div class="text-white-50">
                        <i class="bi bi-arrow-left-right" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-4 mb-3">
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
    
    <div class="col-xl-4 col-md-4 mb-3">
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
</div>

<!-- Daily Summary Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-bar-chart me-2"></i>
                    Grafik Harian
                </h5>
            </div>
            <div class="card-body">
                <canvas id="dailyChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Daily Breakdown -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-range me-2"></i>
                    Ringkasan Harian
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th class="text-center">Barang Masuk</th>
                                <th class="text-center">Barang Keluar</th>
                                <th class="text-center">Total Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($daily_summary as $day)
                            <tr>
                                <td>
                                    <strong>{{ $day['date']->format('d/m/Y') }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $day['date']->format('l') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success">{{ $day['transactions_in'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger">{{ $day['transactions_out'] }}</span>
                                </td>
                                <td class="text-center">
                                    <strong>{{ $day['transactions_in'] + $day['transactions_out'] }}</strong>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2">Total</th>
                                <th class="text-center">
                                    <span class="badge bg-success">{{ collect($daily_summary)->sum('transactions_in') }}</span>
                                </th>
                                <th class="text-center">
                                    <span class="badge bg-danger">{{ collect($daily_summary)->sum('transactions_out') }}</span>
                                </th>
                                <th class="text-center">
                                    <strong>{{ $summary['total_transactions'] }}</strong>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Items -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-down-circle text-success me-2"></i>
                    Top 5 Barang Masuk Terbanyak
                </h5>
            </div>
            <div class="card-body p-0">
                @if($summary['top_items_in']->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($summary['top_items_in'] as $itemId => $count)
                            @php $item = App\Models\Item::find($itemId); @endphp
                            @if($item)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $item->name }}</h6>
                                    <small class="text-muted">{{ $item->category->name }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success rounded-pill">{{ $count }}</span>
                                    <div><small class="text-muted">transaksi</small></div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="mt-2 text-muted">Tidak ada data barang masuk</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-up-circle text-danger me-2"></i>
                    Top 5 Barang Keluar Terbanyak
                </h5>
            </div>
            <div class="card-body p-0">
                @if($summary['top_items_out']->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($summary['top_items_out'] as $itemId => $count)
                            @php $item = App\Models\Item::find($itemId); @endphp
                            @if($item)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $item->name }}</h6>
                                    <small class="text-muted">{{ $item->category->name }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-danger rounded-pill">{{ $count }}</span>
                                    <div><small class="text-muted">transaksi</small></div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="mt-2 text-muted">Tidak ada data barang keluar</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Date Shortcuts -->
@push('scripts')
<script>
    function setThisWeek() {
        const today = new Date();
        const day = today.getDay();
        const diffToMonday = (day === 0 ? -6 : 1 - day);
        const monday = new Date(today);
        monday.setDate(today.getDate() + diffToMonday);
        const sunday = new Date(monday);
        sunday.setDate(monday.getDate() + 6);

        document.getElementById('start_date').value = monday.toISOString().slice(0, 10);
        document.getElementById('end_date').value = sunday.toISOString().slice(0, 10);
    }

    function setLastWeek() {
        const today = new Date();
        const day = today.getDay();
        const diffToMonday = (day === 0 ? -6 : 1 - day);
        const monday = new Date(today);
        monday.setDate(today.getDate() + diffToMonday - 7);
        const sunday = new Date(monday);
        sunday.setDate(monday.getDate() + 6);

        document.getElementById('start_date').value = monday.toISOString().slice(0, 10);
        document.getElementById('end_date').value = sunday.toISOString().slice(0, 10);
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('dailyChart').getContext('2d');
    const dailyChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(collect($daily_summary)->pluck('date')->map(fn($d) => $d->format('D d M'))->toArray()) !!},
            datasets: [
                {
                    label: 'Barang Masuk',
                    backgroundColor: '#198754',
                    data: {!! json_encode(collect($daily_summary)->pluck('transactions_in')->toArray()) !!}
                },
                {
                    label: 'Barang Keluar',
                    backgroundColor: '#dc3545',
                    data: {!! json_encode(collect($daily_summary)->pluck('transactions_out')->toArray()) !!}
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush

@endsection