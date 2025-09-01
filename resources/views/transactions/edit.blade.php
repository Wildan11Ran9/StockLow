{{-- resources/views/transactions/edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit Transaksi
                </h1>
                <p class="mb-0 mt-2">Ubah data transaksi {{ $transaction->type == 'in' ? 'barang masuk' : 'barang keluar' }}</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-form me-2"></i>
                    Form Edit Transaksi
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Item Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="item_id" class="form-label">
                                <i class="bi bi-box-seam me-1"></i>
                                Pilih Barang <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('item_id') is-invalid @enderror" 
                                    id="item_id" name="item_id" required onchange="updateItemInfo()">
                                <option value="">-- Pilih Barang --</option>
                                @foreach($items->groupBy('category.name') as $categoryName => $categoryItems)
                                    <optgroup label="{{ $categoryName }}">
                                        @foreach($categoryItems as $item)
                                            <option value="{{ $item->id }}" 
                                                    {{ $transaction->item_id == $item->id ? 'selected' : '' }}
                                                    data-unit="{{ $item->unit }}"
                                                    data-current-stock="{{ $item->getCurrentStock() }}"
                                                    data-price="{{ $item->price }}">
                                                {{ $item->name }} ({{ number_format($item->getCurrentStock(), 0, ',', '.') }} {{ $item->unit }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('item_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <!-- Item Info Display -->
                            <div id="item-info" class="mt-2" style="display: none;">
                                <div class="alert alert-info py-2">
                                    <small>
                                        <strong>Stok Saat Ini:</strong> <span id="current-stock">-</span> <span id="item-unit">-</span><br>
                                        <strong>Harga:</strong> Rp <span id="item-price">-</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Transaction Type -->
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">
                                <i class="bi bi-arrow-left-right me-1"></i>
                                Jenis Transaksi <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required onchange="toggleExpiredDate()">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="in" {{ $transaction->type == 'in' ? 'selected' : '' }}>
                                    <i class="bi bi-arrow-down-circle"></i> Barang Masuk
                                </option>
                                <option value="out" {{ $transaction->type == 'out' ? 'selected' : '' }}>
                                    <i class="bi bi-arrow-up-circle"></i> Barang Keluar
                                </option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Quantity -->
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">
                                <i class="bi bi-123 me-1"></i>
                                Jumlah <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" min="1" 
                                       class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" 
                                       value="{{ old('quantity', intval($transaction->quantity)) }}" 
                                       placeholder="0" required>
                                <span class="input-group-text" id="quantity-unit">Unit</span>
                            </div>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Transaction Date -->
                        <div class="col-md-6 mb-3">
                            <label for="transaction_date" class="form-label">
                                <i class="bi bi-calendar me-1"></i>
                                Tanggal Transaksi <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   class="form-control @error('transaction_date') is-invalid @enderror" 
                                   id="transaction_date" name="transaction_date" 
                                   value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}" 
                                   max="{{ now()->format('Y-m-d') }}" required>
                            @error('transaction_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Expired Date (for incoming items) -->
                    <div class="row" id="expired-date-row" style="display: {{ $transaction->type == 'in' ? 'block' : 'none' }};">
                        <div class="col-md-6 mb-3">
                            <label for="expired_date" class="form-label">
                                <i class="bi bi-calendar-x me-1"></i>
                                Tanggal Kadaluarsa <small class="text-muted">(opsional)</small>
                            </label>
                            <input type="date" 
                                   class="form-control @error('expired_date') is-invalid @enderror" 
                                   id="expired_date" name="expired_date" 
                                   value="{{ old('expired_date', $transaction->expired_date?->format('Y-m-d')) }}" 
                                   min="{{ now()->addDay()->format('Y-m-d') }}">
                            @error('expired_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Kosongkan jika barang tidak memiliki tanggal kadaluarsa
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notes -->
                    <div class="row">
                        <div class="col-12 mb-4">
                            <label for="notes" class="form-label">
                                <i class="bi bi-sticky me-1"></i>
                                Catatan <small class="text-muted">(opsional)</small>
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Tambahkan catatan atau keterangan tambahan...">{{ old('notes', $transaction->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Maksimal 500 karakter
                            </div>
                        </div>
                    </div>
                    
                    <!-- Warning for Stock -->
                    <div id="stock-warning" class="alert alert-warning" style="display: none;">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong> <span id="warning-text"></span>
                    </div>
                    
                    <!-- Submit Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-2"></i>
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Update Transaksi
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Info -->
<div class="row justify-content-center mt-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informasi Transaksi
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>ID Transaksi:</strong></td>
                                <td>#{{ $transaction->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Dibuat Oleh:</strong></td>
                                <td>{{ $transaction->user->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Dibuat Pada:</strong></td>
                                <td>{{ $transaction->created_at->format('d F Y, H:i') }} WIB</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Terakhir Diubah:</strong></td>
                                <td>{{ $transaction->updated_at->format('d F Y, H:i') }} WIB</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $transaction->type == 'in' ? 'success' : 'danger' }}">
                                        {{ $transaction->type == 'in' ? 'Barang Masuk' : 'Barang Keluar' }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize form with current transaction data
    updateItemInfo();
    toggleExpiredDate();
    
    // Force integer input on quantity field
    const quantityInput = document.getElementById('quantity');
    
    // Prevent decimal input
    quantityInput.addEventListener('keydown', function(e) {
        // Allow backspace, delete, tab, escape, enter
        if ([46, 8, 9, 27, 13].indexOf(e.keyCode) !== -1 ||
            // Allow Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            (e.keyCode === 65 && e.ctrlKey === true) ||
            (e.keyCode === 67 && e.ctrlKey === true) ||
            (e.keyCode === 86 && e.ctrlKey === true) ||
            (e.keyCode === 88 && e.ctrlKey === true) ||
            // Allow home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)) {
            return;
        }
        // Ensure that it is a number and stop the keypress
        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
            e.preventDefault();
        }
        // Prevent decimal point
        if (e.keyCode === 190 || e.keyCode === 110) {
            e.preventDefault();
        }
    });
    
    // Remove any decimal input on paste
    quantityInput.addEventListener('paste', function(e) {
        setTimeout(function() {
            quantityInput.value = parseInt(quantityInput.value) || '';
        }, 1);
    });
    
    // Convert to integer on input
    quantityInput.addEventListener('input', function(e) {
        this.value = parseInt(this.value) || '';
    });
});

function updateItemInfo() {
    const itemSelect = document.getElementById('item_id');
    const selectedOption = itemSelect.options[itemSelect.selectedIndex];
    const itemInfo = document.getElementById('item-info');
    const quantityUnit = document.getElementById('quantity-unit');
    
    if (selectedOption.value) {
        const unit = selectedOption.dataset.unit;
        const currentStock = selectedOption.dataset.currentStock;
        const price = selectedOption.dataset.price;
        
        // Update unit display
        quantityUnit.textContent = unit;
        document.getElementById('item-unit').textContent = unit;
        
        // Update item info - display as integers
        document.getElementById('current-stock').textContent = Math.floor(parseFloat(currentStock)).toLocaleString('id-ID');
        document.getElementById('item-price').textContent = parseFloat(price).toLocaleString('id-ID');
        
        itemInfo.style.display = 'block';
        
        // Check stock warning
        checkStockWarning();
    } else {
        itemInfo.style.display = 'none';
        quantityUnit.textContent = 'Unit';
        hideStockWarning();
    }
}

function toggleExpiredDate() {
    const typeSelect = document.getElementById('type');
    const expiredDateRow = document.getElementById('expired-date-row');
    const expiredDateInput = document.getElementById('expired_date');
    
    if (typeSelect.value === 'in') {
        expiredDateRow.style.display = 'block';
    } else {
        expiredDateRow.style.display = 'none';
        expiredDateInput.value = '';
    }
    
    checkStockWarning();
}

function checkStockWarning() {
    const itemSelect = document.getElementById('item_id');
    const typeSelect = document.getElementById('type');
    const quantityInput = document.getElementById('quantity');
    const selectedOption = itemSelect.options[itemSelect.selectedIndex];
    
    if (!selectedOption.value || !typeSelect.value || !quantityInput.value) {
        hideStockWarning();
        return;
    }
    
    if (typeSelect.value === 'out') {
        const currentStock = Math.floor(parseFloat(selectedOption.dataset.currentStock));
        const requestedQuantity = parseInt(quantityInput.value);
        const unit = selectedOption.dataset.unit;
        
        // Add back the original transaction quantity if it's the same item
        let availableStock = currentStock;
        @if($transaction->type == 'out' && $transaction->item_id)
            if (selectedOption.value == {{ $transaction->item_id }}) {
                availableStock += {{ intval($transaction->quantity) }};
            }
        @endif
        
        if (requestedQuantity > availableStock) {
            showStockWarning(
                `Jumlah yang diminta (${requestedQuantity.toLocaleString('id-ID')} ${unit}) melebihi stok yang tersedia (${availableStock.toLocaleString('id-ID')} ${unit}).`
            );
        } else if (requestedQuantity > currentStock * 0.8) {
            showStockWarning(
                `Peringatan: Transaksi ini akan menggunakan lebih dari 80% stok yang tersedia.`,
                'warning'
            );
        } else {
            hideStockWarning();
        }
    } else {
        hideStockWarning();
    }
}

function showStockWarning(message, type = 'danger') {
    const warning = document.getElementById('stock-warning');
    const warningText = document.getElementById('warning-text');
    
    warning.className = `alert alert-${type}`;
    warningText.textContent = message;
    warning.style.display = 'block';
}

function hideStockWarning() {
    const warning = document.getElementById('stock-warning');
    warning.style.display = 'none';
}

// Event listeners
document.getElementById('quantity').addEventListener('input', checkStockWarning);
document.getElementById('type').addEventListener('change', function() {
    toggleExpiredDate();
    checkStockWarning();
});

// Form validation before submit
document.querySelector('form').addEventListener('submit', function(e) {
    const typeSelect = document.getElementById('type');
    const itemSelect = document.getElementById('item_id');
    const quantityInput = document.getElementById('quantity');
    
    if (typeSelect.value === 'out' && itemSelect.value && quantityInput.value) {
        const selectedOption = itemSelect.options[itemSelect.selectedIndex];
        const currentStock = Math.floor(parseFloat(selectedOption.dataset.currentStock));
        const requestedQuantity = parseInt(quantityInput.value);
        
        // Add back the original transaction quantity if it's the same item
        let availableStock = currentStock;
        @if($transaction->type == 'out' && $transaction->item_id)
            if (itemSelect.value == {{ $transaction->item_id }}) {
                availableStock += {{ intval($transaction->quantity) }};
            }
        @endif
        
        if (requestedQuantity > availableStock) {
            e.preventDefault();
            Swal.fire({
                title: 'Stok Tidak Mencukupi!',
                text: `Stok yang tersedia hanya ${availableStock.toLocaleString('id-ID')} ${selectedOption.dataset.unit}`,
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return false;
        }
    }
});
</script>
@endpush