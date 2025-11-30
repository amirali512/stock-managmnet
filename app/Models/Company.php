<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'phone_no',
    ];

    /**
     * Get the purchases for this company.
     */
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Get the payments for this company.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
