<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateProductRequest;
use App\Http\Requests\Update\UpdateProductRequest;
use App\Models\Category;
use App\Models\InventoryMovements;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query();

        if ($request->filled('search')) {
            $products->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('price', 'like', '%' . $request->search . '%')
                    ->orWhere('stock', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $products->where('category_id', $request->category);
        }

        if ($request->filled('supplier')) {
            $products->where('supplier_id', $request->supplier);
        }

        $categories = Category::select('id', 'name')->get();
        $suppliers = Supplier::select('id', 'name')->get();

        $products = $products->orderBy('id', 'desc')->paginate(5)->appends($request->query());

        return view('modules.products.products', compact('products', 'categories', 'suppliers'));
    }





    public function list() : JsonResponse
    {
        $products = Product::select('id', 'name', 'price', 'stock')->get();
        return response()->json($products);
    }








    public function update(UpdateProductRequest $request, Product $product)
    {
        $validate = $request->validated();

        // Calcular diferencia
        $diferencia = $validate['stock'] - $product->stock;

        if ($diferencia > 0) {
            $type = 'entrada';
            $cantidad = $diferencia;
        } elseif ($diferencia < 0) {
            $type = 'salida';
            $cantidad = abs($diferencia);
        } else {
            // No hay cambio en stock
            $product->update($validate);

            return response()->json([
                'error' => false,
                'message' => 'Producto actualizado sin cambios en stock',
                'product' => $this->formatProductResponse($product)
            ], 200);
        }

        // Actualizar producto
        $product->update($validate);

        // Registrar movimiento en historial
        InventoryMovements::create([
            'product_id' => $product->id,
            'type' => $type,
            'quantity' => $cantidad,
            'notes' => 'Ajuste manual de inventario en edición de producto',
            'movement_date' => now(),
        ]);

        return response()->json([
            'error' => false,
            'message' => 'Producto actualizado con éxito',
            'product' => $this->formatProductResponse($product)
        ], 200);
    }

    private function formatProductResponse(Product $product)
    {
        return [
            'name' => $product->name,
            'description' => $product->description,
            'stock' => $product->stock,
            'price' => $product->price,
            'category' => $product->category->name ?? null,
            'supplier' => $product->supplier->name ?? null
        ];
    }









    public function show(Product $product)
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => $product->stock,
            'supplier_id' => $product->supplier?->id,
            'category_id' => $product->category?->id
        ]);
    }


    public function create(CreateProductRequest $request)
    {
        $validated = $request->validated();

        $validated['price'] = floatval($validated['price']);
        $product = Product::create($validated);


        // Registramos la entrada del produto
        InventoryMovements::create([
            'product_id' => $product->id,
            'type' => 'entrada',
            'quantity' => $product->stock,
            'notes' => 'Registro de un producto'
        ]);


        if ($product) {

            return response()->json([
                'error' => false,
                'message' => 'Producto creado con exito',
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'category' => $product->category->name,
                    'supplier' => $product->supplier->name
                ]
            ], 201);

        }


        return response()->json([
            'error' => true,
            'message' => 'Error al crear el producto'
        ], 500);
    }


    public function delete(Product $product)
    {
        if ($product->sales()->count() > 0 || $product->orders()->count() > 0) {
            $response = [
                'error' => true,
                'message' => 'El producto tiene pedidos relacionados. No se puede eliminar'
            ];

            return response()->json($response, 400);
        }

        $result = $product->delete();

        if ($result) {
            $error = false;
            $message = 'Producto eliminado exitosamente';
            $status = 200;
        } else {
            $error = true;
            $message = 'Error al eliminar el producto';
            $status = 400;
        }

        return response()->json([
            'error' => $error,
            'message' => $message
        ], $status);
    }
}
