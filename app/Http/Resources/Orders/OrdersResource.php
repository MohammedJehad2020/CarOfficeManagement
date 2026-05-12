<?php

namespace App\Http\Resources\Orders;

use App\Http\Resources\Review\ReviewResource;
use App\Http\Resources\Waiting\WaitingResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class OrdersResource extends JsonResource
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
            'invoice_number'=>$this->invoice_number ? $this->invoice_number : 0,
            'car_number_of_passengers'=>$this->number_of_passengers ? $this->number_of_passengers : 0,
            'customer_id'=>$this->customer_id ? (int)$this->customer_id : 0,
            'customer_name'=>$this->customer?->name ? $this->customer?->name : '',
            'customer_mobile'=>$this->customer?->mobile ? $this->customer?->mobile : '',
            'customer_image'=>$this->customer?->image ? asset('storage/uploads/customers-images/'.$this->customer?->image) : '',
            'driver_id'=>$this->driver_id ? (int)$this->driver_id : 0,
            'driver_name'=>$this->driver?->name ? $this->driver?->name : '',
            'driver_mobile'=>$this->driver?->mobile ? $this->driver?->mobile : '',
            'car_name'=>$this->driver?->category?->name ? t($this->driver?->category?->name) : '',
            'from_address'=>$this->address_from ? $this->address_from : '',
            'from_lon'=> $this->from_lon ? $this->from_lon : '',
            'from_lat'=> $this->from_lat ? $this->from_lat : '',
            'to_address'=>$this->address_to ? $this->address_to : '',
            'to_lon'=> $this->to_lon ? $this->to_lon : '',
            'to_lat'=> $this->to_lat ? $this->to_lat : '',
            'cost'=>$this->cost ? $this->cost : 0,
            'paid_amount'=>$this->paid_amount ? $this->paid_amount : 0,
            'customer_wallet_transactions'=>$this->wallet_transactions ? $this->wallet_transactions : 0,
            'driver_wallet_transactions'=>$this->driver_wallet_transactions ? $this->driver_wallet_transactions : 0,
            'distance'=>$this->distance ? number_format((double)$this->distance, 3, '.', '') : 0,
            'duration'=>$this->duration ? (double)$this->duration : 0,
            'commission_value'=>$this->commission_value ? $this->commission_value : 0,
            'driver_profit'=>$this->driver_profit ? (double)$this->driver_profit : 0,
            'status'=>$this->status ? (int)$this->status : 0,

            'accept_time'=>$this->accept_time ? $this->accept_time : '',
            'arrive_time'=>$this->arrive_time ? $this->arrive_time : '',
            'pickUp_time'=>$this->pickUp_time ? $this->pickUp_time : '',
            'pickOff_time'=>$this->pickOff_time ? $this->pickOff_time : '',
            'waiting_time'=>$this->waiting_time ? (int)$this->waiting_time : 0,
            'waiting_cost'=>$this->waiting_cost ? (double)$this->waiting_cost : 0,
            'created_at' => App::getLocale() == 'ar' ? arabicDateTime($this->created_at->timestamp) : $this->created_at->format('Y M d H:i a'),
            'customer_notes'=>$this->customer_notes ? $this->customer_notes : '',
            'invoice_title'=>$this?->invoice?->title ? $this?->invoice?->title : "",
            'total_amount'=>$this->total_amount ? $this->total_amount : 0,
            'tax'=>$this?->invoice?->tax ? $this?->invoice?->tax : 0,
            'review'=> new ReviewResource($this?->review),
            'open_waiting'=> new WaitingResource($this?->open_waiting),
            'all_waiting'=> WaitingResource::collection($this?->allWaiting),
        ];
    }
}
