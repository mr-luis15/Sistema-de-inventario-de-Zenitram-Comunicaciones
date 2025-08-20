<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnDetails extends Model
{
    protected $fillable = ['return_id', 'sale_details_id', 'quantity_returned', 'unit_price', 'subtotal'];

    public function saleDetail() {
        return $this->belongsTo(SaleDetails::class, 'sale_details_id');
    }

    public function return() {
        return $this->belongsTo(Returns::class, 'return_id');
    }
}
