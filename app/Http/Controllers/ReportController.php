<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Item;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DailyReportExport;
use App\Exports\WeeklyReportExport;
use App\Exports\StockCardExport;

class ReportController extends Controller
{
    public function __construct()
    {
        // Pastikan hanya user yang sudah login yang bisa akses
        $this->middleware('auth');
    }
    
    public function index()
    {
        // Debug: pastikan user sudah login dan tidak ada middleware admin
        if (!auth()->check()) {
            abort(401, 'User harus login');
        }
        
        $data = [
            'total_transactions_today' => Transaction::whereDate('transaction_date', Carbon::today())->count(),
            'total_transactions_week' => Transaction::whereDate('transaction_date', '>=', Carbon::now()->startOfWeek())->count(),
            'total_transactions_month' => Transaction::whereDate('transaction_date', '>=', Carbon::now()->startOfMonth())->count(),
            'total_items' => Item::count(),
            'total_categories' => Category::count(),
            'total_menus_today' => Menu::whereDate('menu_date', Carbon::today())->count(),
            'current_user' => auth()->user()->name ?? 'Guest',
            'is_admin' => auth()->user()->isAdmin() ?? false,
        ];

        return view('reports.index', $data);
    }

    public function daily(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $selectedDate = Carbon::parse($date);

        $data = [
            'date' => $selectedDate,
            'transactions_in' => Transaction::with(['item.category', 'user'])
                ->where('type', 'in')
                ->whereDate('transaction_date', $selectedDate)
                ->get(),
            'transactions_out' => Transaction::with(['item.category', 'user'])
                ->where('type', 'out')
                ->whereDate('transaction_date', $selectedDate)
                ->get(),
            'menus' => Menu::with(['menuItems.item.category', 'creator'])
                ->whereDate('menu_date', $selectedDate)
                ->get(),
        ];

        // Calculate summary
        $data['summary'] = [
            'total_in' => $data['transactions_in']->count(),
            'total_out' => $data['transactions_out']->count(),
            'total_menus' => $data['menus']->count(),
            'categories_in' => $data['transactions_in']->groupBy('item.category.name'),
            'categories_out' => $data['transactions_out']->groupBy('item.category.name'),
        ];

        return view('reports.daily', $data);
    }

    public function weekly(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfWeek()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfWeek()->format('Y-m-d'));
        
        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);

        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'transactions' => Transaction::with(['item.category', 'user'])
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->orderBy('transaction_date')
                ->get(),
            'menus' => Menu::with(['menuItems.item.category', 'creator'])
                ->whereBetween('menu_date', [$startDate, $endDate])
                ->orderBy('menu_date')
                ->get(),
        ];

        // Daily breakdown
        $dailyData = [];
        $current = $startDate->copy();
        
        while ($current <= $endDate) {
    $dayTransactions = $data['transactions']->filter(function ($t) use ($current) {
        return Carbon::parse($t->transaction_date)->isSameDay($current);
    });

    $dayMenus = $data['menus']->filter(function ($m) use ($current) {
        return Carbon::parse($m->menu_date)->isSameDay($current);
    });
    
    $dailyData[] = [
        'date' => $current->copy(),
        'transactions_in' => $dayTransactions->where('type', 'in')->count(),
        'transactions_out' => $dayTransactions->where('type', 'out')->count(),
        'menus' => $dayMenus->count(),
    ];
    
    $current->addDay();
}


        $data['daily_summary'] = $dailyData;
        
        // Overall summary
        $data['summary'] = [
            'total_transactions' => $data['transactions']->count(),
            'total_in' => $data['transactions']->where('type', 'in')->count(),
            'total_out' => $data['transactions']->where('type', 'out')->count(),
            'total_menus' => $data['menus']->count(),
            'top_items_in' => $data['transactions']->where('type', 'in')->groupBy('item_id')->map->count()->sortDesc()->take(5),
            'top_items_out' => $data['transactions']->where('type', 'out')->groupBy('item_id')->map->count()->sortDesc()->take(5),
        ];

        return view('reports.weekly', $data);
    }

    public function stockCard(Item $item, Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $stockCard = $item->getStockCard($startDate, $endDate);
        $currentStock = $item->getCurrentStock();

        return view('reports.stock-card', compact('item', 'stockCard', 'currentStock', 'startDate', 'endDate'));
    }

    // Export Functions
    public function exportDaily(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $format = $request->get('format', 'pdf');
        
        if ($format === 'excel') {
            return Excel::download(new DailyReportExport($date), "laporan-harian-{$date}.xlsx");
        }
        
        // PDF Export
        $selectedDate = Carbon::parse($date);
        $data = [
            'date' => $selectedDate,
            'transactions_in' => Transaction::with(['item.category', 'user'])
                ->where('type', 'in')
                ->whereDate('transaction_date', $selectedDate)
                ->get(),
            'transactions_out' => Transaction::with(['item.category', 'user'])
                ->where('type', 'out')
                ->whereDate('transaction_date', $selectedDate)
                ->get(),
            'menus' => Menu::with(['menuItems.item.category', 'creator'])
                ->whereDate('menu_date', $selectedDate)
                ->get(),
        ];

        $pdf = PDF::loadView('reports.pdf.daily', $data);
        return $pdf->download("laporan-harian-{$date}.pdf");
    }

    public function exportWeekly(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfWeek()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfWeek()->format('Y-m-d'));
        $format = $request->get('format', 'pdf');
        
        if ($format === 'excel') {
            return Excel::download(new WeeklyReportExport($startDate, $endDate), "laporan-mingguan-{$startDate}-{$endDate}.xlsx");
        }
        
        // PDF Export
        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);
        
        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'transactions' => Transaction::with(['item.category', 'user'])
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->orderBy('transaction_date')
                ->get(),
            'menus' => Menu::with(['menuItems.item.category', 'creator'])
                ->whereBetween('menu_date', [$startDate, $endDate])
                ->orderBy('menu_date')
                ->get(),
        ];

        $pdf = PDF::loadView('reports.pdf.weekly', $data);
        return $pdf->download("laporan-mingguan-{$startDate->format('Y-m-d')}-{$endDate->format('Y-m-d')}.pdf");
    }

    public function exportStockCard(Item $item, Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $format = $request->get('format', 'pdf');
        
        if ($format === 'excel') {
            return Excel::download(new StockCardExport($item, $startDate, $endDate), "kartu-stok-{$item->name}.xlsx");
        }
        
        // PDF Export
        $stockCard = $item->getStockCard($startDate, $endDate);
        $currentStock = $item->getCurrentStock();
        
        $data = compact('item', 'stockCard', 'currentStock', 'startDate', 'endDate');
        
        $pdf = PDF::loadView('reports.pdf.stock-card', $data);
        return $pdf->download("kartu-stok-{$item->name}.pdf");
    }
}