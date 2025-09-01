{{-- resources/views/reports/pdf/daily.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Harian - {{ $date->format('d/m/Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            font-size: 11px;
        }
        th {
            background-color: #f2f2f2;
        }
        .signature {
            margin-top: 50px;
            width: 100%;
        }
        .signature td {
            border: none;
            text-align: center;
            padding-top: 50px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('logo.png') }}" alt="Logo" style="width:60px;height:auto;">
        <h2>Daftar Belanja / Inventaris Harian</h2>
        <p>Tanggal: {{ $date->format('d/m/Y') }}</p>
    </div>

    <table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Item Barang</th>
            <th>Jumlah Barang</th>
            <th>Satuan</th>
            <th>Harga Barang</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions_in as $t)
        <tr>
            <td>{{ $t->created_at->format('d/m/Y') }}</td>
            <td style="text-align:left;">{{ $t->item->name }}</td>
            <td>{{ number_format($t->quantity, 0, ',', '.') }}</td>
            <td>{{ $t->item->unit }}</td>
            <td style="text-align:right;">Rp {{ number_format($t->price, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>


    <table class="signature">
        <tr>
            <td>Mengetahui<br><br>Kepala SPPG<br><br><br><u>ADI TEGUH SANTOSO S.T</u></td>
            <td>Akuntan<br><br><br><br><u>ISMAIL SALEH S.Tr.Ak</u></td>
        </tr>
    </table>
</body>
</html>
