<?php

namespace App\Http\Services;
use App\Models\Service;
use App\Models\Suscription;

class SuscriptionService
{
    public static function generateServiceNumber()
    {
        do {
            $serviceNumber = rand(10000000, 99999999);
        } while (Suscription::where('suscription_number', $serviceNumber)->exists());

        return $serviceNumber;
    }


    public static function setServiceAsSuspended()
    {

    }

    /*
    public static function clientHasService($client_id)
    {
        return Service::where('client_id', $client_id)->exists();
    }
    */

    public static function create($validated)
    {
        return Suscription::create([
            'client_id' => $validated['client_id'],
            'plan_id' => $validated['plan_id'],
            'suscription_number' => self::generateServiceNumber()
        ]);
    }


    public static function setDateByStatus($validated)
    {
        if ($validated['status'] == 'Terminado') {
            $validated['end_date'] = now()->toDateString();
        }

        if ($validated['status'] != 'Terminado') {
            $validated['end_date'] = null;
        }

        return $validated;
    }


    // Metodo para verificar si el status es terminado  o no y asignar una fecha de terminacion
    public static function update($client_id, $status) {
        //
    }

    public function clientHasService($client_id) {
        return Suscription::where(['client_id' => $client_id])->exists();
    }
}
