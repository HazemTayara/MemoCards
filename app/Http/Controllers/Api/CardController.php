<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\GeneralTrait;
use Exception;
use Illuminate\Http\Request;
use App\Http\Resources\CardResource;
use App\Models\Card;
use Illuminate\Validation\Rule;
use Log;
use Throwable;
use App\Http\Resources\CardCollection;
use App\Http\Resources\DeckResource;

class CardController extends Controller
{
    use GeneralTrait;

    // Get all cards with pagination
    public function getDeckCards(Request $request)
    {
        $validated = $request->validate([
            'deck_id' => 'required|exists:decks,id'
        ]);

        $deck = auth()->user()->decks()->find($validated['deck_id']);

        if (!$deck) {
            return response()->json(['message' => 'Deck not found'], 404);
        }

        $cards = $deck->cards()
            ->orderBy('created_at', 'desc')
            ->paginate(20); // Adjust per page as needed

        $data = [
            'deck' => new DeckResource($deck),
            'cards' => new CardCollection($cards),
        ];

        return $this->successResponse($data);
    }

    // Store new card with validation
    public function store(Request $request)
    {
        Log::info($request->all());
        // Get the user's deck
        $deck = auth()->user()->decks->where('id', '=', $request->deck_id)->first();
        if (!$deck) {
            return response()->json(['message' => 'This deck is not exist']);
        }
        // Validate the request
        $validated = $request->validate([
            'flang_word' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cards')->where(function ($query) use ($deck) {
                    return $query->where('deck_id', $deck->id);
                })
            ],
            'mlang_word' => 'required|string|max:255',
            'example' => 'nullable|string|max:1000',
            'deck_id' => 'required|exists:decks,id'
        ]);

        // Create the card
        $card = $deck->cards()->create([
            'deck_id' => $validated['deck_id'],
            'flang_word' => $validated['flang_word'],
            'mlang_word' => $validated['mlang_word'],
            'example' => $validated['example'] ?? null,
            'interval' => 1, // Start with 1 day interval
            'ease_factor' => 2.5, // Default ease factor
            'next_review_date' => now(), // Review immediately
            'repetitions' => 0 // Initial repetition count
        ]);

        return $this->successResponse($card);
    }

    public function show(Card $card)
    {
        return $this->successResponse($card);
    }

    /**
     * Update Card (via POST /edit/{card})
     */
    public function update(Request $request, Card $card)
    {

        // Get the deck (either existing or new if changing decks)
        try {
            $deck = auth()->user()->decks->where('id', '=', $card->deck->id)->first();
            if (!$deck) {
                return response()->json(['message' => 'Deck not found'], 404);
            }

            // Validate the request
            $validated = $request->validate([
                'flang_word' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('cards')->where(function ($query) use ($deck) {
                        return $query->where('deck_id', $deck->id);
                    })->ignore($card->id) // Ignore current card for update
                ],
                'mlang_word' => 'required|string|max:255',
                'example' => 'nullable|string|max:1000',
            ]);

            // Update the card
            $card->update([
                'flang_word' => $validated['flang_word'],
                'mlang_word' => $validated['mlang_word'],
                'example' => $validated['example'] ?? null,
                // Don't update the SRS fields during normal edits
            ]);

            return $this->successResponse($card);
        } catch (Throwable $th) {
            return $this->apiResponse(null, false, $th->getMessage(), $th->getCode());
        }
    }

    /**
     * Delete Card (via POST /delete/{card})
     */
    public function destroy(Card $card)
    {
        // $this->authorize('delete', $card);

        $deleted = $card->delete();

        return $this->successResponse();
    }

    // Process review using SM-2 algorithm
    public function processReview(Request $request, $cardId)
    {
        try {
            // Validate card exists and belongs to user
            $card = Card::where('id', $cardId)
                ->whereHas('deck', function ($q) use ($request) {
                    $q->where('user_id', $request->user()->id);
                })
                ->first();

            if (!$card) {
                return response()->json([
                    'success' => false,
                    'message' => 'Card not found or you don\'t have permission to access it'
                ], 404);
            }

            // Validate review quality (1-3 scale)
            $validated = $request->validate([
                'quality' => 'required|integer|between:1,3'
            ]);

            $quality = (int) $validated['quality'];

            // Update last reviewed timestamp
            $card->last_reviewed_at = now();

            // Handle mastered cards
            if ($quality === 3 && $card->interval >= 10080 && $card->repetitions >= 15) {
                $card->update([
                    'mastered_at' => now(),
                    'is_archived' => true
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'مبروك! لقد أتقنت هذه البطاقة',
                    'mastered' => true,
                    'data' => new CardResource($card)
                ]);
            }

            // Handle failed mastered cards
            if ($quality < 3 && $card->mastered_at) {
                $card->update([
                    'mastered_at' => null,
                    'is_archived' => false,
                    'interval' => max(60, $card->interval / 2)
                ]);
            }

            // Enhanced SM-2 Algorithm
            if ($quality < 2) {
                // Poor recall - reset progress
                $card->repetitions = 0;
                $card->interval = 10;
            } else {
                $card->repetitions += 1;

                switch ($card->repetitions) {
                    case 1:
                        $card->interval = 30;
                        break;
                    case 2:
                        $card->interval = 120;
                        break;
                    case 3:
                        $card->interval = 360;
                        break;
                    case 4:
                        $card->interval = 720;
                        break;
                    case 5:
                        $card->interval = 1440;
                        break;
                    default:
                        $card->interval = min(525600, round($card->interval * $card->ease_factor));
                }
            }

            // Adjust ease factor
            $easeChange = match ($quality) {
                3 => 0.1,    // Good recall
                2 => -0.1,   // Struggled
                1 => -0.3,   // Poor recall
                default => 0  // Should never happen due to validation
            };

            $card->ease_factor = max(1.3, $card->ease_factor + $easeChange);
            $card->next_review_date = now()->addMinutes($card->interval);
            $card->save();

            return $this->successResponse(new CardResource($card));

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (Throwable $e) {
            Log::error("Review processing failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the review',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reset a card's learning progress
     */
    public function resetCard(Card $card)
    {
        $card->update([
            'mastered_at' => null,
            'interval' => 10, // 10 minutes instead of 1 day
            'repetitions' => 0,
            'ease_factor' => 2.5,
            'next_review_date' => now(),
            'last_reviewed_at' => null
        ]);

        return $this->successResponse(new CardResource($card));
    }

    public function cardsToLearn(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->notFoundResponse('The User has not Deck of Cards');
        }

        try {
            $cards = auth()->user()->decks()
                ->with('cards')
                ->where('id', $request->deck_id)
                ->first()->cards()
                ->where('next_review_date', '<=', now())
                ->where('is_archived', false)
                ->where(function ($query) {
                    $query->whereNull('mastered_at')
                        ->orWhere('mastered_at', '>', now()->subYear());
                })
                ->orderBy('next_review_date', 'asc')
                ->orderBy('last_reviewed_at', 'asc') // Prioritize least recently reviewed
                ->paginate(20);

            return $this->successResponse(new CardCollection($cards));

        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'deck_id' => 'required|exists:decks,id',
            'search_term' => 'nullable|string|max:255',
            'filter' => 'nullable|in:learn,known,learned,all'
        ]);

        // Verify the deck belongs to the authenticated user
        $deck = auth()->user()->decks()->find($validated['deck_id']);
        if (!$deck) {
            return $this->notFoundResponse('Deck not found');
        }

        // Start building the query correctly
        $query = Card::where('deck_id', $deck->id);

        // Text search across multiple fields
        if (!empty($validated['search_term'])) {
            $searchTerm = '%' . $validated['search_term'] . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('flang_word', 'like', $searchTerm)
                    ->orWhere('mlang_word', 'like', $searchTerm)
                    ->orWhere('example', 'like', $searchTerm);
            });
        }

        // Apply filters based on review status
        switch ($validated['filter'] ?? 'all') {
            case 'learn':
                $query->where('next_review_date', '<=', now())
                    ->whereNull('mastered_at');
                break;

            case 'known':
                $query->where('next_review_date', '>', now())
                    ->whereNull('mastered_at');
                break;

            case 'learned':
                $query->whereNotNull('mastered_at');
                break;
        }

        // Execute the query with pagination
        $cards = $query->orderBy('next_review_date', 'asc')
            ->paginate(15);

        return $this->successResponse(new CardCollection($cards));
    }

    public function getCardStats(Request $request)
    {
        $validated = $request->validate([
            'deck_id' => 'required|exists:decks,id'
        ]);

        // Verify the deck belongs to the authenticated user
        $deck = auth()->user()->decks()->find($validated['deck_id']);
        if (!$deck) {
            return response()->json(['message' => 'Deck not found or unauthorized'], 404);
        }

        $now = now();

        $data = [
            'to_learn' => $deck->cards()
                ->where('next_review_date', '<=', $now)
                ->whereNull('mastered_at')
                ->count(),

            'known' => $deck->cards()
                ->where('next_review_date', '>', $now)
                ->whereNull('mastered_at')
                ->count(),

            'learned' => $deck->cards()
                ->whereNotNull('mastered_at')
                ->count(),

            'total_cards' => $deck->cards()->count()
        ];
        return $this->successResponse($data);
    }
}
