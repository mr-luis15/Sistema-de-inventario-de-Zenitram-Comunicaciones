<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnDetails extends Model
{
    protected $fillable = [
        'return_id',
        'product_id',
        'quantity_returned',
        'unit_price',
        'subtotal'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function return()
    {
        return $this->belongsTo(Returns::class, 'return_id');
    }
}
