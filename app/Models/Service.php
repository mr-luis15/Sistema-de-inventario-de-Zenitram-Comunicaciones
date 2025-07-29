<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'service_number',
        'client_id',
        'plan_id',
        'folio',
        'status',
        'start_date',
        'end_date'
    ];

    public function plan() {
        return $this->belongsTo(Plan::class);
    }

    public function client() {
        return $this->belongsTo(User::class);
    }
}
