<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rice extends Model
{
    use HasFactory;

    protected $table = 'rice';

    protected $fillable = [
        'name',
        'price_per_kg',
        'stock',
        'description'
    ];

    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}