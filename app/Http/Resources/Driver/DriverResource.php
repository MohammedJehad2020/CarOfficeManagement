<?php

namespace App\Http\Resources\Driver;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class DriverResource extends JsonResource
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
            'name'=>$this->name ? $this->name : '',
            'office_id'=>$this->office_id ? $this->office_id : 0,
            'driver_image'=>$this->image ? asset('storage/uploads/drivers-images/'.$this->image) : '',
            'mobile'=>$this->mobile ? $this->mobile : '',
            'gender'=>$this->gender ? $this->gender : '',
            'id_card_number'=>$this->id_card_number ? $this->id_card_number : '',
            'id_card_image'=>$this->id_card_image ? asset('storage/uploads/drivers/IdCardsImages/'.$this->id_card_image) : '',
            'id_card_expire_date'=>$this->id_card_expire_date ? $this->id_card_expire_date : '',
            'license_number'=>$this->license_number ? $this->license_number : '',
            'license_image'=>$this->license_image ? asset('storage/uploads/drivers/licenseImages/'.$this->license_image) : '',
            'license_expire_date'=>$this->license_expire_date ? $this->license_expire_date : '',

            'address'=>$this->address ? $this->address : '',
            'car'=>$this?->car?->name ? $this?->car?->name : '',
            'car_category'=>$this->category?->name ? $this->category?->name : '',
            'car_image'=>$this->category?->image ? asset('storage/cars_images/'.$this?->category?->image) : '',
            'location_lon'=>$this->location_lon ? $this->location_lon : '',
            'location_lat'=>$this->location_lat ? $this->location_lat : '',
            'online'=>$this->online ? (int)$this->online : 0,
            'free'=>$this->free ? (int)$this->free : 0,
            'status'=>$this->status ? $this->status : 'Enabled',
            'orders_count'=>$this->orders->count(),
            'orders_pending_count'=>$this->orders->where('status','Pending')->count(),
            'orders_done_count'=>$this->orders->where('status','Done')->count(),
            'created_at' => App::getLocale() == 'ar' ? arabicDateTime($this->created_at->timestamp) : $this->created_at->format('Y M d H:i a'),
        ];
    }
}
