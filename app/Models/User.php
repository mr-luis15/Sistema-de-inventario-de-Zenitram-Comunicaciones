<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{

    use HasFactory;
    // use SoftDeletes;

    /**
     * Indica el nombre de la tabla en la base de datos
     * En este caso no la usamos porque Laravel identifica la tabla automaticamente por el nombre del modelo (users)
     */
    protected $table;

    /**
     * Indica que campos de la tabla pueden ser manipulados a traves del modelo
     */

    protected $fillable = [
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



    // Pedidos donde es cliente
    public function pedidosCliente()
    {
        return $this->hasMany(Order::class, 'client_id');
    }

    // Pedidos donde es empleado asignado
    public function pedidosEmpleado()
    {
        return $this->hasMany(Order::class, 'collaborator_id');
    }




    // Servicios donde es cliente
    public function service()
    {
        return $this->hasOne(Service::class, 'client_id');
    }


    public function clientServices()
    {
        return $this->hasMany(Service::class, 'client_id');
    }





    // Servicios donde es empleado (quien presta el servicio)
    public function serviciosComoEmpleado()
    {
        return $this->hasMany(Service::class, 'collaborator_id');
    }
}
