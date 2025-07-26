<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use GuzzleHttp\Handler\Proxy;
use GuzzleHttp\Promise\Create;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();
        return view('modules.products.products', compact('products'));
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
        ]);

    }


    public function show(Product $product)
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => $product->stock,
            'supplier' => $product->supplier?->id,
            'category' => $product->category?->id
        ]);
    }


    public function create(CreateProductRequest $request)
    {
        $validate = $request->validated();
        $product = Product::create($validate);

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
            ]);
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
