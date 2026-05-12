<?php

namespace App\Http\Resources\Waiting;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WaitingResource extends JsonResource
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
            'order_id'=> $this->order_id,
            'start_time'=>$this->start_time ? $this->start_time : '',
            'end_time'=>$this->end_time ? $this->end_time : '',
            'location_long'=>$this->location_long ? $this->location_long : '',
            'location_lat'=>$this->location_lat ? $this->location_lat : '',
            'waiting_time'=>$this->waiting_time ? $this->waiting_time : 0,
        ];
    }
}
