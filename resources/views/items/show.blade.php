{{-- resources/views/items/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title mb-0">
                    <i class="bi bi-eye me-2"></i>
                    Detail Barang
                </h1>
                <p class="mb-0">{{ $item->name }}</p>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    @if(Auth::user()->isAdmin())
                    <a href="{{ route('items.edit', $item) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    @endif
                    <a href="{{ route('items.stock-card', $item) }}" class="btn btn-info">
                        <i class="bi bi-card-list me-1"></i> Kartu Stok
                    </a>
                    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row g-4">
        <!-- Item Info -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Informasi Barang
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Nama:</th>
                            <td><strong>{{ $item->name }}</strong></td>
                        </tr>
                        <tr>
                            <th>Kategori:</th>
                            <td>
                                <span class="badge bg-primary">{{ $item->category->name }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Satuan:</th>
                            <td>{{ $item->unit }}</td>
                        </tr>
                        <tr>
                            <th>Harga:</th>
                            <td><strong>Rp {{ number_format($item->price, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <th>Stok Awal:</th>
                            <td>{{ number_format($item->initial_stock, 0) }} {{ $item->unit }}</td>
                        </tr>
                        <tr>
                            <th>Stok Saat Ini:</th>
                            <td>
                                <span class="badge fs-6 {{ $currentStock < 10 ? 'bg-danger' : ($currentStock < 50 ? 'bg-warning text-dark' : 'bg-success') }}">
                                    {{ number_format($currentStock, 2) }} {{ $item->unit }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Deskripsi:</th>
                            <td>{{ $item->description ?: 'Tidak ada deskripsi' }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat:</th>
                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Diupdate:</th>
                            <td>{{ $item->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-4">
                <div class="card-header bg-white">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-lightning me-2"></i>
                        Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('transactions.create', ['item' => $item->id, 'type' => 'in']) }}" class="btn btn-success">
                            <i class="bi bi-arrow-down-circle me-2"></i>
                            Tambah Stok
                        </a>
                        @endif
                        
                        <a href="{{ route('transactions.create', ['item' => $item->id, 'type' => 'out']) }}" class="btn btn-danger">
                            <i class="bi bi-arrow-up-circle me-2"></i>
                            Kurangi Stok
                        </a>
                        
                        <a href="{{ route('items.stock-card', $item) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-card-list me-2"></i>
                            Lihat Kartu Stok
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Transactions -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-clock-history me-2"></i>
                            5 Transaksi Terakhir
                        </h5>
                        <a href="{{ route('items.stock-card', $item) }}" class="btn btn-outline-primary btn-sm">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($stockCard->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jenis</th>
                                        <th>Jumlah</th>
                                        <th>Keterangan</th>
                                        <th>User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stockCard->take(5) as $transaction)
                                    <tr>
                                        <td>
                                            <strong>{{ $transaction->transaction_date->format('d/m/Y') }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $transaction->created_at->format('H:i') }}</small>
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
                                            {{ $item->unit }}
                                        </td>
                                        <td>
                                            <small>{{ Str::limit($transaction->notes ?: 'Tidak ada keterangan', 30) }}</small>
                                        </td>
                                        <td>
                                            <small>{{ $transaction->user->name }}</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-clock-history fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Belum ada transaksi untuk barang ini</p>
                        </div>
                    @endif
                </div>
            </div>

            @if($currentStock < 10)
            <!-- Low Stock Warning -->
            <div class="alert alert-danger mt-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                    <div>
                        <h6 class="alert-heading mb-1">Peringatan Stok Menipis!</h6>
                        <p class="mb-0">Stok barang ini sudah sangat sedikit ({{ number_format($currentStock, 2) }} {{ $item->unit }}). Segera lakukan pengadaan barang.</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection