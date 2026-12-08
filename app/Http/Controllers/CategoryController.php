<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(CategoryRequest $request)
    {
        $validated = $request->validated();
        $category = Category::create([
            'name' => $validated['name']
        ]);
        return ApiResponse::send(201,true,'You have added a category',$category);
    }

    public function index()
    {
        $categories = Category::all();

        return ApiResponse::send(200,true,'categories retrieved successfully',$categories);
    }

    public function show($id)
    {
        $category = Category::find($id);
        if(!$category){
            return ApiResponse::send(404,false,'category cannot be found',$category);
        }
        return ApiResponse::send(200,true,'category retrieved successfully',$category);
    }

    public function update(CategoryUpdateRequest $request, $id)
    {
        $category = Category::find($id);
        if(!$category){
            return ApiResponse::send(404,false,'category cannot be found',$category);
        }
        $validated = $request->validated();
        $category->name = $validated['name'];
        $category->save();
        return ApiResponse::send(200,true,'category updated',$category);

    }

    public function destroy($id)
    {
        $category = Category::find($id);
        if(!$category){
            return ApiResponse::send(404,false,'category cannot be found',$category);
        }elseif ($category->products()->exists()) {
            return ApiResponse::send(409,false,'Cannot delete category because it has associated products');
        }
        $category->delete();
        return ApiResponse::send(200,true,'category deleted',$category);
    }
}
