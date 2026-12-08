<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {

        return DB::transaction(function () use($request){
            $cart = $request->user()->cart;
            if(!$cart->cartItems()->exists()){
                return ApiResponse::send(422,false,'Cannot be processed, your cart is empty');
            }

            $cartItems = $cart->cartItems()->with('productIncludingTrashed')->get();

            $total = 0;
            $allProducts = [];
            foreach ($cartItems as $item) {
                $product = Product::withTrashed()->where('id',$item->product_id)->lockForUpdate()->first();
                if(!$product || $product->trashed()){
                    return ApiResponse::send(422,false,'Cannot be processed, there is an unavailable product');
                }

                if($item->quantity > $product->stock){
                    return ApiResponse::send(422,false,'Requested quantity exceeds available stock');
                }

                $subTotal = $item->quantity * $product->price;
                $total += $subTotal;

                $allProducts[$product->id] = $product;
            }

            $order = $request->user()->orders()->create([
                'total_price' => $total
            ]);

            foreach ($cartItems as $item) {
                $product = $allProducts[$item->product_id];

                $order->orderItems()->create([
                    'product_id'   => $item->product_id,
                    'product_name' => $product->name,
                    'quantity'     => $item->quantity,
                    'unit_price'   => $product->price
                ]);
                
                $product->stock -= $item->quantity;
                $product->save(); 
            }

            $cart->cartItems()->delete();

            return ApiResponse::send(201,true,'You have checkout successfully, your order is pending');
        });

    }
}
