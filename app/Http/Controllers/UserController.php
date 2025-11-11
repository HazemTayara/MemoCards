<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Card;
use App\Models\Deck;
use App\Services\StatisticsService;
use Log;
class UserController extends Controller
{
    protected $statsService;

    public function __construct(StatisticsService $statsService)
    {
        $this->middleware('auth');
        $this->statsService = $statsService;

    }

    public function index()
    {
        $users = User::whereIn('role', ['user'])->paginate(15);
        $languages = Language::all();
        return view('user.users', compact('users', 'languages'));
    }

    public function details($id)
    {
        $user = User::with(['decks.language', 'decks.cards'])->findOrFail($id);

        // Get learning statistics
        $languagesLearning = $user->decks->groupBy('language_id');

        $languageStats = [];
        foreach ($languagesLearning as $languageId => $decks) {
            $language = Language::find($languageId);
            $totalCards = 0;
            $learningCards = 0;
            $reviewCards = 0;
            $masteredCards = 0;

            foreach ($decks as $deck) {
                $totalCards += $deck->cards->count();
                $learningCards += $deck->cards->where('next_review_date', '<=', now())
                    ->where('mastered_at', null)
                    ->count();
                $reviewCards += $deck->cards->where('next_review_date', '>', now())
                    ->where('mastered_at', null)
                    ->count();
                $masteredCards += $deck->cards->where('mastered_at', '!=', null)->count();
            }

            $languageStats[] = [
                'language' => $language,
                'total_cards' => $totalCards,
                'learning_cards' => $learningCards,
                'review_cards' => $reviewCards,
                'mastered_cards' => $masteredCards,
                'mastery_percentage' => $totalCards > 0 ? round(($masteredCards / $totalCards) * 100) : 0,
                'decks' => $decks
            ];
        }

        // Get overall stats
        $totalCards = collect($languageStats)->sum('total_cards');
        $totalMastered = collect($languageStats)->sum('mastered_cards');

        $userStatsService = app(StatisticsService::class);
        $timelineData = $userStatsService->getUser30DayStatistics($user->id);

        return view('user.user-details', compact(
            'user',
            'languageStats',
            'totalCards',
            'totalMastered',
            'timelineData',
        ));
    }

    public function languageCards($userId, $languageId, Request $request)
    {
        $user = User::findOrFail($userId);
        $language = Language::findOrFail($languageId);
        $deck = Deck::where('user_id', $userId)->where('language_id', $languageId)->first();

        // Get the user's decks for this language
        $decks = Deck::where('user_id', $userId)
            ->where('language_id', $languageId)
            ->with('cards')
            ->get();

        // Calculate stats
        $totalCards = 0;
        $masteredCards = 0;
        $dueForReview = 0;

        foreach ($decks as $deck) {
            $totalCards += $deck->cards->count();
            $masteredCards += $deck->cards->where('mastered_at', '!=', null)->count();
            $dueForReview += $deck->cards->where('next_review_date', '<=', now())
                ->where('mastered_at', null)
                ->count();
        }

        $masteryPercentage = $totalCards > 0 ? round(($masteredCards / $totalCards) * 100) : 0;

        // Get all cards from all decks for this language
        $cardsQuery = Card::whereIn('deck_id', $decks->pluck('id'))
            ->with('deck');

        // Apply search filter if provided
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $cardsQuery->where(function ($query) use ($searchTerm) {
                $query->where('flang_word', 'like', "%{$searchTerm}%")
                    ->orWhere('mlang_word', 'like', "%{$searchTerm}%")
                    ->orWhere('example', 'like', "%{$searchTerm}%");
            });
        }

        // Apply status filter if provided
        if ($request->has('status') && $request->status !== 'all') {
            if ($request->status === 'mastered') {
                $cardsQuery->whereNotNull('mastered_at');
            } elseif ($request->status === 'review') {
                $cardsQuery->where('repetitions', '>', 0)->whereNull('mastered_at');
            } elseif ($request->status === 'learning') {
                $cardsQuery->where('repetitions', 0)->whereNull('mastered_at');
            }
        }

        // Apply sorting if provided
        if ($request->has('sort')) {
            if ($request->sort === 'newest') {
                $cardsQuery->orderBy('created_at', 'desc');
            } elseif ($request->sort === 'oldest') {
                $cardsQuery->orderBy('created_at', 'asc');
            } elseif ($request->sort === 'due') {
                $cardsQuery->orderBy('next_review_date', 'asc');
            }
        } else {
            // Default sorting
            $cardsQuery->orderBy('created_at', 'desc');
        }

        $cards = $cardsQuery->paginate(20);

        $deckStatsService = app(StatisticsService::class);
        $timelineData = $deckStatsService->getDeck30DayStatistics($deck->id);

        return view('user.language-cards', compact(
            'user',
            'language',
            'totalCards',
            'masteredCards',
            'dueForReview',
            'masteryPercentage',
            'cards',
            'timelineData'
        ));
    }
}
