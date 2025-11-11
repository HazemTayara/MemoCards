<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\StatisticsService;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'deck_id',
        'flang_word',
        'mlang_word',
        'example',
        'interval',
        'ease_factor',
        'next_review_date',
        'repetitions',
        'is_archived',
        'mastered_at'
    ];

    protected $casts = [
        'next_review_date' => 'date',
    ];

    // protected static function booted()
    // {
    //     static::created(function ($card) {
    //         if (app()->has(StatisticsService::class)) {
    //             app(StatisticsService::class)->incrementDeckCardsAdded($card->deck_id);
    //         }
    //     });

    //     static::updated(function ($card) {
    //         // Track when a card is reviewed (repetitions increased)
    //         if ($card->isDirty('repetitions') && $card->repetitions > 0) {
    //             if (app()->has(StatisticsService::class)) {
    //                 app(StatisticsService::class)->incrementDeckCardsReviewed($card->deck_id);
    //             }
    //         }
    //     });
    // }


    public function deck()
    {
        return $this->belongsTo(Deck::class);
    }

    ///////////////////////////////
    public function calculateLearningStage(): string
    {
        if ($this->repetitions == 0)
            return 'new';
        if ($this->interval < 3)
            return 'learning';
        if ($this->interval < 15)
            return 'young';
        return 'mature';
    }

    // In deinem Card-Model (app/Models/Card.php)
    public function getMasteryPercentageAttribute()
    {
        // Maximalwerte für "vollständige Beherrschung"
        $maxRepetitions = 15;
        $maxInterval = 10080; // 1 Woche in Minuten

        // Berechnung basierend auf Fortschritt
        $repetitionScore = min($this->repetitions / $maxRepetitions, 1.0);
        $intervalScore = min($this->interval / $maxInterval, 1.0);

        return round(($repetitionScore * 0.6 + $intervalScore * 0.4) * 100);
    }
}
