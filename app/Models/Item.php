<?php
// app/Models/Item.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'unit',
        'price',
        'initial_stock',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'initial_stock' => 'decimal:2',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    // Get current stock (tidak menggunakan saldo)
    public function getCurrentStock()
    {
        $totalIn = $this->transactions()->where('type', 'in')->sum('quantity');
        $totalOut = $this->transactions()->where('type', 'out')->sum('quantity');
        
        return $this->initial_stock + $totalIn - $totalOut;
    }

    // Get stock movements (kartu stok)
    public function getStockCard($startDate = null, $endDate = null)
    {
        $query = $this->transactions()->with('user');
        
        if ($startDate) {
            $query->where('transaction_date', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->where('transaction_date', '<=', $endDate);
        }
        
        return $query->orderBy('transaction_date')->orderBy('created_at')->get();
    }
}