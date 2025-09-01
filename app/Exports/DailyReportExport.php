<?php
// app/Exports/DailyReportExport.php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\Menu;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DailyReportExport implements WithMultipleSheets
{
    protected $date;

    public function __construct($date)
    {
        $this->date = Carbon::parse($date);
    }

    public function sheets(): array
    {
        return [
            'Transaksi Masuk' => new TransactionInSheet($this->date),
            'Transaksi Keluar' => new TransactionOutSheet($this->date),
            'Menu Harian' => new MenuDailySheet($this->date),
        ];
    }
}

class TransactionInSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $date;

    public function __construct($date)
    {
        $this->date = $date;
    }

    public function collection()
    {
        return Transaction::with(['item.category', 'user'])
            ->where('type', 'in')
            ->whereDate('transaction_date', $this->date)
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Barang',
            'Kategori',
            'Jumlah',
            'Satuan',
            'Tanggal Kadaluarsa',
            'Keterangan',
            'User',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->transaction_date->format('d/m/Y'),
            $transaction->item->name,
            $transaction->item->category->name,
            $transaction->quantity,
            $transaction->item->unit,
            $transaction->expired_date ? $transaction->expired_date->format('d/m/Y') : '-',
            $transaction->notes ?? '-',
            $transaction->user->name,
        ];
    }

    public function title(): string
    {
        return 'Transaksi Masuk';
    }
}

class TransactionOutSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $date;

    public function __construct($date)
    {
        $this->date = $date;
    }

    public function collection()
    {
        return Transaction::with(['item.category', 'user'])
            ->where('type', 'out')
            ->whereDate('transaction_date', $this->date)
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Barang',
            'Kategori',
            'Jumlah',
            'Satuan',
            'Keterangan',
            'User',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->transaction_date->format('d/m/Y'),
            $transaction->item->name,
            $transaction->item->category->name,
            $transaction->quantity,
            $transaction->item->unit,
            $transaction->notes ?? '-',
            $transaction->user->name,
        ];
    }

    public function title(): string
    {
        return 'Transaksi Keluar';
    }
}

class MenuDailySheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $date;

    public function __construct($date)
    {
        $this->date = $date;
    }

    public function collection()
    {
        return Menu::with(['menuItems.item.category', 'creator'])
            ->whereDate('menu_date', $this->date)
            ->get()
            ->flatMap(function ($menu) {
                return $menu->menuItems->map(function ($menuItem) use ($menu) {
                    return (object) [
                        'menu_name' => $menu->name,
                        'menu_date' => $menu->menu_date,
                        'item_name' => $menuItem->item->name,
                        'item_category' => $menuItem->item->category->name,
                        'quantity_used' => $menuItem->quantity_used,
                        'unit' => $menuItem->item->unit,
                        'creator' => $menu->creator->name,
                    ];
                });
            });
    }

    public function headings(): array
    {
        return [
            'Menu',
            'Tanggal',
            'Bahan',
            'Kategori',
            'Jumlah Digunakan',
            'Satuan',
            'Dibuat Oleh',
        ];
    }

    public function map($item): array
    {
        return [
            $item->menu_name,
            Carbon::parse($item->menu_date)->format('d/m/Y'),
            $item->item_name,
            $item->item_category,
            $item->quantity_used,
            $item->unit,
            $item->creator,
        ];
    }

    public function title(): string
    {
        return 'Menu Harian';
    }
}