<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'client_id',
        'collaborator_id',
        'address',
        'completed_at',
        'status',
        'observations',
        'scheduled_at',
    ];

    protected $casts = [
        'scheduled_at' => 'date',
        'completed_at' => 'date'
    ];


    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function collaborator()
    {
        return $this->belongsTo(User::class, 'collaborator_id');
    }

}
