<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateServiceRequest;
use App\Http\Requests\Update\UpdateServiceRequest;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\User;

class ServiceController extends Controller
{


    public function index(Request $request)
    {
        $services = Service::query();

        
        if ($request->filled('search')) {
            $services->where(function ($query) use ($request) {
                $query->where('address', 'like', '%' . $request->search . '%');
            });
        }
        

        if ($request->filled('client')) {
            $services->where('client_id', $request->client);
        }

        if ($request->filled('collaborator')) {
            $services->where('collaborator_id', $request->collaborator);
        }

        if ($request->filled('status')) {
            $services->where('status', $request->status);
        }

        $clients = User::select('id', 'name')->where(['role' => 'Cliente'])->get();
        $collaborators = User::select('id', 'name')->where(['role' => 'Colaborador'])->get();
        $services = $services->orderBy('id', 'desc')->paginate(5)->appends($request->query());

        return view('modules.services.services', compact('services', 'clients', 'collaborators'));
    }








    public function modifyStatus(Request $request, Service $service)
    {

        $validated = $request->validate([
            'status' => 'required',
            'collaborator_observations' => 'nullable|string',
            'scheduled_date' => 'nullable|date',
            'scheduled_time' => 'nullable|date_format:H:i'
        ]);

        // return response()->json(['status' => $service->status]);

        if ($service->status !== 'pendiente' && $service->status !== 'reprogramado')
        {
            $status = 400;
            $response = [
                'message' => 'Este servicio ya fue procesado',
                'error' => true
            ];

            return response()->json($response, $status);
        }


        if ($validated['status'] === 'completado') {

            $service->status = $validated['status'];
            $service->collaborator_observations = $validated['collaborator_observations'];
            $service->completed_at = now();


            if ($service->save())
            {
                $status = 200;
                $response = [
                    'error' => false,
                    'message' => 'El servicio ha sido marcado como completado',
                    'service' => $service
                ];
            } else {
                $status = 400;
                $response = [
                    'error' => true,
                    'message' => 'Error al marcar el servicio'
                ];
            }

            return response()->json($response, $status);
        }


        if ($validated['status'] === 'reprogramado') {

            $service->status = $validated['status'];
            $service->collaborator_observations = $validated['collaborator_observations'];
            $scheduled_at = $validated['scheduled_date'] . ' ' . $validated['scheduled_time'] . ':00';
            $service->scheduled_at = $scheduled_at;


            if (!Carbon::parse($service->scheduled_at)->isAfter(Carbon::today()))
            {
                $status = 400;
                $response = [
                    'error' => true,
                    'message' => 'No puedes reprogramar el servicio a una fecha anterior a la fecha actual',
                ];

                return response()->json($response, $status);
            }


            if ($service->save())
            {
                $status = 200;
                $response = [
                    'error' => false,
                    'message' => 'El servicio ha sido marcado como reprogramado'
                ];
            } else {
                $status = 400;
                $response = [
                    'error' => true,
                    'message' => 'Error al marcar el servicio'
                ];
            }

            return response()->json($response, $status);

        }


        if ($validated['status'] === 'cancelado') {
            $service->status = $validated['status'];
            $result = $service->save();

            if ($result) {
                $status = 200;
                $response = [
                    'error' => false,
                    'message' => 'El servicio ha sido cancelado',
                    'serviceStatus' => $service->status
                ];
            } else {
                $status = 400;
                $response = [
                    'error' => true,
                    'message' => 'Error al cancelar el servicio'
                ];
            }

            return response()->json($response, $status);
        }
    }




    public function store(CreateServiceRequest $request)
    {
        $validated = $request->validated();
        $scheduled_at = $validated['scheduled_date'] . ' ' . $validated['scheduled_time'] . ':00';


        if (!Carbon::parse($scheduled_at)->isAfter(Carbon::today()))
        {
            $status = 400;
            $response = [
                'error' => true,
                'message' => 'No puedes programar un servicio a una fecha anterior a la fecha actual',
            ];

            return response()->json($response, $status);
        }


        $service = Service::create([
            'client_id' => $validated['client_id'],
            'collaborator_id' => $validated['collaborator_id'],
            'address' => $validated['address'],
            'client_observations' => $validated['client_observations'],
            'scheduled_at' => $scheduled_at,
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
                'client_observations' => $service->client_observations,
                'scheduled_date' => $service->scheduled_at->format('d M Y'),
                'scheduled_time' => $service->scheduled_at->format('H:i'),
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
                'client_observations' => $service->client_observations,
                'scheduled_date' => $service->scheduled_at->format('Y-m-d'),
                'scheduled_time' => $service->scheduled_at->format('H:i'),
                'status' => $service->status,
                'completed_at' => $service->completed_at ?? 'Pendiente'
            ]
        ], 200);
    }



    public function update(UpdateServiceRequest $request, Service $service)
    {
        $validated = $request->validated();
        $scheduled_at = $validated['scheduled_date'] . ' ' . $validated['scheduled_time'] . ':00';

        if (!Carbon::parse($scheduled_at)->isAfter(Carbon::today()))
        {
            $status = 400;
            $response = [
                'error' => true,
                'message' => 'No puedes programar un servicio a una fecha anterior a la fecha actual',
            ];

            return response()->json($response, $status);
        }

        $result = $service->update([
            'client_id' => $validated['client_id'],
            'collaborator_id' => $validated['collaborator_id'],
            'address' => $validated['address'],
            'client_observations' => $validated['client_observations'],
            'scheduled_at' => $scheduled_at,
        ]);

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
                'client_observations' => $service->client_observations,
                'scheduled_date' => $service->scheduled_at->format('d M Y'),
                'scheduled_time' => $service->scheduled_at->format('H:i'),
                'status' => $service->status,
                'completed_at' => $service->completed_at?->format('d M Y') ?? 'Pendiente',
            ]
        ]);
    }










    public function serviceInfo(Service $service)
    {
        $service->load('collaborator');
        return view('modules.services.show', compact('service'));
    }
}
