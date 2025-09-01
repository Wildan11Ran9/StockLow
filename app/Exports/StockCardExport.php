<?php
// app/Exports/StockCardExport.php

namespace App\Exports;

use App\Models\Item;
use App\Models\Transaction;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class StockCardExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $item;
    protected $startDate;
    protected $endDate;

    public function __construct(Item $item, $startDate = null, $endDate = null)
    {
        $this->item = $item;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return $this->item->getStockCard($this->startDate, $this->endDate);
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Keterangan',
            'Masuk',
            'Keluar',
            'User',
            'Catatan',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->transaction_date->format('d/m/Y'),
            $transaction->type === 'in' ? 'Barang Masuk' : 'Barang Keluar',
            $transaction->type === 'in' ? $transaction->quantity : '',
            $transaction->type === 'out' ? $transaction->quantity : '',
            $transaction->user->name,
            $transaction->notes ?? '-',
        ];
    }

    public function title(): string
    {
        return "Kartu Stok - {$this->item->name}";
    }
}