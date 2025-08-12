<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateSuscriptionRequest;
use App\Http\Requests\Delete\DeleteSuscriptionRequest;
use App\Http\Requests\Update\UpdateSuscriptionRequest;
use App\Models\Plan;
use App\Models\Suscription;
use App\Models\User;
use App\Services\SuscriptionService;
use Illuminate\Http\Request;

class SuscriptionController extends Controller
{
    public function index(Request $request)
    {
        $suscriptions = Suscription::query();

        // return $request;

        if ($request->filled('search')) {

            $suscriptions->where(function ($query) use ($request) {
                $query->where('suscription_number', 'like', '%' . $request->search . '%')
                    ->orWhere('start_date', 'like', '%' . $request->search . '%')
                    ->orWhere('end_date', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('client')) {
            $suscriptions->where('client_id', $request->client);
        }

        if ($request->filled('plan')) {
            $suscriptions->where('plan_id', $request->plan);
        }

        if ($request->filled('status')) {
            $suscriptions->where('status', $request->status);
        }

        $clients = User::select('id', 'name')->where(['role' => 'Cliente'])->get();
        $plans = Plan::select('id', 'name')->get();

        $suscriptions = $suscriptions->orderBy('id', 'desc')->paginate(5)->appends($request->query());

        return view('modules.suscriptions.suscriptions', compact('suscriptions', 'clients', 'plans'));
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
                'start_date' => $suscription->start_date->format('d/m/Y'),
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
                'start_date' => $suscription->start_date->format('d/m/Y'),
                'end_date' => optional($suscription->end_date)->format('d/m/Y') ?? 'No terminado'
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
