<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('orderItems')->paginate(10);
        return ApiResponse::send(200,true,'Orders',OrderResource::collection($orders));
    }

    public function show(Request $request, $id)
    {
        $order = $request->user()->orders()->with('orderItems')->find($id);
        if(!$order){
            return ApiResponse::send(404,false,'Order cannot be found');
        }

        return ApiResponse::send(200,true,'Order retrieved successfully', new OrderResource($order));

    }
}
