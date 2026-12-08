<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function store(ProductRequest $request)
    {
        $validated = $request->validated();
        $product = Product::create([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
        ]);
        return ApiResponse::send(201,true,'You Added a new product',$product);
    }

    
    public function index()
    {
        $products = Product::select('name','category_id','price','stock')
        ->with('category:id,name')->paginate(10);
        return ApiResponse::send(200,true,'All products',$products);
    }

    public function show($id)
    {
        $product = Product::select('name','category_id','price','stock')->with('category:id,name')->find($id);
        if(!$product){
            return ApiResponse::send(404,false,'this product cannot found');
        }
         return ApiResponse::send(200,true,'Product found',$product);
    }

    public function update(ProductUpdateRequest $request, $id)
    {
        $product = Product::find($id);
        if(!$product){
            return ApiResponse::send(404,false,'cannot be found');

        }
        $validated = $request->validated();
        $product->update($validated);
        return ApiResponse::send(200,true,'Product Updated',$product);
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if(!$product){
            return ApiResponse::send(404,false,'cannot be found');
        }
        $count = $product->cartItems()->count();
        $product->delete();
        if($count > 0){
            return ApiResponse::send(200,true,'Product deleted successfully, but this product exists in {$count} customer carts.',$product);
        }
        return ApiResponse::send(200,true,'Product deleted successfully',$product);

    }
}
