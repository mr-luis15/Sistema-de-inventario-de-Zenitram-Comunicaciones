<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreatePlanRequest;
use App\Http\Requests\Update\UpdatePlanRequest;
use App\Models\Plan;
use App\Services\PlanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $plans = Plan::query();

        if ($request->filled('search')) {
            $plans->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%')
                    ->orWhere('price', 'like', '%' . $request->search . '%')
                    ->orWhere('speed', 'like', '%' . $request->search . '%')
                    ->orWhere('folio', 'like', '%' . $request->search . '%');
            });
        }
        $plans = $plans->orderBy('id', 'desc')->paginate(5)->appends($request->query());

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
    }


    public function delete(Plan $plan) : JsonResponse
    {
        if ($plan->suscriptions()->count() > 0) {
            return response()->json([
                'error' => true,
                'message' => 'No se puede eliminar este plan porque ya tiene suscripciones relacionadas'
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
