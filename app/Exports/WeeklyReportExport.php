<?php
// app/Exports/WeeklyReportExport.php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\Menu;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class WeeklyReportExport implements WithMultipleSheets
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = Carbon::parse($startDate);
        $this->endDate = Carbon::parse($endDate);
    }

    public function sheets(): array
    {
        return [
            'Ringkasan' => new WeeklySummarySheet($this->startDate, $this->endDate),
            'Semua Transaksi' => new WeeklyTransactionsSheet($this->startDate, $this->endDate),
            'Menu Mingguan' => new WeeklyMenusSheet($this->startDate, $this->endDate),
        ];
    }
}

class WeeklySummarySheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $dailyData = collect();
        $current = $this->startDate->copy();
        
        while ($current <= $this->endDate) {
            $transactionsIn = Transaction::whereDate('transaction_date', $current)
                ->where('type', 'in')
                ->count();
            
            $transactionsOut = Transaction::whereDate('transaction_date', $current)
                ->where('type', 'out')
                ->count();
                
            $menus = Menu::whereDate('menu_date', $current)->count();
            
            $dailyData->push((object) [
                'date' => $current->copy(),
                'transactions_in' => $transactionsIn,
                'transactions_out' => $transactionsOut,
                'total_transactions' => $transactionsIn + $transactionsOut,
                'menus' => $menus,
            ]);
            
            $current->addDay();
        }
        
        return $dailyData;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Transaksi Masuk',
            'Transaksi Keluar',
            'Total Transaksi',
            'Menu',
        ];
    }

    public function map($item): array
    {
        return [
            $item->date->format('d/m/Y'),
            $item->transactions_in,
            $item->transactions_out,
            $item->total_transactions,
            $item->menus,
        ];
    }

    public function title(): string
    {
        return 'Ringkasan';
    }
}

class WeeklyTransactionsSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Transaction::with(['item.category', 'user'])
            ->whereBetween('transaction_date', [$this->startDate, $this->endDate])
            ->orderBy('transaction_date')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Barang',
            'Kategori',
            'Jenis',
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
            $transaction->type === 'in' ? 'Masuk' : 'Keluar',
            $transaction->quantity,
            $transaction->item->unit,
            $transaction->notes ?? '-',
            $transaction->user->name,
        ];
    }

    public function title(): string
    {
        return 'Semua Transaksi';
    }
}

class WeeklyMenusSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Menu::with(['menuItems.item.category', 'creator'])
            ->whereBetween('menu_date', [$this->startDate, $this->endDate])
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
        return 'Menu Mingguan';
    }
}