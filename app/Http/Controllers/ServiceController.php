<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateServiceRequest;
use App\Http\Requests\Update\UpdateServiceRequest;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('id', 'desc')->paginate(10);
        return view('modules.services.services', compact('services'));
    }




    public function store(CreateServiceRequest $request)
    {
        $validated = $request->validated();

        $service = Service::create([
            'client_id' => $validated['client_id'],
            'collaborator_id' => $validated['collaborator_id'],
            'address' => $validated['address'],
            'observations' => $validated['observations'],
            'scheduled_at' => $validated['scheduled_at'],
            'status' => 'pendiente'
        ]);

        return response()->json([
            'error' => false,
            'message' => 'Servicio creado correctamente',
            'status' => 201,
            'service' => [
                'id' => $service->id,
                'client_name' => $service->client->name,
                'collaborator_name' => $service->collaborator->name,
                'address' => $service->address,
                'observations' => $service->observations,
                'scheduled_at' => $service->scheduled_at->format('d M Y'),
                'status' => $service->status,
                'completed_at' => $service->completed_at ?? 'Pendiente'
            ]
        ], 201);
    }



    public function delete(Service $service)
    {
        if ($service->delete()) {
            $message = 'Servicio eliminado correctamente';
            $status = 200;
            $error = false;
        } else {
            $message = 'Error al eliminar el servicio';
            $status = 400;
            $error = true;
        }

        return response()->json([
            'error' => $error,
            'message' => $message,
            'status' => $status
        ]);
    }


    public function list()
    {
        $services = Service::all();

        return response()->json([
            'services' => $services
        ]);
    }



    public function show(Service $service)
    {
        return response()->json([
            'service' => [
                'id' => $service->id,
                'client_id' => $service->client->id,
                'collaborator_id' => $service->collaborator->id,
                'address' => $service->address,
                'observations' => $service->observations,
                'scheduled_at' => $service->scheduled_at->format('Y-m-d'),
                'status' => $service->status,
                'completed_at' => $service->completed_at ?? 'Pendiente'
            ]
        ], 200);
    }



    public function update(UpdateServiceRequest $request, Service $service)
    {
        $validated = $request->validated();

        if ($validated['status'] == 'completado') {
            $validated['completed_at'] = now()->toDateString();
        }

        $result = $service->update($validated);

        if ($result) {
            $message = 'Servicio actualizado correctamente';
            $status = 200;
            $error = false;
        } else {
            $message = 'Error al actualizar el servicio';
            $status = 400;
            $error = true;
        }


        return response()->json([
            'error' => $error,
            'message' => $message,
            'status' => $status,
            'service' => [
                'id' => $service->id,
                'client_name' => $service->client->name,
                'collaborator_name' => $service->collaborator->name,
                'address' => $service->address,
                'observations' => $service->observations,
                'scheduled_at' => $service->scheduled_at->format('d M Y'),
                'status' => $service->status,
                'completed_at' => $service->completed_at->format('d M Y') ?? 'Pendiente',
            ]
        ]);
    }

}
