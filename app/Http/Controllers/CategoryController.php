<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateCategoryRequest;
use App\Http\Requests\Delete\DeleteCategoryRequest;
use App\Http\Requests\Update\UpdateCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id', 'desc')->withCount('products')->paginate(10);
        return view('modules.categories.categories', compact('categories'));
    }


    public function list()
    {
        $categories = Category::select('id', 'name')->get();
        return response()->json($categories, 200);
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

        if ($result) {
            $message = 'Categoria actualizada exitosamente';
            $error = false;
            $status = 200;
        } else {
            $message = 'La categoria no pudo ser actualizada';
            $error = true;
            $status = 400;
            $category = null;
        }

        return response()->json([
            'error' => $error,
            'message' => $message,
            'category' => $category
        ], $status);
    }




    public function create(CreateCategoryRequest $request)
    {
        $validate = $request->validated();
        $category = Category::create($validate);

        if ($category) {
            $message = 'Categoria creada exitosamente';
            $error = false;
            $status = 201;
        } else {
            $message = 'La categoria no pudo ser creada';
            $error = true;
            $status = 400;
            $category = null;
        }

        return response()->json([
            'error' => $error,
            'message' => $message,
            'category' => $category
        ], $status);
    }






    public function delete(DeleteCategoryRequest $request, Category $category)
    {
        $result = $category->delete();

        if ($result) {
            $error = false;
            $message = 'Categoria eliminada exitosamente';
            $status = 200;
        } else {
            $error = true;
            $message = 'No se ha podido eliminar la categoria';
            $status = 400;
        }

        return response()->json([
            'error' => $error,
            'message' => $message,
        ], $status);
    }
}
