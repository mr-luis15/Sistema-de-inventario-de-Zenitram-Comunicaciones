<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::select('id', 'name', 'email', 'phone', 'address', 'city', 'state', 'country', 'prefix')
            ->orderBy('id', 'desc')->get();

        return view('modules.suppliers.suppliers', compact('suppliers'));
    }


    public function list()
    {
        $suppliers = Supplier::select('id', 'name')->get();

        return response()->json([
            'error' => false,
            'suppliers' => $suppliers
        ], 200);
    }


    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $validate = $request->validated();
        $validate['email'] = strtolower($validate['email']);
        $result = $supplier->update($validate);

        try {

            if ($result) {
                return response()->json([
                    'error' => false,
                    'message' => 'Proveedor actualizado exitosamente.',
                    'supplier' => $supplier
                ], 200);
            }

            return response()->json([
                'error' => true,
                'message' => 'Error al actualizar el proveedor.'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error al actualizar el proveedor: ' . $e->getMessage(),
            ], 500);
        }
    }




    public function show(Supplier $supplier)
    {
        return response()->json([
            'error' => false,
            'supplier' => $supplier
        ], 200);
    }




    public function create(CreateSupplierRequest $request)
    {
        $validate = $request->validated();
        $validate['email'] = strtolower($validate['email']);
        $supplier = Supplier::create($validate);

        try {

            if ($supplier) {
                return response()->json([
                    'error' => false,
                    'message' => 'Proveedor creado exitosamente.',
                    'supplier' => $supplier
                ], 201);
            }

            return response()->json([
                'error' => true,
                'message' => 'Error al crear el proveedor.'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error al crear el proveedor: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function delete(Supplier $supplier)
    {
        $result = $supplier->delete();

        if ($result) {
            $error = false;
            $message = 'Proveedor eliminado exitosamente.';
        } else {
            $error = true;
            $message = 'Error al eliminar el proveedor.';
        }

        return response()->json([
            'error' => $error,
            'message' => $message
        ]);
    }
}
