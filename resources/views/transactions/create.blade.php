{{-- resources/views/transactions/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title mb-0">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tambah Transaksi
                </h1>
                <p class="mb-0">Catat barang masuk atau keluar</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-arrow-left-right me-2 text-primary"></i>
                        Detail Transaksi
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
                        @csrf
                        
                        <div class="row g-3">
                            <!-- Transaction Type -->
                            <div class="col-12">
                                <label class="form-label">Jenis Transaksi <span class="text-danger">*</span></label>
                                <div class="row">
                                    @if(Auth::user()->isAdmin())
                                    <div class="col-md-6">
                                        <div class="form-check form-check-card">
                                            <input class="form-check-input" type="radio" name="type" id="type_in" value="in" {{ old('type') == 'in' ? 'checked' : '' }}>
                                            <label class="form-check-label card h-100" for="type_in">
                                                <div class="card-body text-center">
                                                    <i class="bi bi-arrow-down-circle text-success fs-1"></i>
                                                    <h6 class="mt-2 mb-0">Barang Masuk</h6>
                                                    <small class="text-muted">Penambahan stok</small>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="col-md-6">
                                        <div class="form-check form-check-card">
                                            <input class="form-check-input" type="radio" name="type" id="type_out" value="out" {{ old('type') == 'out' || !Auth::user()->isAdmin() ? 'checked' : '' }}>
                                            <label class="form-check-label card h-100" for="type_out">
                                                <div class="card-body text-center">
                                                    <i class="bi bi-arrow-up-circle text-danger fs-1"></i>
                                                    <h6 class="mt-2 mb-0">Barang Keluar</h6>
                                                    <small class="text-muted">Penggunaan stok</small>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @error('type')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Item Selection -->
                            <div class="col-md-8">
                                <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                                <select name="item_id" class="form-select @error('item_id') is-invalid @enderror" id="itemSelect">
                                    <option value="">Pilih Barang</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" 
                                                data-unit="{{ $item->unit }}"
                                                data-stock="{{ $item->getCurrentStock() }}"
                                                {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }} ({{ $item->category->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('item_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="stockInfo" class="form-text mt-2" style="display: none;">
                                    <i class="bi bi-info-circle"></i>
                                    Stok tersedia: <span id="currentStock">0</span> <span id="stockUnit"></span>
                                </div>
                            </div>
                            
                            <!-- Quantity -->
                            <div class="col-md-4">
                                <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" 
                                           class="form-control @error('quantity') is-invalid @enderror" 
                                           name="quantity" 
                                           value="{{ old('quantity') }}"
                                           min="0.01"
                                           step="0.01"
                                           placeholder="0"
                                           id="quantityInput">
                                    <span class="input-group-text" id="unitDisplay">-</span>
                                </div>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Transaction Date -->
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control @error('transaction_date') is-invalid @enderror" 
                                       name="transaction_date" 
                                       value="{{ old('transaction_date', date('Y-m-d')) }}">
                                @error('transaction_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Expired Date (for incoming items only) -->
                            <div class="col-md-6" id="expiredDateField" style="display: none;">
                                <label class="form-label">Tanggal Kadaluarsa</label>
                                <input type="date" 
                                       class="form-control @error('expired_date') is-invalid @enderror" 
                                       name="expired_date" 
                                       value="{{ old('expired_date') }}">
                                @error('expired_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Kosongkan jika tidak ada tanggal kadaluarsa</div>
                            </div>
                            
                            <!-- Notes -->
                            <div class="col-12">
                                <label class="form-label">Keterangan</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          name="notes" 
                                          rows="3"
                                          placeholder="Keterangan tambahan (opsional)">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg me-1"></i>
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>
                                Simpan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Handle transaction type change
    $('input[name="type"]').change(function() {
        const type = $(this).val();
        if (type === 'in') {
            $('#expiredDateField').show();
        } else {
            $('#expiredDateField').hide();
            $('input[name="expired_date"]').val('');
        }
    });
    
    // Handle item selection
    $('#itemSelect').change(function() {
        const option = $(this).find('option:selected');
        const unit = option.data('unit');
        const stock = option.data('stock');
        
        if (unit) {
            $('#unitDisplay').text(unit);
            $('#stockUnit').text(unit);
            $('#currentStock').text(stock);
            $('#stockInfo').show();
        } else {
            $('#unitDisplay').text('-');
            $('#stockInfo').hide();
        }
    });
    
    // Validate stock on form submit
    $('#transactionForm').submit(function(e) {
        const type = $('input[name="type"]:checked').val();
        const quantity = parseFloat($('#quantityInput').val()) || 0;
        const currentStock = parseFloat($('#currentStock').text()) || 0;
        
        if (type === 'out' && quantity > currentStock) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Stok Tidak Mencukupi',
                text: `Jumlah yang dikeluarkan (${quantity}) melebihi stok tersedia (${currentStock})`
            });
            return false;
        }
    });
    
    // Initialize on page load
    $('input[name="type"]:checked').trigger('change');
    $('#itemSelect').trigger('change');
});
</script>

<style>
.form-check-card .form-check-input {
    position: absolute;
    opacity: 0;
}

.form-check-card .card {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid #e5e7eb;
}

.form-check-card .form-check-input:checked + .card {
    border-color: #4f46e5;
    background-color: rgba(79, 70, 229, 0.05);
}

.form-check-card .card:hover {
    border-color: #4f46e5;
    transform: translateY(-2px);
}
</style>
@endpush