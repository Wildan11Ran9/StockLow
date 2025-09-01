<?php
// app/Http/Controllers/MenuController.php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Item;
use App\Models\MenuItem;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::with(['creator'])
            ->when(request('start_date'), function($query) {
                $query->whereDate('menu_date', '>=', request('start_date'));
            })
            ->when(request('end_date'), function($query) {
                $query->whereDate('menu_date', '<=', request('end_date'));
            })
            ->latest('menu_date')
            ->paginate(10);

        return view('menus.index', compact('menus'));
    }

    public function create(): View
    {
        $items = Item::with('category')->orderBy('name')->get();
        return view('menus.create', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'menu_date' => 'required|date',
            'description' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity_used' => 'required|numeric|min:0.01',
        ]);

        // Validasi stok untuk semua item
        foreach ($validated['items'] as $menuItem) {
            $item = Item::find($menuItem['item_id']);
            $currentStock = $item->getCurrentStock();
            
            if ($menuItem['quantity_used'] > $currentStock) {
                return back()->withInput()->with('error', 
                    "Stok {$item->name} tidak mencukupi. Tersedia: {$currentStock} {$item->unit}");
            }
        }

        DB::transaction(function () use ($validated) {
            $menu = Menu::create([
                'name' => $validated['name'],
                'menu_date' => $validated['menu_date'],
                'description' => $validated['description'],
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['items'] as $menuItem) {
                // Simpan menu item
                MenuItem::create([
                    'menu_id' => $menu->id,
                    'item_id' => $menuItem['item_id'],
                    'quantity_used' => $menuItem['quantity_used'],
                ]);

                // Otomatis buat transaksi keluar (opsional, sesuai permintaan)
                if (request('auto_deduct_stock')) {
                    Transaction::create([
                        'item_id' => $menuItem['item_id'],
                        'user_id' => auth()->id(),
                        'type' => 'out',
                        'quantity' => $menuItem['quantity_used'],
                        'transaction_date' => $validated['menu_date'],
                        'notes' => "Digunakan untuk menu: {$validated['name']}",
                    ]);
                }
            }
        });

        return redirect()->route('menus.index')
            ->with('success', 'Menu harian berhasil dicatat.');
    }

    public function show(Menu $menu): View
    {
        $menu->load(['creator', 'menuItems.item.category']);
        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu): View
    {
        $menu->load('menuItems.item');
        $items = Item::with('category')->orderBy('name')->get();
        return view('menus.edit', compact('menu', 'items'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'menu_date' => 'required|date',
            'description' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity_used' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($menu, $validated) {
            // Update menu
            $menu->update([
                'name' => $validated['name'],
                'menu_date' => $validated['menu_date'],
                'description' => $validated['description'],
            ]);

            // Hapus menu items lama dan buat yang baru
            $menu->menuItems()->delete();

            foreach ($validated['items'] as $menuItem) {
                MenuItem::create([
                    'menu_id' => $menu->id,
                    'item_id' => $menuItem['item_id'],
                    'quantity_used' => $menuItem['quantity_used'],
                ]);
            }
        });

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil diupdate.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete(); // Menu items akan terhapus otomatis karena cascade
        
        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    public function processMenu(Menu $menu): RedirectResponse
    {
        if ($menu->menuItems()->count() === 0) {
            return back()->with('error', 'Menu tidak memiliki item.');
        }

        DB::transaction(function () use ($menu) {
            foreach ($menu->menuItems as $menuItem) {
                // Buat transaksi keluar
                Transaction::create([
                    'item_id' => $menuItem->item_id,
                    'user_id' => auth()->id(),
                    'type' => 'out',
                    'quantity' => $menuItem->quantity_used,
                    'transaction_date' => $menu->menu_date,
                    'notes' => "Digunakan untuk menu: {$menu->name}",
                ]);
            }
        });

        return back()->with('success', 'Menu berhasil diproses dan stok sudah dikurangi.');
    }
}