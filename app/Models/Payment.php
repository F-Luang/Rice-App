<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'amount_paid',
        'payment_method'
    ];

    // Relationship: A payment belongs to an order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}