<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateProductRequest;
use App\Http\Requests\Update\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index() : View
    {
        $products = Product::orderBy('id', 'desc')->paginate(10);
        return view('modules.products.products', compact('products'));
    }




    public function list() : JsonResponse
    {
        $products = Product::select('id', 'name', 'price', 'stock')->get();
        return response()->json($products);
    }




    public function update(UpdateProductRequest $request, Product $product) {

        $validate = $request->validated();
        $product->update($validate);

        return response()->json([
            'error' => false,
            'message' => 'Producto actuaizado con exito',
            'product' => [
                'name' => $product->name,
                'description' => $product->description,
                'stock' => $product->stock,
                'price' => $product->price,
                'category' => $product->category->name,
                'supplier' => $product->supplier->name
            ]
        ], 200);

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
        $result = $product->delete();

        if ($result) {
            $error = false;
            $message = 'Producto eliminado exitosamente';
        } else {
            $error = true;
            $message = 'Error al eliminar el producto';
        }

        return response()->json([
            'error' => $error,
            'message' => $message
        ], 500);
    }
}
