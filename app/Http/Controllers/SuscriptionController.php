<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateSuscriptionRequest;
use App\Http\Requests\Delete\DeleteSuscriptionRequest;
use App\Http\Requests\Update\UpdateSuscriptionRequest;
use App\Models\Suscription;
use App\Services\SuscriptionService;

class SuscriptionController extends Controller
{
    public function index()
    {
        $suscriptions = Suscription::orderBy('id', 'desc')->paginate(10);
        return view('modules.suscriptions.suscriptions', compact('suscriptions'));
    }



    public function create(CreateSuscriptionRequest $request)
    {
        $validated = $request->validated();
        $suscription = SuscriptionService::create($validated);

        $suscription->refresh();

        return response()->json([
            'error' => false,
            'message' => 'La suscripción se ha registrado exitosamente',
            'service' => [
                'id' => $suscription->id,
                'status' => $suscription->status,
                'plan_name' => $suscription->plan->name,
                'client_name' => $suscription->client->name,
                'suscription_number' => $suscription->suscription_number,
                'start_date' => $suscription->start_date,
                'end_date' => $suscription->end_date ?? 'No terminado'
            ]
        ], 201);
    }




    public function delete(DeleteSuscriptionRequest $request, Suscription $suscription)
    {
        if ($suscription->delete()) {
            $error = false;
            $message = 'Se ha eliminado la suscripción correctamente';
        } else {
            $error = true;
            $message = 'Se ha producido un error al eliminar la suscripción';
        }

        return response()->json([
            'error' => $error,
            'message' => $message
        ]);
    }



    public function show(Suscription $suscription)
    {
        return response()->json([
            'suscription' => [
                'id' => $suscription->id,
                'status' => $suscription->status,
                'plan_name' => $suscription->plan->name,
                'client_name' => $suscription->client->name,
                'suscription_number' => $suscription->suscription_number,
                'start_date' => $suscription->start_date,
                'end_date' => $suscription->end_date,
                'client_id' => $suscription->client->id,
                'plan_id' => $suscription->plan->id
            ]
        ]);
    }



    public function update(UpdateSuscriptionRequest $request, Suscription $suscription)
    {
        $validated = SuscriptionService::setDateByStatus($request->validated());
        $result = $suscription->update($validated);

        if ($result) {
            $error = false;
            $message = 'Se ha actualizado la suscripción correctamente';
        } else {
            $error = true;
            $message = 'Se ha producido un error al actualizar la suscripción';
        }

        $suscription->refresh();

        return response()->json([
            'error' => $error,
            'message' => $message,
            'suscription' => [
                'id' => $suscription->id,
                'status' => $suscription->status,
                'plan_name' => $suscription->plan->name,
                'client_name' => $suscription->client->name,
                'suscription_number' => $suscription->suscription_number,
                'start_date' => $suscription->start_date,
                'end_date' => $suscription->end_date ?? 'No terminado'
            ]
        ]);
    }





    public function list()
    {
        $subscriptions = Suscription::all();

        return response()->json([
            'subscriptions' => $subscriptions
        ]);
    }
}
