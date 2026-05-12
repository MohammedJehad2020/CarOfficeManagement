<?php

namespace App\Http\Resources\Evaluation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class EvaluationResource extends JsonResource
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
            'order_id'=>$this->order_id ? $this->order_id : '',
            'driver'=>$this->driver_id ? $this?->driver?->name : '',
            'customer'=>$this->customer_id ? $this?->customer?->name : '',
            'office'=>$this->office_id ? $this?->office?->name : '',
            'rate'=>$this->rate ? $this?->rate : 0,
            'created_at' => App::getLocale() == 'ar' ? arabicDateTime($this->created_at->timestamp) : $this->created_at->format('Y M d H:i a'),
        ];
    }
}
