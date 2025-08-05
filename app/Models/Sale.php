<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'sale_number',
        'client_id',
        'collaborator_id',
        'date',
        'total',
        'status'
    ];


    public function sale_details()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function client() {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function collaborator() {
        return $this->belongsTo(User::class, 'collaborator_id');
    }
}
