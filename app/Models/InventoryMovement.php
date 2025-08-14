<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryMovement extends Model
{

    use SoftDeletes;

    // protected $table = 'inventory_movements';

    const TYPE_ENTRADA = 'entrada';
    const TYPE_SALIDA = 'salida';

    const REASON_DEVOLUCION ='Devolucion';
    const REASON_AJUSTE = 'Ajuste';
    const REASON_VENDIDO = 'Vendido';
    const REASON_FIRST_ADD = 'Registro inicial';


    protected $fillable = [
        'product_id',
        'order_id',
        'sale_id',
        'return_id',
        'user_id',
        'quantity',
        'stock_before',
        'stock_after',
        'reason',
        'type',
        'movement_date',
    ];


    protected $casts = [
        'movement_date' => 'datetime',
    ];


    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    public function return()
    {
        return $this->belongsTo(Returns::class, 'return_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
