<?php

namespace App\Http\Services;
use App\Models\Service;

class ContractService
{
    public static function generateServiceNumber()
    {
        do {
            $serviceNumber = rand(10000000, 99999999);
        } while (Service::where('service_number', $serviceNumber)->exists());

        return $serviceNumber;
    }

    /*
    public static function clientHasService($client_id)
    {
        return Service::where('client_id', $client_id)->exists();
    }
    */

    public static function create($validated)
    {
        return Service::create([
            'client_id' => $validated['client_id'],
            'plan_id' => $validated['plan_id'],
            'service_number' => self::generateServiceNumber()
        ]);
    }

    // Metodo para verificar si el status es terminado  o no y asignar una fecha de terminacion
    public static function update($client_id, $status) {

    }

    public function clientHasService($client_id) {
        return Service::where(['client_id' => $client_id])->exists();
    }
}
