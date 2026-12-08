<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\AdminOrderResource;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['orderItems','user'])->paginate(10);
        return ApiResponse::send(200,true,'All orders', AdminOrderResource::collection($orders));
    }

    public function show($id)
    {
        $order = Order::with(['orderItems','user'])->find($id);
        if(!$order){
            return ApiResponse::send(404,false,'Order cannot be found');
        }
        return ApiResponse::send(200,true,'Order retrieved successfully', new AdminOrderResource($order));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        $order = Order::find($id);
        if(!$order){
            return ApiResponse::send(404,false,'Order cannot be found');
        }

        $newStatus = $request->validated()['status'];

        $allowedTransition = [
            'pending'    => ['processing','cancelled'],
            'processing' => ['shipped','cancelled'],
            'shipped'    => ['out_for_delivery'],
            'out_for_delivery' => ['delivered'],
            'delivered' => [],
            'cancelled' => []
        ];

        $allowedStatus = $allowedTransition[$order->status];

        if(! in_array($newStatus, $allowedStatus)){
            return ApiResponse::send(422,false,'Invalid order status transition');
        }

        $order->status = $newStatus;
        $order->save();
        return ApiResponse::send(200,true,'Order status updated successfully',$order);
    }
}
