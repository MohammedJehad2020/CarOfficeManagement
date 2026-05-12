<?php

namespace App\Http\Resources\Settings;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class SettingsResource extends JsonResource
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
            'terms'=>$this->terms ? $this->terms : '',
            'privacy'=>$this->privacy ? $this->privacy : '',
            'last_updated_at' => App::getLocale() == 'ar' ? arabicDateTime($this->created_at->timestamp) : $this->created_at->format('Y M d H:i a'),
        ];
    }
}
