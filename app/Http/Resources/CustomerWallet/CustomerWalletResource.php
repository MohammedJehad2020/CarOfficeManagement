<?php

namespace App\Http\Resources\CustomerWallet;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerWalletResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'customer_id'=> $this->customer_id ? $this->customer_id : 0,
            'amount'=> $this->amount ? $this->amount : 0,
            'currency'=> $this->currency ? $this->currency : 0,
        ];
    }
}
