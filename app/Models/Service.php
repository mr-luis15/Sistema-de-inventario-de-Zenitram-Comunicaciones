<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'client_id',
        'collaborator_id',
        'address',
        'completed_at',
        'status',
        'client_observations',
        'collaborator_observations',
        'scheduled_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime'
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
