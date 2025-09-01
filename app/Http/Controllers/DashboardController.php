<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_items' => Item::count(),
            'total_categories' => Category::count(),
            'total_transactions_today' => Transaction::whereDate('transaction_date', Carbon::today())->count(),
            'total_menus_today' => Menu::whereDate('menu_date', Carbon::today())->count(),
            'recent_transactions' => Transaction::with(['item', 'user'])
                ->latest()
                ->limit(5)
                ->get(),
            'low_stock_items' => $this->getLowStockItems(),
            'monthly_transactions' => $this->getMonthlyTransactions(),
        ];

        return view('dashboard', $data);
    }

    private function getLowStockItems($limit = 10)
    {
        $items = Item::with('category')->get();
        $lowStock = [];

        foreach ($items as $item) {
            $currentStock = $item->getCurrentStock();
            if ($currentStock < 10) { // Alert jika stok < 10
                $lowStock[] = [
                    'item' => $item,
                    'current_stock' => $currentStock
                ];
            }
        }

        return collect($lowStock)->sortBy('current_stock')->take($limit);
    }

    private function getMonthlyTransactions()
    {
        $months = [];
        $transactionData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $transactionData[] = Transaction::whereYear('transaction_date', $date->year)
                ->whereMonth('transaction_date', $date->month)
                ->count();
        }

        return [
            'months' => $months,
            'data' => $transactionData
        ];
    }
}