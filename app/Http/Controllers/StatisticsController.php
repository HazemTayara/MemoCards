<?php

namespace App\Http\Controllers;

use App\Services\StatisticsService;
use App\Models\Deck;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    protected $statsService;

    public function __construct(StatisticsService $statsService)
    {
        $this->statsService = $statsService;
    }

    // User statistics (for user profile page)
    public function getUserStats(Request $request)
    {
        $userId = $request->user()->id;

        return response()->json([
            'timeline' => $this->statsService->getUser30DayStatistics($userId),
            'totals' => $this->statsService->getUserTotalStats($userId)
        ]);
    }

    // Deck statistics (for deck details page)
    public function getDeckStats(Request $request, $deckId)
    {
        // Verify user owns the deck
        $deck = Deck::where('id', $deckId)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return response()->json([
            'timeline' => $this->statsService->getDeck30DayStatistics($deckId),
            'totals' => $this->statsService->getDeckTotalStats($deckId),
            'deck' => [
                'id' => $deck->id,
                'name' => $deck->name, // Add name field to your decks table if needed
                'language_id' => $deck->language_id
            ]
        ]);
    }
}