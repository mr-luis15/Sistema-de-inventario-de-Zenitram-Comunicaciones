<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'name', 'folio',
        'speed', 'description', 'price'
    ];

    
    public function suscriptions() 
    {
        return $this->hasMany(Suscription::class);
    }
}
