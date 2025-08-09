<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;


    protected $fillable = [
        'name', 'folio',
        'speed', 'description', 'price'
    ];

    
    public function suscriptions() 
    {
        return $this->hasMany(Suscription::class);
    }
}
