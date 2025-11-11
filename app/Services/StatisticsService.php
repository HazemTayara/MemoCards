<?php

namespace App\Services;

use App\Models\Card;
use App\Models\Deck;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticsService
{
    public function getUser30DayStatistics($userId)
    {
        $startDate = Carbon::today()->subDays(29);
        $endDate = Carbon::today()->endOfDay();

        // Get cards added daily
        $cardsAdded = Card::whereHas('deck', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            ])
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        // Get cards reviewed daily (when repetitions increased)
        $cardsReviewed = Card::whereHas('deck', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('repetitions', '>', 0)
            ->whereBetween(DB::raw('DATE(updated_at)'), [$startDate, $endDate])
            ->select([
                DB::raw('DATE(updated_at) as date'),
                DB::raw('COUNT(*) as count')
            ])
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        // Build the timeline data
        return $this->buildTimelineData($startDate, $endDate, $cardsAdded, $cardsReviewed);
    }

    public function getDeck30DayStatistics($deckId)
    {
        $startDate = Carbon::today()->subDays(29);
        $endDate = Carbon::today()->endOfDay();

        // Verify deck exists and get user ID for security
        $deck = Deck::findOrFail($deckId);

        // Get cards added daily for this deck
        $cardsAdded = Card::where('deck_id', $deckId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            ])
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        // Get cards reviewed daily for this deck
        $cardsReviewed = Card::where('deck_id', $deckId)
            ->where('repetitions', '>', 0)
            ->whereBetween(DB::raw('DATE(updated_at)'), [$startDate, $endDate])
            ->select([
                DB::raw('DATE(updated_at) as date'),
                DB::raw('COUNT(*) as count')
            ])
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        return $this->buildTimelineData($startDate, $endDate, $cardsAdded, $cardsReviewed);
    }

    private function buildTimelineData($startDate, $endDate, $cardsAdded, $cardsReviewed)
    {
        $timeline = [];
        $currentDate = $startDate->copy();

        while ($currentDate <= $endDate) {
            $dateString = $currentDate->toDateString();

            $timeline[] = [
                'date' => $dateString,
                'cards_added' => $cardsAdded->get($dateString)->count ?? 0,
                'cards_reviewed' => $cardsReviewed->get($dateString)->count ?? 0,
            ];

            $currentDate->addDay();
        }

        return $timeline;
    }

    public function getUserTotalStats($userId)
    {
        return [
            'total_cards' => Card::whereHas('deck', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->count(),
            'total_reviews' => Card::whereHas('deck', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->sum('repetitions'),
            'cards_due_today' => Card::whereHas('deck', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->where('next_review_date', '<=', Carbon::today())
                ->where('is_archived', 0)
                ->count()
        ];
    }

    public function getDeckTotalStats($deckId)
    {
        return [
            'total_cards' => Card::where('deck_id', $deckId)->count(),
            'total_reviews' => Card::where('deck_id', $deckId)->sum('repetitions'),
            'cards_due_today' => Card::where('deck_id', $deckId)
                ->where('next_review_date', '<=', Carbon::today())
                ->where('is_archived', 0)
                ->count(),
            'mastered_cards' => Card::where('deck_id', $deckId)
                ->whereNotNull('mastered_at')
                ->count()
        ];
    }
}