<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeckStatistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'deck_id',
        'date',
        'cards_added',
        'cards_reviewed'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function deck()
    {
        return $this->belongsTo(Deck::class);
    }
}