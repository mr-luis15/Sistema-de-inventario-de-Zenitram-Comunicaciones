<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Suscription extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'suscription_number', 'client_id',
        'plan_id', 'folio', 'status', 'start_date', 'end_date'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime'
    ];


    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }


    public function client()
    {
        return $this->belongsTo(User::class);
    }
}
