<?php

namespace App\Http\Resources\OfficeSettings;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfficeSettingsResource extends JsonResource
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
            'commission'=>$this->commission ? $this->commission : 0,
            'min_cost'=>$this->min_cost ? $this->min_cost : 0,
            'kl_cost'=>$this->kl_cost ? $this->kl_cost : 0,
            'min_balance'=>$this->min_balance ? $this->min_balance : 0,
        ];
    }
}
