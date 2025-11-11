<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CardCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => CardResource::collection($this->collection),
            'links' => [
                'first' => $this->url(1),
                'last' => $this->url($this->lastPage()),
                'prev' => $this->previousPageUrl(),
                'next' => $this->nextPageUrl(),
            ],
            'meta' => [
                'total_cards' => $this->total(),
                'current_page' => $this->currentPage(),
                'per_page' => $this->perPage(),
                'total_pages' => $this->lastPage(),
            ],

        ];
    }
}
