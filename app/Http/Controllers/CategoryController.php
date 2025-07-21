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
        return view('categories.index', compact('categories'));
    }



    public function show(Category $category) {
        return response()->json([
            'error' => false,
            'category' => $category
        ], 200);
    }





    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $validatedData = $request->validated();
        $category->name = $validatedData['name'];
        $category->description = $validatedData['description'];

        try {

            $result = $category->update();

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
        $validatedData = $request->validated();

        $category = new Category();
        $category->name = $validatedData['name'];
        $category->description = $validatedData['description'];

        try {

            $result = $category->save();

            if ($result) {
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

        try {

            if ($result) {
                return response()->json([
                    'error' => false,
                    'message' => 'La categoria se ha eliminado exitosamente',
                ], 200);
            }

            return response()->json([
                'error' => true,
                'message' => 'No se ha podido eliminar la categoria',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error al eliminar la categoria: ' . $e->getMessage(),
            ], 500);
        }
    }
}
