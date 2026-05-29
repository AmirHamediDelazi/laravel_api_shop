<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->user->name,
            'status' => $this->status,
            'total_amount' => $this->total_amount,
            'delivery_amount' => $this->delivery_amount,
            'payment_status' => $this->payment_status,
        ];
    }
}
