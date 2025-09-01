{{-- resources/views/categories/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title mb-0">
                    <i class="bi bi-eye me-2"></i>
                    Detail Kategori
                </h1>
                <p class="mb-0">{{ $category->name }}</p>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <!-- Category Info -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Informasi Kategori
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Nama:</th>
                            <td>{{ $category->name }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi:</th>
                            <td>{{ $category->description ?: 'Tidak ada deskripsi' }}</td>
                        </tr>
                        <tr>
                            <th>Total Barang:</th>
                            <td>
                                <span class="badge bg-primary fs-6">{{ $category->items->count() }} items</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Dibuat:</th>
                            <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Diupdate:</th>
                            <td>{{ $category->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Items in Category -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-box-seam me-2"></i>
                        Barang dalam Kategori ({{ $category->items->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    @if($category->items->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th>Stok Awal</th>
                                        <th>Stok Saat Ini</th>
                                        <th>Satuan</th>
                                        <th>Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($category->items as $item)
                                    @php $currentStock = $item->getCurrentStock(); @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $item->name }}</strong>
                                            @if($item->description)
                                                <br><small class="text-muted">{{ Str::limit($item->description, 30) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ number_format($item->initial_stock, 0) }}</td>
                                        <td>
                                            <span class="badge {{ $currentStock < 10 ? 'bg-danger' : ($currentStock < 50 ? 'bg-warning text-dark' : 'bg-success') }}">
                                                {{ number_format($currentStock, 2) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->unit }}</td>
                                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('items.show', $item) }}" class="btn btn-outline-info" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('items.stock-card', $item) }}" class="btn btn-outline-secondary" title="Kartu Stok">
                                                    <i class="bi bi-card-list"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-box fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Belum ada barang dalam kategori ini</p>
                            <a href="{{ route('items.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection