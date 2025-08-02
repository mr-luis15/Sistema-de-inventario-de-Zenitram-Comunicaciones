<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateSuscriptionRequest;
use App\Http\Requests\Update\UpdateSuscriptionRequest;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Services\SuscriptionService;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('id', 'desc')->paginate(10);
        return view('modules.services.services', compact('services'));
    }



    public function create(CreateSuscriptionRequest $request)
    {
        $validated = $request->validated();
        $service = SuscriptionService::create($validated);

        $service->refresh();

        return response()->json([
            'error' => false,
            'message' => 'Servicio registrado correctamente',
            'service' => [
                'id' => $service->id,
                'status' => $service->status,
                'plan_name' => $service->plan->name,
                'client_name' => $service->client->name,
                'service_number' => $service->service_number,
                'start_date' => $service->start_date,
                'end_date' => $service->end_date ?? 'No terminado'
            ]
        ], 201);
    }




    public function delete(Service $service)
    {
        if ($service->delete()) {
            $error = false;
            $message = 'Se ha eliminado el servicio correctamente';
        } else {
            $error = true;
            $message = 'Se ha producido un error al eliminar el servicio';
        }

        return response()->json([
            'error' => $error,
            'message' => $message
        ]);
    }



    public function show(Service $service)
    {
        return response()->json([
            'service' => [
                'id' => $service->id,
                'status' => $service->status,
                'plan_name' => $service->plan->name,
                'client_name' => $service->client->name,
                'service_number' => $service->service_number,
                'start_date' => $service->start_date,
                'end_date' => $service->end_date,
                'client_id' => $service->client->id,
                'plan_id' => $service->plan->id
            ]
        ]);
    }



    public function update(UpdateSuscriptionRequest $request, Service $service)
    {
        $validate = $request->validated();

        if ($validate['status'] == 'Terminado') {
            $validate['end_date'] = now()->toDateString();
        }

        if ($validate['status'] != 'Terminado') {
            $validate['end_date'] = null;
        }

        $result = $service->update($validate);

        if ($result) {
            $error = false;
            $message = 'Se ha actualizado el servicio correctamente';
        } else {
            $error = true;
            $message = 'Se ha producido un error al actualizar el servicio';
        }

        //$service->refresh();

        return response()->json([
            'error' => $error,
            'message' => $message,
            'service' => [
                'id' => $service->id,
                'status' => $service->status,
                'plan_name' => $service->plan->name,
                'client_name' => $service->client->name,
                'service_number' => $service->service_number,
                'start_date' => $service->start_date,
                'end_date' => $service->end_date ?? 'No terminado'
            ]
        ]);
    }





    public function list()
    {
        $services = Service::all();

        return response()->json([
            'services' => $services
        ]);
    }

}
