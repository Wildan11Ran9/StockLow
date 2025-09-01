{{-- resources/views/reports/pdf/weekly.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Mingguan - {{ $start_date->format('d/m/Y') }} s/d {{ $end_date->format('d/m/Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
            font-weight: bold;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .period {
            background-color: #f8f9fa;
            padding: 10px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .summary-box {
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .summary-item {
            display: inline-block;
            margin-right: 30px;
            text-align: center;
            min-width: 120px;
        }
        
        .summary-number {
            font-size: 24px;
            font-weight: bold;
            color: #1976d2;
        }
        
        .summary-label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
        }
        
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        
        .section-title {
            background-color: #2196f3;
            color: white;
            padding: 12px;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        
        td {
            font-size: 11px;
        }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-success { color: #28a745; }
        .text-danger { color: #dc3545; }
        .text-info { color: #17a2b8; }
        .text-warning { color: #ffc107; }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9px;
            border-radius: 3px;
            color: white;
        }
        
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #dc3545; }
        .badge-info { background-color: #17a2b8; }
        .badge-secondary { background-color: #6c757d; }
        
        .daily-summary {
            margin-bottom: 25px;
        }
        
        .daily-summary table th {
            background-color: #e8f5e8;
        }
        
        .no-data {
            text-align: center;
            padding: 30px;
            color: #666;
            font-style: italic;
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN MINGGUAN INVENTARIS</h1>
        <p>Sistem Pelayanan Makanan Bergizi Gratis</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>
    
    <div class="period">
        PERIODE: {{ $start_date->format('d F Y') }} - {{ $end_date->format('d F Y') }}
        ({{ $start_date->diffInDays($end_date) + 1 }} hari)
    </div>
    
    <!-- Summary -->
    <div class="summary-box">
        <div class="summary-item">
            <div class="summary-number">{{ $transactions->where('type', 'in')->count() }}</div>
            <div class="summary-label">Transaksi Masuk</div>
        </div>
        <div class="summary-item">
            <div class="summary-number">{{ $transactions->where('type', 'out')->count() }}</div>
            <div class="summary-label">Transaksi Keluar</div>
        </div>
        <div class="summary-item">
            <div class="summary-number">{{ $menus->count() }}</div>
            <div class="summary-label">Menu Dibuat</div>
        </div>
        <div class="summary-item">
            <div class="summary-number">{{ $transactions->count() }}</div>
            <div class="summary-label">Total Transaksi</div>
        </div>
    </div>
    
    <!-- Daily Summary -->
    <div class="section daily-summary">
        <div class="section-title">RINGKASAN HARIAN</div>
        <table>
            <thead>
                <tr>
                    <th width="20%">Tanggal</th>
                    <th width="15%">Hari</th>
                    <th width="15%" class="text-center">Masuk</th>
                    <th width="15%" class="text-center">Keluar</th>
                    <th width="15%" class="text-center">Total</th>
                    <th width="20%" class="text-center">Menu</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $current = $start_date->copy();
                    $totalIn = 0;
                    $totalOut = 0;
                    $totalMenus = 0;
                @endphp
                
                @while($current <= $end_date)
                    @php
                        $dayTransactions = $transactions->where('transaction_date', $current->format('Y-m-d'));
                        $dayIn = $dayTransactions->where('type', 'in')->count();
                        $dayOut = $dayTransactions->where('type', 'out')->count();
                        $dayMenus = $menus->where('menu_date', $current->format('Y-m-d'))->count();
                        
                        $totalIn += $dayIn;
                        $totalOut += $dayOut;
                        $totalMenus += $dayMenus;
                    @endphp
                    
                    <tr>
                        <td><strong>{{ $current->format('d/m/Y') }}</strong></td>
                        <td>{{ $current->isoFormat('dddd') }}</td>
                        <td class="text-center">{{ $dayIn > 0 ? $dayIn : '-' }}</td>
                        <td class="text-center">{{ $dayOut > 0 ? $dayOut : '-' }}</td>
                        <td class="text-center"><strong>{{ $dayIn + $dayOut }}</strong></td>
                        <td class="text-center">{{ $dayMenus > 0 ? $dayMenus : '-' }}</td>
                    </tr>
                    
                    @php $current->addDay(); @endphp
                @endwhile
                
                <tr style="background-color: #f8f9fa; font-weight: bold;">
                    <td colspan="2" class="text-right">TOTAL:</td>
                    <td class="text-center">{{ $totalIn }}</td>
                    <td class="text-center">{{ $totalOut }}</td>
                    <td class="text-center">{{ $totalIn + $totalOut }}</td>
                    <td class="text-center">{{ $totalMenus }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <!-- All Transactions -->
    <div class="section page-break">
        <div class="section-title">SEMUA TRANSAKSI ({{ $transactions->count() }})</div>
        @if($transactions->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th width="12%">Tanggal</th>
                        <th width="25%">Nama Barang</th>
                        <th width="12%">Kategori</th>
                        <th width="8%">Jenis</th>
                        <th width="12%">Jumlah</th>
                        <th width="15%">User</th>
                        <th width="16%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions->sortBy('transaction_date') as $transaction)
                    <tr>
                        <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                        <td><strong>{{ $transaction->item->name }}</strong></td>
                        <td>{{ $transaction->item->category->name }}</td>
                        <td class="text-center">
                            @if($transaction->type === 'in')
                                <span class="badge badge-success">Masuk</span>
                            @else
                                <span class="badge badge-danger">Keluar</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <strong>{{ number_format($transaction->quantity, 2) }}</strong>
                            {{ $transaction->item->unit }}
                        </td>
                        <td>{{ $transaction->user->name }}</td>
                        <td>{{ $transaction->notes ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-data">Tidak ada transaksi dalam periode ini</div>
        @endif
    </div>
    
    <!-- Menus -->
    <div class="section">
        <div class="section-title">MENU DALAM PERIODE ({{ $menus->count() }})</div>
        @if($menus->count() > 0)
            @foreach($menus->sortBy('menu_date') as $menu)
            <div style="margin-bottom: 25px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; page-break-inside: avoid;">
                <div style="margin-bottom: 10px;">
                    <h4 style="margin: 0; color: #333;">{{ $menu->name }}</h4>
                    <p style="margin: 5px 0; color: #666; font-size: 11px;">
                        <strong>Tanggal:</strong> {{ $menu->menu_date->format('d F Y') }} | 
                        <strong>Dibuat oleh:</strong> {{ $menu->creator->name }}
                    </p>
                    @if($menu->description)
                        <p style="margin: 5px 0; font-style: italic;">{{ $menu->description }}</p>
                    @endif
                </div>
                
                <table style="margin-bottom: 10px;">
                    <thead>
                        <tr>
                            <th width="50%">Bahan</th>
                            <th width="20%">Kategori</th>
                            <th width="15%" class="text-center">Jumlah</th>
                            <th width="15%" class="text-right">Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalCost = 0; @endphp
                        @foreach($menu->menuItems as $menuItem)
                        @php 
                            $itemCost = $menuItem->quantity_used * $menuItem->item->price;
                            $totalCost += $itemCost;
                        @endphp
                        <tr>
                            <td>{{ $menuItem->item->name }}</td>
                            <td>{{ $menuItem->item->category->name }}</td>
                            <td class="text-center">{{ number_format($menuItem->quantity_used, 2) }} {{ $menuItem->item->unit }}</td>
                            <td class="text-right">Rp {{ number_format($itemCost, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr style="background-color: #f8f9fa; font-weight: bold;">
                            <td colspan="3" class="text-right">TOTAL ESTIMASI BIAYA:</td>
                            <td class="text-right">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @endforeach
        @else
            <div class="no-data">Tidak ada menu dalam periode ini</div>
        @endif
    </div>
    
    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem Inventaris Makanan Bergizi</p>
        <p>{{ config('app.name') }} - {{ \Carbon\Carbon::now()->format('Y') }}</p>
    </div>
</body>
</html>