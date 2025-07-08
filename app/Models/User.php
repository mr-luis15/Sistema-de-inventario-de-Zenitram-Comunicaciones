<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{

    use HasFactory;
    //use SoftDeletes;

    /**
     * Indica el nombre de la tabla en la base de datos
     * En este caso no la usamos porque Laravel identifica la tabla automaticamente por el nombre del modelo (users)
     */
    protected $table;

    /**
     * Indica que campos de la tabla pueden ser manipulados a traves del modelo
     */

    protected $fillabel = [
        'name',
        'password',
        'email',
        'phone',
        'role',
        'status',
        'prefix',
        'created_at',
    ];

    /**
     * Indica que campos de la tabla no pueden ser manipulados a traves del modelo
     */
    protected $guarded = [
        'id',
        'updated_at',
        'email_verified_at'
    ];

    /**
     * Indica que campos de la tabla deben ser convertidos a un tipo de dato especifico
     */
    protected $casts = [
        'register_date' => 'datetime'
    ];

    /**
     * Indica que campos de la tabla deben ser ocultados al serializar el modelo
     */
    protected $hidden = [
        'password',
        'created_at',
        'updated_at'
    ];



    public function showPhoneFormated()
    {
        $array = str_split($this->phone);
        $phone = "";

        for ($i = 0; $i <= count($array) - 1; $i++) {

            if ($i != 3 && $i != 6) {
                $phone .= $array[$i];
            } else {
                $phone .= "-" . $array[$i];
            }
        }
        return $phone;
    }
}
