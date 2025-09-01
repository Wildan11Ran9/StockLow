<?php
// app/Http/Controllers/TransactionController.php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with(['item.category', 'user'])
            ->when(request('type'), function($query) {
                $query->where('type', request('type'));
            })
            ->when(request('start_date'), function($query) {
                $query->whereDate('transaction_date', '>=', request('start_date'));
            })
            ->when(request('end_date'), function($query) {
                $query->whereDate('transaction_date', '<=', request('end_date'));
            })
            ->when(request('item'), function($query) {
                $query->where('item_id', request('item'));
            })
            ->latest('transaction_date')
            ->latest('created_at')
            ->paginate(15);

        $items = Item::orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'items'));
    }

    public function create(): View
    {
        $items = Item::with('category')->orderBy('name')->get();
        return view('transactions.create', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'expired_date' => 'nullable|date|after:transaction_date',
            'notes' => 'nullable|string|max:500',
        ]);

        // Validasi stok untuk transaksi keluar
        if ($validated['type'] === 'out') {
            $item = Item::find($validated['item_id']);
            $currentStock = $item->getCurrentStock();
            
            if ($validated['quantity'] > $currentStock) {
                return back()->withInput()->with('error', 
                    "Stok tidak mencukupi. Stok tersedia: {$currentStock} {$item->unit}");
            }
        }

        $validated['user_id'] = auth()->id();
        Transaction::create($validated);

        $type = $validated['type'] === 'in' ? 'masuk' : 'keluar';
        return redirect()->route('transactions.index')
            ->with('success', "Transaksi barang {$type} berhasil dicatat.");
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['item.category', 'user']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction): View
    {
        $items = Item::with('category')->orderBy('name')->get();
        return view('transactions.edit', compact('transaction', 'items'));
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'expired_date' => 'nullable|date|after:transaction_date',
            'notes' => 'nullable|string|max:500',
        ]);

        // Validasi stok untuk transaksi keluar (dengan mengabaikan transaksi yang sedang diedit)
        if ($validated['type'] === 'out') {
            $item = Item::find($validated['item_id']);
            $currentStock = $item->getCurrentStock();
            
            // Tambahkan kembali quantity transaksi lama jika sama item dan type out
            if ($transaction->type === 'out' && $transaction->item_id == $validated['item_id']) {
                $currentStock += $transaction->quantity;
            }
            
            if ($validated['quantity'] > $currentStock) {
                return back()->withInput()->with('error', 
                    "Stok tidak mencukupi. Stok tersedia: {$currentStock} {$item->unit}");
            }
        }

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diupdate.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    // Quick actions for common transactions
    public function quickIn(): View
    {
        $items = Item::with('category')->orderBy('name')->get();
        return view('transactions.quick-in', compact('items'));
    }

    public function quickOut(): View
    {
        $items = Item::with('category')->whereHas('transactions')->orderBy('name')->get();
        return view('transactions.quick-out', compact('items'));
    }
}