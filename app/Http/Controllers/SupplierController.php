<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateSupplierRequest;
use App\Http\Requests\Delete\DeleteSupplierRequest;
use App\Http\Requests\Update\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $supplier = Supplier::query();

        if ($request->filled('search')) {
            $supplier->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%')
                    ->orWhere('prefix', 'like', '%' . $request->search . '%')
                    ->orWhere('country', 'like', '%' . $request->search . '%')
                    ->orWhere('state', 'like', '%' . $request->search . '%')
                    ->orWhere('city', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            });
        }

        $suppliers = $supplier->orderBy('id', 'desc')->paginate(5)->appends($request->query());

        return view('modules.suppliers.suppliers', compact('suppliers'));
    }


    public function list()
    {
        $suppliers = Supplier::select('id', 'name')->get();
        return response()->json($suppliers, 200);
    }


    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $validate = $request->validated();
        $validate['email'] = strtolower($validate['email']);
        $result = $supplier->update($validate);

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

    }


    public function delete(DeleteSupplierRequest $request, Supplier $supplier)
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
