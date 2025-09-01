{{-- resources/views/reports/pdf/stock-card.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Stok - {{ $item->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.3;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #333;
            font-weight: bold;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 12px;
        }
        
        .item-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }
        
        .item-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .item-info td, .item-info th {
            padding: 5px 10px;
            border: none;
            text-align: left;
        }
        
        .item-info th {
            font-weight: bold;
            color: #333;
            width: 25%;
        }
        
        .period-info {
            background-color: #e3f2fd;
            padding: 10px 15px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        
        .summary-boxes {
            display: table;
            width: 100%;
            margin-bottom: 25px;
        }
        
        .summary-box {
            display: table-cell;
            width: 25%;
            background-color: #fff;
            border: 2px solid #ddd;
            text-align: center;
            padding: 10px;
            margin-right: 10px;
        }
        
        .summary-box:last-child {
            margin-right: 0;
        }
        
        .summary-number {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .summary-label {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
        }
        
        .current-stock { color: #17a2b8; }
        .total-in { color: #28a745; }
        .total-out { color: #dc3545; }
        .initial-stock { color: #6c757d; }
        
        .stock-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .stock-table th,
        .stock-table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
            vertical-align: top;
            font-size: 10px;
        }
        
        .stock-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
        }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-success { color: #28a745; }
        .text-danger { color: #dc3545; }
        .text-info { color: #17a2b8; }
        .text-muted { color: #6c757d; }
        
        .badge {
            display: inline-block;
            padding: 1px 5px;
            font-size: 8px;
            border-radius: 2px;
            color: white;
            font-weight: bold;
        }
        
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #dc3545; }
        .badge-info { background-color: #17a2b8; }
        
        .initial-row {
            background-color: #e3f2fd;
            font-weight: bold;
        }
        
        .running-balance {
            font-weight: bold;
            background-color: #fff3cd;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
            font-size: 14px;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>KARTU STOK BARANG</h1>
        <p>{{ $item->name }} ({{ $item->category->name }})</p>
        <p>Sistem Inventaris Makanan Bergizi Gratis</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>
    
    <!-- Item Information -->
    <div class="item-info">
        <table>
            <tr>
                <th>Nama Barang:</th>
                <td><strong>{{ $item->name }}</strong></td>
                <th>Kategori:</th>
                <td>{{ $item->category->name }}</td>
            </tr>
            <tr>
                <th>Satuan:</th>
                <td>{{ $item->unit }}</td>
                <th>Harga Satuan:</th>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Deskripsi:</th>
                <td colspan="3">{{ $item->description ?: 'Tidak ada deskripsi' }}</td>
            </tr>
        </table>
    </div>
    
    <!-- Period Information -->
    @if($startDate && $endDate)
    <div class="period-info">
        PERIODE: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
    </div>
    @endif
    
    <!-- Summary Boxes -->
    <div class="summary-boxes">
        <div class="summary-box">
            <div class="summary-number initial-stock">{{ number_format($item->initial_stock, 2) }}</div>
            <div class="summary-label">Stok Awal</div>
        </div>
        <div class="summary-box">
            <div class="summary-number total-in">+{{ number_format($stockCard->where('type', 'in')->sum('quantity'), 2) }}</div>
            <div class="summary-label">Total Masuk</div>
        </div>
        <div class="summary-box">
            <div class="summary-number total-out">-{{ number_format($stockCard->where('type', 'out')->sum('quantity'), 2) }}</div>
            <div class="summary-label">Total Keluar</div>
        </div>
        <div class="summary-box">
            <div class="summary-number current-stock">{{ number_format($currentStock, 2) }}</div>
            <div class="summary-label">Stok Saat Ini</div>
        </div>
    </div>
    
    <!-- Stock Card Table -->
    @if($stockCard->count() > 0)
        <table class="stock-table">
            <thead>
                <tr>
                    <th width="12%">Tanggal</th>
                    <th width="18%">Keterangan</th>
                    <th width="12%" class="text-center">Masuk</th>
                    <th width="12%" class="text-center">Keluar</th>
                    <th width="12%" class="text-center">Saldo</th>
                    <th width="12%">User</th>
                    <th width="22%">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @php $runningBalance = $item->initial_stock; @endphp
                
                <!-- Initial Stock Row -->
                <tr class="initial-row">
                    <td colspan="2" class="text-center"><strong>STOK AWAL</strong></td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                    <td class="text-center running-balance">
                        <strong>{{ number_format($runningBalance, 2) }}</strong>
                    </td>
                    <td>-</td>
                    <td>Stok awal barang</td>
                </tr>
                
                @foreach($stockCard as $transaction)
                @php
                    if ($transaction->type === 'in') {
                        $runningBalance += $transaction->quantity;
                    } else {
                        $runningBalance -= $transaction->quantity;
                    }
                @endphp
                <tr>
                    <td>
                        <strong>{{ $transaction->transaction_date->format('d/m/Y') }}</strong>
                        <br>
                        <span style="font-size: 8px; color: #666;">{{ $transaction->created_at->format('H:i') }}</span>
                    </td>
                    <td>
                        @if($transaction->type === 'in')
                            <span class="badge badge-success">MASUK</span>
                            @if($transaction->expired_date)
                                <br><span style="font-size: 8px;">Exp: {{ $transaction->expired_date->format('d/m/Y') }}</span>
                            @endif
                        @else
                            <span class="badge badge-danger">KELUAR</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($transaction->type === 'in')
                            <strong class="text-success">{{ number_format($transaction->quantity, 2) }}</strong>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @if($transaction->type === 'out')
                            <strong class="text-danger">{{ number_format($transaction->quantity, 2) }}</strong>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center running-balance">
                        <strong>{{ number_format($runningBalance, 2) }}</strong>
                    </td>
                    <td>{{ $transaction->user->name }}</td>
                    <td>{{ $transaction->notes ?: 'Tidak ada catatan' }}</td>
                </tr>
                @endforeach
                
                <!-- Final Balance Row -->
                <tr style="background-color: #f8f9fa; font-weight: bold; border-top: 2px solid #333;">
                    <td colspan="4" class="text-right"><strong>SALDO AKHIR:</strong></td>
                    <td class="text-center" style="background-color: #17a2b8; color: white;">
                        <strong>{{ number_format($currentStock, 2) }} {{ $item->unit }}</strong>
                    </td>
                    <td colspan="2">Per {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</td>
                </tr>
            </tbody>
        </table>
    @else
        <div class="no-data">
            Tidak ada pergerakan stok dalam periode yang dipilih
        </div>
    @endif
    
    <!-- Summary Statistics -->
    <div style="margin-top: 20px; padding: 10px; background-color: #f8f9fa; border-radius: 5px;">
        <strong>Ringkasan Pergerakan Stok:</strong><br>
        • Total transaksi: {{ $stockCard->count() }} kali<br>
        • Frekuensi masuk: {{ $stockCard->where('type', 'in')->count() }} kali<br>
        • Frekuensi keluar: {{ $stockCard->where('type', 'out')->count() }} kali<br>
        • Rata-rata per transaksi: {{ $stockCard->count() > 0 ? number_format($stockCard->avg('quantity'), 2) : 0 }} {{ $item->unit }}<br>
        
        @if($stockCard->count() > 0)
        • Periode aktif: {{ $stockCard->min('transaction_date') }} s/d {{ $stockCard->max('transaction_date') }}
        @endif
    </div>
    
    <div class="footer">
        <p>Kartu stok ini dibuat secara otomatis oleh Sistem Barang</p>
        <p>{{ config('app.name') }} - {{ \Carbon\Carbon::now()->format('Y') }}</p>
        <p><em>Data akurat per {{ \Carbon\Carbon::now()->format('d F Y, H:i') }} WIB</em></p>
    </div>
</body>
</html>