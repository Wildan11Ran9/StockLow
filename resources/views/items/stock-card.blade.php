{{-- resources/views/items/stock-card.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title mb-0">
                    <i class="bi bi-card-list me-2"></i>
                    Kartu Stok
                </h1>
                <p class="mb-0">{{ $item->name }} ({{ $item->category->name }})</p>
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
                    <a href="{{ route('items.show', $item) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                        <a href="{{ route('items.stock-card', $item) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset
                        </a>
                    </div>
                    <div class="col-md-3 text-end">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center py-2">
                                <h5 class="mb-0">{{ number_format($currentStock, 2) }} {{ $item->unit }}</h5>
                                <small>Stok Saat Ini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stock Card Table -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">
                Kartu Stok - {{ $item->name }}
                @if($startDate && $endDate)
                    <small class="text-muted">({{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})</small>
                @endif
            </h5>
        </div>
        <div class="card-body">
            @if($stockCard->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead class="table-light">
                            <tr>
                                <th width="15%">Tanggal</th>
                                <th width="20%">Keterangan</th>
                                <th width="15%" class="text-center">Masuk</th>
                                <th width="15%" class="text-center">Keluar</th>
                                <th width="20%">Catatan</th>
                                <th width="15%" class="text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stockCard as $entry)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($entry->date)->format('d/m/Y') }}</td>
                                    <td>{{ $entry->description }}</td>
                                    <td class="text-center">
                                        @if ($entry->type === 'in')
                                            {{ number_format($entry->quantity, 0) }}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($entry->type === 'out')
                                            {{ number_format($entry->quantity, 0) }}
                                        @endif
                                    </td>
                                    <td>{{ $entry->note }}</td>
                                    <td class="text-center">{{ number_format($entry->stock, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info mb-0">
                    Tidak ada data kartu stok untuk item ini dalam rentang tanggal yang dipilih.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
