<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'customer_name',
        'phone_number',
        'sale_date',
        'payment_method',
        'amount',
        'freight',
        'other_amount',
        'user_id',
        'product_id',
        'quantity',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'quantity' => 'integer',
        'amount' => 'decimal:2',
        'freight' => 'decimal:2',
        'other_amount' => 'decimal:2',
    ];

    /**
     * Get the customer for this sale.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the sale items for this sale.
     */
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Get the user who created the sale.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Legacy relationship - get first product (for backward compatibility)
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}


