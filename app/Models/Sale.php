<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'sale_number',
        'client_id',
        'total',
        'status',
        'payment_method',
        'invoice_generated',
    ];


    protected $casts = [
        'invoice_generated' => 'boolean',
    ];



    public function client()
    {
        return $this->belongsTo(User::class);
    }


    public function order()
    {
        return $this->belongsTo(Order::class);
    }


    public function details()
    {
        return $this->hasMany(SaleDetails::class);
    }


    public function products()
    {
        return $this->belongsToMany(Product::class, SaleDetails::class);
    }


    public function scopeByMonth($query, $month, $year)
    {
        return $query->whereYear('created_at', $year)
            ->whereMonth('created_at', $month);
    }


}
