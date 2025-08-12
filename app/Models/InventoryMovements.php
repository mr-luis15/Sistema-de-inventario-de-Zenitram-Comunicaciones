<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMovements extends Model
{
    // protected $table = 'inventory_movements';

    protected $fillable = [
        'product_id',
        'order_id',
        'sale_id',
        'quantity',
        'type',
        'movement_date',
        'notes',
    ];


    protected $casts = [
        'movement_date' => 'datetime',
    ];


    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
