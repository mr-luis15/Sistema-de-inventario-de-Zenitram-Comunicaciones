<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreatePlanRequest;
use App\Http\Requests\Update\UpdatePlanRequest;
use App\Http\Services\PlanService;
use App\Models\Plan;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index() : View
    {
        $plans = Plan::withCount('services')->paginate(10);
        return view('modules.plans.plans', compact('plans'));
    }


    public function list() : JsonResponse
    {
        $plans = Plan::select('id', 'name')->get();
        return response()->json($plans);
    }




    public function update(UpdatePlanRequest $request, Plan $plan) : JsonResponse
    {
        $validate = $request->validated();

        $result = $plan->update([
            'name' => $validate['name'],
            'description' => $validate['description'],
            'price' => $validate['price'],
            'speed' => $validate['speed']
        ]);

        try {

            if ($result) {
                return response()->json([
                    'error' => false,
                    'message' => 'Usuario actualizado exitosamente',
                    'plan' => $plan
                ]);
            }

            return response()->json([
                'error' => true,
                'message' => 'Hubo un error al actualizar el usuario',
                'plan' => $plan
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'error' => true,
                'message' => 'Hubo un error: ' . $e->getMessage()
            ]);
        }
    }



    public function show(Plan $plan) : JsonResponse
    {
        return response()->json([
            'id' => $plan->id,
            'name' => $plan->name,
            'description' => $plan->description,
            'folio' => $plan->folio,
            'price' => $plan->price,
            'speed' => $plan->speed
        ]);
    }



    public function create(CreatePlanRequest $request) : JsonResponse
    {
        $validate = $request->validated();
        $folio = PlanService::generateFolio();

        try {

            $plan = Plan::create([
                'name' => $validate['name'],
                'description' => $validate['description'],
                'price' => $validate['price'],
                'speed' => $validate['speed'],
                'folio' => $folio
            ]);

            return response()->json([
                'error' => false,
                'message' => 'Plan creado exitosamente.',
                'plan' => $plan
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'error' => true,
                'message' => "Hubo un error: " . $e->getMessage()
            ]);
        }
    }


    public function delete(Plan $plan) : JsonResponse
    {
        if ($plan->services->count() > 0) {
            return response()->json([
                'error' => true,
                'message' => 'No se puede eliminar este plan porque ya tiene servicios relacionados'
            ]);
        }

        if ($plan->delete()) {
            $error = false;
            $message = 'Plan eliminado exitosamente';
        } else {
            $error = true;
            $message = 'Hubo un error al eliminar el plan';
        }

        return response()->json([
            'error' => $error,
            'message' => $message
        ]);
    }
}
