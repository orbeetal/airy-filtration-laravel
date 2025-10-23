<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class EquipmentCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name'      => (string) $this->name,
            'slug'      => (string) ($this->slug ?? Str::slug($this->name)),
            'banner'    => $this->image 
                    ? route('equipment-categories.streamImage', $this->id) . "?v=" . ($this->updated_at->timestamp ?? time()) 
                    : "",
            'description'   => (string) ($this->description ?? ''),
        ];
    }
}
