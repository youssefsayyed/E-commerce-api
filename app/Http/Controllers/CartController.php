<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartItemResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function store(AddToCartRequest $request)
    {
        $validated = $request->validated();
        // access the user cart
        $cart = $request->user()->cart;

        return DB::transaction(function() use($validated,$cart){
            //check the product exists or not
            $product = Product::where('id',$validated['product_id'])->lockForUpdate()->first();
            if(!$product){
            return ApiResponse::send(404,false,'Product cannot be found');
            }

            //check for existing item in cart or not
            $existingItem = $cart->cartItems()->where('product_id',$validated['product_id'])->lockForUpdate()->first();
            $newQuantity = $existingItem 
                ? $existingItem->quantity + $validated['quantity'] 
                : $validated['quantity'];

            // check stock availability    
            if($newQuantity > $product->stock){
                return ApiResponse::send(422,false,'Requested quantity exceeds available stock');
            }

            //if item exists in cart
            if($existingItem){
                $existingItem->quantity = $newQuantity;
                $existingItem->save();
                return ApiResponse::send(200,true,'Your product is updated',$existingItem);
            }
            //if item not exist in cart
            $cartItem = $cart->cartItems()->create([
                'product_id' => $product->id,
                'quantity' => $newQuantity
            ]);
            return ApiResponse::send(201,true,'You added a new product',$cartItem);

        });
        
    }

    public function index(Request $request)
    {
        $cart = $request->user()->cart;

        $allCartItems = $cart->cartItems()->with('productIncludingTrashed')->get();
        $total = $cart->total;
        $data = [
            'items' => CartItemResource::collection($allCartItems),
            'total' => $total 
        ];
        return ApiResponse::send(200,true,'Cart retrieved successfully',$data);
    }

    public function update(UpdateCartItemRequest $request, $id)
    {
        $validated = $request->validated();
        $cart = $request->user()->cart;

        return DB::transaction(function() use($validated, $cart,$id){
            $existingItem = $cart->cartItems()->where('id',$id)->lockForUpdate()->first();

            if(!$existingItem){
                return ApiResponse::send(404,false,'Cart item cannot be found');
            }

            $product = Product::withTrashed()->where('id',$existingItem->product_id)->lockForUpdate()->first();
            if(!$product || $product->trashed()){
                return ApiResponse::send(422,false,'Product is unavailable');
            }

            if($validated['quantity'] > $product->stock){
                return ApiResponse::send(422,false,'Requested quantity exceeds available stock');
            }

            $existingItem->quantity = $validated['quantity'];
            $existingItem->save();
            return ApiResponse::send(200,true,'Quantity updated successfully',new CartItemResource($existingItem));
        });
    }

    public function destroy(Request $request, $id)
    {
        $cart = $request->user()->cart;

        return DB::transaction(function() use($request, $cart, $id){
            $item = $cart->cartItems()->where('id',$id)->lockForUpdate()->first();

            if(!$item){
                return ApiResponse::send(404,false,'Item cannot be found');
            }

            $item->delete();
            return ApiResponse::send(200,true,'Item is deleted successfully');
        });
        
    }
}
