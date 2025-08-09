<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'client_id',
        'order_number',
        'status',
        'accepted_at',
        'total'
    ];

    protected $casts = [
        'accepted_at' => 'date'
    ];



    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }


    public function details()
    {
        return $this->hasMany(OrderDetails::class , 'order_id');
    }


    public function products()
    {
        return $this->belongsToMany(Product::class, OrderDetails::class);
    }

    
    public function sale()
    {
        return $this->hasOne(Sale::class);
    }
}
