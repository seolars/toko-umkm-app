<?php

/**
 * Tujuan file: Model Eloquent untuk tabel store_expenses (catatan biaya operasional toko).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'expense_date',
        'category',
        'amount',
        'description',
        'receipt_path',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
    ];

    /**
     * Relasi ke toko pemilik pengeluaran.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
