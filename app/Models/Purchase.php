<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'product_id',
        'quantity',
        'amount',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the company that owns the purchase.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the product that belongs to the purchase.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Accessor for formatted amount
    public function getFormattedAmountAttribute()
    {
        return 'Rs ' . number_format($this->amount, 2);
    }
}
