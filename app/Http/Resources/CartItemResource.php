<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'product' =>[
                'name'  => $this->productIncludingTrashed->name,
                'price' => $this->productIncludingTrashed->price
            ],
            'quantity' => $this->quantity,
            'subtotal' => $this->subtotal,
            'is_available' => !$this->productIncludingTrashed->trashed()
            
        ];
    }
}
