<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use GuzzleHttp\Promise\Create;
use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        return view('modules.categories.categories', compact('categories'));
    }



    public function list()
    {
        $categories = Category::select('id', 'name')->get();

        return response()->json([
            'error' => false,
            'categories' => $categories
        ], 200);
    }



    public function show(Category $category)
    {
        return response()->json([
            'error' => false,
            'category' => $category
        ], 200);
    }





    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $validate = $request->validated();
        $result = $category->update($validate);

        try {

            if ($result) {
                return response()->json([
                    'error' => false,
                    'message' => 'Categoria actualizada exitosamente',
                    'category' => $category
                ], 200);
            }

            return response()->json([
                'error' => true,
                'message' => 'No se ha podido actualizar la categoria',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error al actualizar la categoria: ' . $e->getMessage(),
            ], 500);
        }
    }




    public function create(CreateCategoryRequest $request)
    {
        $validate = $request->validated();
        $category = Category::create($validate);

        try {

            if ($category) {
                return response()->json([
                    'error' => false,
                    'message' => 'Categoria creada exitosamente',
                    'category' => $category
                ], 201);
            }

            return response()->json([
                'error' => true,
                'message' => 'No se ha podido crear la categoria',
            ], 400);
        } catch (\Exception $e) {

            return response()->json([
                'error' => true,
                'message' => 'Error al crear la categoria: ' . $e->getMessage(),
            ], 500);
        }
    }






    public function delete(Category $category)
    {
        $result = $category->delete();

        if ($result) {
            $error = false;
            $message = 'Categoria eliminada exitosamente';
        } else {
            $error = true;
            $message = 'No se ha podido eliminar la categoria';
        }

        return response()->json([
            'error' => $error,
            'message' => $message,
        ], 400);
    }
}
