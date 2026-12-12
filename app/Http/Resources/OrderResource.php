<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'total_amount' => $this->total_amount,
            'status' => $this->status,
            'items' => $this->whenLoaded('items'),
        ];
    }
}
