{{-- resources/views/transactions/quick-out.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Quick Out - Barang Keluar Cepat
                </h1>
                <p class="mb-0">Input barang keluar dengan cepat</p>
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
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-arrow-up-circle me-2"></i>
                        Form Barang Keluar Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('transactions.store') }}" method="POST" id="quickOutForm">
                        @csrf
                        <input type="hidden" name="type" value="out">
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                                <select name="item_id" class="form-select @error('item_id') is-invalid @enderror" id="itemSelect">
                                    <option value="">Pilih Barang</option>
                                    @foreach($items as $item)
                                        @php $currentStock = $item->getCurrentStock(); @endphp
                                        @if($currentStock > 0)
                                        <option value="{{ $item->id }}" 
                                                data-unit="{{ $item->unit }}"
                                                data-stock="{{ intval($currentStock) }}">
                                            {{ $item->name }} (Stok: {{ number_format($currentStock, 0, ',', '.') }})
                                        </option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('item_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <span class="text-warning">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        Stok tersedia: <span id="currentStock">-</span> <span id="stockUnit"></span>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" 
                                           class="form-control @error('quantity') is-invalid @enderror" 
                                           name="quantity" 
                                           value="{{ old('quantity') }}"
                                           min="1"
                                           placeholder="0"
                                           id="quantityInput">
                                    <span class="input-group-text" id="unitDisplay">-</span>
                                </div>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control @error('transaction_date') is-invalid @enderror" 
                                       name="transaction_date" 
                                       value="{{ old('transaction_date', date('Y-m-d')) }}">
                                @error('transaction_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">Keperluan</label>
                                <select name="usage_type" class="form-select" id="usageType">
                                    <option value="">Pilih Keperluan</option>
                                    <option value="cooking">Memasak</option>
                                    <option value="distribution">Distribusi</option>
                                    <option value="waste">Rusak/Kadaluarsa</option>
                                    <option value="other">Lainnya</option>
                                </select>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Keterangan</label>
                                <input type="text" 
                                       class="form-control @error('notes') is-invalid @enderror" 
                                       name="notes" 
                                       value="{{ old('notes') }}"
                                       placeholder="Keterangan penggunaan (opsional)"
                                       id="notesInput">
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <hr class="my-3">
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="button" class="btn btn-outline-info" onclick="clearForm()">
                                    <i class="bi bi-arrow-clockwise me-1"></i>
                                    Reset Form
                                </button>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-danger" id="submitBtn">
                                    <i class="bi bi-check-lg me-1"></i>
                                    Simpan Barang Keluar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Stock Alert -->
            <div class="card mt-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Peringatan Stok Rendah
                    </h6>
                </div>
                <div class="card-body">
                    @php 
                        $lowStockItems = $items->filter(function($item) {
                            return $item->getCurrentStock() < 10 && $item->getCurrentStock() > 0;
                        });
                    @endphp
                    
                    @if($lowStockItems->count() > 0)
                        <div class="row g-2">
                            @foreach($lowStockItems as $item)
                            <div class="col-md-4">
                                <div class="alert alert-warning py-2 mb-0">
                                    <strong>{{ $item->name }}</strong><br>
                                    <small>Stok: {{ number_format($item->getCurrentStock(), 0, ',', '.') }} {{ $item->unit }}</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Semua stok barang dalam kondisi aman</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Force integer input on quantity field
    $('#quantityInput').on('keydown', function(e) {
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
    $('#quantityInput').on('paste', function(e) {
        setTimeout(function() {
            $('#quantityInput').val(parseInt($('#quantityInput').val()) || '');
        }, 1);
    });
    
    // Convert to integer on input
    $('#quantityInput').on('input', function() {
        this.value = parseInt(this.value) || '';
    });

    // Handle item selection
    $('#itemSelect').change(function() {
        const option = $(this).find('option:selected');
        const unit = option.data('unit');
        const stock = parseInt(option.data('stock')) || 0;
        
        if (unit) {
            $('#unitDisplay').text(unit);
            $('#stockUnit').text(unit);
            $('#currentStock').text(stock.toLocaleString('id-ID'));
            
            if (stock > 0) {
                $('#quantityInput').attr('max', stock).prop('disabled', false);
                $('#submitBtn').prop('disabled', false);
            } else {
                $('#quantityInput').prop('disabled', true);
                $('#submitBtn').prop('disabled', true);
            }
        } else {
            $('#unitDisplay').text('-');
            $('#stockUnit').text('');
            $('#currentStock').text('-');
            $('#quantityInput').prop('disabled', true);
            $('#submitBtn').prop('disabled', true);
        }
    });
    
    // Auto-fill notes based on usage type
    $('#usageType').change(function() {
        const usageType = $(this).val();
        const usageMap = {
            'cooking': 'Digunakan untuk memasak',
            'distribution': 'Distribusi ke penerima manfaat',
            'waste': 'Barang rusak/kadaluarsa',
            'other': ''
        };
        
        if (usageMap[usageType]) {
            $('#notesInput').val(usageMap[usageType]);
        }
    });
    
    // Validate quantity on input
    $('#quantityInput').on('input', function() {
        const quantity = parseInt($(this).val()) || 0;
        const maxStock = parseInt($(this).attr('max')) || 0;
        
        if (quantity > maxStock) {
            $(this).addClass('is-invalid');
            $('#submitBtn').prop('disabled', true);
        } else {
            $(this).removeClass('is-invalid');
            $('#submitBtn').prop('disabled', false);
        }
    });
    
    // Form submission validation
    $('#quickOutForm').submit(function(e) {
        const quantity = parseInt($('#quantityInput').val()) || 0;
        const currentStock = parseInt($('#currentStock').text().replace(/\./g, '')) || 0;
        
        if (quantity > currentStock) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Stok Tidak Mencukupi',
                text: `Jumlah yang dikeluarkan (${quantity.toLocaleString('id-ID')}) melebihi stok tersedia (${currentStock.toLocaleString('id-ID')})`
            });
            return false;
        }
    });
});

function clearForm() {
    document.getElementById('quickOutForm').reset();
    $('#unitDisplay').text('-');
    $('#stockUnit').text('');
    $('#currentStock').text('-');
    $('#quantityInput').prop('disabled', true);
    $('#submitBtn').prop('disabled', true);
}
</script>
@endpush