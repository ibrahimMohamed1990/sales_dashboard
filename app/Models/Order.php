<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;


class Order extends Model

{   
    use HasFactory;
    protected $fillable = [
        'external_order_id',
        'sales_channel',
        'total_amount',
        'ordered_at',
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
    ];
        public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
