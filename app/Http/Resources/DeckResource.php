<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeckResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'user' => ['name' => $this->user->name, 'email' => $this->user->email],
            'language_id' => ['name' => $this->language->name, 'image' => $this->language->image, 'code' => $this->language->code],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
