<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// app/Http/Resources/CardResource.php
class CardResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'flang_word' => $this->flang_word,
            'flang_code' => $this->deck->language->code,
            'mlang_word' => $this->mlang_word,
            'mlang_code' => $this->deck->user->primaryLanguage->code,

            'example' => $this->example,
            'stats' => [
                'interval' => $this->interval,
                'ease_factor' => $this->ease_factor,
                'next_review' => $this->next_review_date->format('Y-m-d'),
                'repetitions' => $this->repetitions
            ],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'is_due' => $this->next_review_date <= now(),
            'due_in_human' => $this->next_review_date->diffForHumans(),
            'progress' => [
                'stage' => $this->calculateLearningStage(),
                'next_review' => $this->next_review_date->format('Y-m-d H:i')
            ]
        ];
    }
}