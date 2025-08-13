<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'name', 'description',
        'price', 'stock',
        'category_id', 'supplier_id', 'is_active',
    ];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }


    public function sale_details()
    {
        return $this->hasMany(SaleDetails::class);
    }


    public function sales()
    {
        return $this->belongsToMany(Sale::class, SaleDetails::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, OrderDetails::class);
    }
}
