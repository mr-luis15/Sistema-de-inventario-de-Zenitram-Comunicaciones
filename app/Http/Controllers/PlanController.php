<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePlanRequest;
use App\Http\Requests\UpdatePlanRequest;
use App\Models\Plan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index() : View
    {
        $plans = Plan::orderBy('id', 'desc')->get();
        return view('modules.plans.plans', compact('plans'));
    }


    public function update(UpdatePlanRequest $request, Plan $plan) : JsonResponse
    {
        $validate = $request->validated();

        $result = $plan->update([
            'name' => $validate['name'],
            'description' => $validate['description'],
            'price' => $validate['price']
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
            'price' => $plan->price
        ]);
    }



    public function create(CreatePlanRequest $request) : JsonResponse
    {
        $validate = $request->validated();

        $last_folio = Plan::max('folio');
        $folio = $last_folio ? $last_folio + 1 : 1000;

        try {

            $plan = Plan::create([
                'name' => $validate['name'],
                'description' => $validate['description'],
                'price' => $validate['price'],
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
        try {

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
        } catch (\Exception $e) {

            return response()->json([
                'error' => true,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}
