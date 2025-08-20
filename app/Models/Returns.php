<?php

namespace App\Models;

use App\Http\Controllers\UserController;
use Illuminate\Database\Eloquent\Model;

class Returns extends Model
{
    const STATUS_PENDIENTE = 'pendiente';
    const STATUS_APROBADO = 'aprobado';
    const STATUS_RECHAZADO = 'rechazado';

    protected $fillable = ['return_number', 'sale_id', 'approved_by', 'approved_at', 'status', 'total', 'reason'];
    protected $casts = ['approved_at' => 'datetime'];

    public function details() {
        return $this->hasMany(ReturnDetails::class, 'return_id');
    }

    public function sale() {
        return $this->belongsTo(Sale::class, 'sale_id');
    }
}
