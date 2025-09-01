{{-- resources/views/transactions/quick-in.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Quick In - Barang Masuk Cepat
                </h1>
                <p class="mb-0">Input barang masuk dengan cepat</p>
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
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-arrow-down-circle me-2"></i>
                        Form Barang Masuk Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('transactions.store') }}" method="POST" id="quickInForm">
                        @csrf
                        <input type="hidden" name="type" value="in">
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                                <select name="item_id" class="form-select @error('item_id') is-invalid @enderror" id="itemSelect">
                                    <option value="">Pilih Barang</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" 
                                                data-unit="{{ $item->unit }}"
                                                data-stock="{{ $item->getCurrentStock() }}">
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('item_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Stok saat ini: <span id="currentStock">-</span> <span id="stockUnit"></span>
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
                                           step="1"
                                           placeholder="0">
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
                                <label class="form-label">Kadaluarsa</label>
                                <input type="date" 
                                       class="form-control @error('expired_date') is-invalid @enderror" 
                                       name="expired_date" 
                                       value="{{ old('expired_date') }}">
                                @error('expired_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Keterangan</label>
                                <input type="text" 
                                       class="form-control @error('notes') is-invalid @enderror" 
                                       name="notes" 
                                       value="{{ old('notes') }}"
                                       placeholder="Keterangan (opsional)">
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
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-lg me-1"></i>
                                    Simpan Barang Masuk
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Recent Quick Entries -->
            <div class="card mt-4">
                <div class="card-header bg-white">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        5 Entry Terakhir Hari Ini
                    </h6>
                </div>
                <div class="card-body">
                    @php 
                        $todayTransactions = \App\Models\Transaction::with(['item.category', 'user'])
                            ->where('type', 'in')
                            ->whereDate('created_at', today())
                            ->latest()
                            ->take(5)
                            ->get();
                    @endphp
                    
                    @if($todayTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todayTransactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->created_at->format('H:i') }}</td>
                                        <td>{{ $transaction->item->name }}</td>
                                        <td>{{ number_format($transaction->quantity, 0) }} {{ $transaction->item->unit }}</td>
                                        <td>{{ $transaction->user->name }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">Belum ada transaksi masuk hari ini</p>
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
    $('#itemSelect').change(function() {
        const option = $(this).find('option:selected');
        const unit = option.data('unit');
        const stock = option.data('stock');
        
        if (unit) {
            $('#unitDisplay').text(unit);
            $('#stockUnit').text(unit);
            // Format stock as integer
            $('#currentStock').text(Math.floor(stock));
        } else {
            $('#unitDisplay').text('-');
            $('#stockUnit').text('');
            $('#currentStock').text('-');
        }
    });
});

function clearForm() {
    document.getElementById('quickInForm').reset();
    $('#unitDisplay').text('-');
    $('#stockUnit').text('');
    $('#currentStock').text('-');
}
</script>
@endpush