<?php
// app/Http/Controllers/ItemController.php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        $items = Item::with('category')
            ->when(request('search'), function($query) {
                $query->where('name', 'like', '%' . request('search') . '%');
            })
            ->when(request('category'), function($query) {
                $query->where('category_id', request('category'));
            })
            ->paginate(10);

        $categories = Category::all();

        return view('items.index', compact('items', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'initial_stock' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        Item::create($validated);

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Item $item): View
    {
        $item->load('category');
        $currentStock = $item->getCurrentStock();
        $stockCard = $item->getStockCard();
        
        return view('items.show', compact('item', 'currentStock', 'stockCard'));
    }

    public function edit(Item $item): View
    {
        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'initial_stock' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        $item->update($validated);

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil diupdate.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->transactions()->count() > 0) {
            return redirect()->route('items.index')
                ->with('error', 'Tidak dapat menghapus barang yang sudah memiliki transaksi.');
        }

        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    public function stockCard(Item $item): View
    {
        $startDate = request('start_date');
        $endDate = request('end_date');
        
        $stockCard = $item->getStockCard($startDate, $endDate);
        $currentStock = $item->getCurrentStock();

        return view('items.stock-card', compact('item', 'stockCard', 'currentStock', 'startDate', 'endDate'));
    }
}