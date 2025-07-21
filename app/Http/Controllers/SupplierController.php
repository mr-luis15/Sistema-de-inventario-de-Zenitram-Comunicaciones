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

        return view('suppliers.index', compact('suppliers'));
    }



    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $validatedData = $request->validated();

        $supplier->name = $validatedData['name'];
        $supplier->email = strtolower($validatedData['email']);
        $supplier->phone = $validatedData['phone'];
        $supplier->address = $validatedData['address'];
        $supplier->city = $validatedData['city'];
        $supplier->state = $validatedData['state'];
        $supplier->prefix = $validatedData['prefix'];
        $supplier->country = $validatedData['country'];

        try {

            $result = $supplier->update();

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
        // return response()->json([
            // 'message' => 'Hola'
        // ]);
    
        $validatedData = $request->validated();

        $supplier = new Supplier();
        $supplier->name = $validatedData['name'];
        $supplier->email = $validatedData['email'];
        $supplier->phone = $validatedData['phone'];
        $supplier->address = $validatedData['address'];
        $supplier->city = $validatedData['city'];
        $supplier->state = $validatedData['state'];
        $supplier->prefix = $validatedData['prefix'];
        $supplier->country = $validatedData['country'];

        $result = $supplier->save();

        try {

            if ($result) {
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
        // return view('layouts.modals.form-supplier-modal');
    }


    public function delete(Supplier $supplier)
    {
        try {
            $supplier->delete();

            return response()->json([
                'error' => false,
                'message' => 'Proveedor eliminado exitosamente.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error al eliminar el proveedor: ' . $e->getMessage(),
            ], 500);
        }
    }
}
