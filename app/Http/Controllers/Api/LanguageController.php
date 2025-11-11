<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DeckResource;
use App\Http\Traits\GeneralTrait;
use App\Models\Card;
use App\Models\Deck;
use App\Models\Language;
use Illuminate\Http\Request;
use Log;
use PhpOffice\PhpSpreadsheet\IOFactory;

class LanguageController extends Controller
{

    use GeneralTrait;

    public function languages()
    {
        $user = auth()->user();
        if (is_null($user->language_id)) {
            $languages = Language::all();
        } else {
            $learningLanguagesId = [];
            $motherLanguageId = $user->language_id;

            foreach ($user->decks as $deck) {
                array_push($learningLanguagesId, $deck->language_id);
            }
            $languages = Language::where('id', '!=', $motherLanguageId)
                ->whereNotIn('id', $learningLanguagesId)
                ->get();
        }

        return $this->successResponse($languages);
    }

    public function chooseLanguages(Request $request)
    {
        Log::info($request->all());
        // Validate the request data
        $validated = $request->validate([
            'mlanguage_id' => 'required|exists:languages,id',
            'flanguage_id' => 'required|exists:languages,id'
        ]);

        // Get the authenticated user with their decks
        $user = auth()->user();
        $user->load('decks');

        // Debug: Check current user language_id
        \Log::debug('Current user language_id: ' . $user->language_id);

        // Validate user has exactly one deck
        if ($user->decks->count() !== 1) {
            return response()->json([
                'message' => 'User must have exactly one deck',
                'decks_count' => $user->decks->count()
            ], 422);
        }

        $deck = $user->decks->first();

        // Validate the deck's language_id is null
        if (!is_null($deck->language_id)) {
            return $this->apiResponse(null, false, 'Deck already has a language assigned', 422);
        }

        // Update user's language_id if it's null
        if (is_null($user->language_id)) {
            \Log::debug('Updating user language_id to: ' . $validated['mlanguage_id']);
            $user->language_id = $validated['mlanguage_id'];
            $userSaved = $user->save();

            \Log::debug('User save result: ' . ($userSaved ? 'true' : 'false'));
            \Log::debug('User after update: ' . json_encode($user->fresh()->toArray()));
        }

        // Update the deck's language_id
        $deck->language_id = $validated['flanguage_id'];
        $deckSaved = $deck->save();

        \Log::debug('Deck save result: ' . ($deckSaved ? 'true' : 'false'));

        // Add Beginning cards

        $cards = $this->importCards($user->primaryLanguage['code'], $deck->language->code);

        foreach ($cards as $card) {
            Card::create([
                'deck_id' => $deck->id,
                'mlang_word' => $card['mlang_word'],
                'flang_word' => $card['flang_word'],
                'next_review_date' => now(),
                'example' => $card['example'] ?? null
            ]);
        }

        // Return success response with fresh data
        $data = [
            'mother_language' => $user->primaryLanguage,
            'learning_language' => $user->decks[0]->language,
            'deck_id' => $user->decks[0]->id
        ];

        return $this->successResponse($data);
    }

    public function addLanguage(Request $request)
    {
        $validated = $request->validate([
            'flanguage_id' => 'required|exists:languages,id',
        ]);

        $user = auth()->user();

        if ($request->flanguage_id == $user->primaryLanguage->id) {
            return $this->apiResponse(null, false, 'Foreign Language cannot be the mother language too', 400);
        }

        // Check if a deck with this language already exists for the user
        $languageExists = Deck::where('language_id', $request->flanguage_id)
            ->where('user_id', $user->id) // assuming user_id is the owner of the deck
            ->exists();

        if ($languageExists) {
            return $this->apiResponse(null, false, 'The language already exists', 400);
        }


        $deck = Deck::create([
            'user_id' => auth()->user()->id,
            'language_id' => $validated['flanguage_id']
        ]);

        $cards = $this->importCards($user->primaryLanguage['code'], $deck->language->code);

        foreach ($cards as $card) {
            Card::create([
                'deck_id' => $deck->id,
                'mlang_word' => $card['mlang_word'],
                'flang_word' => $card['flang_word'],
                'next_review_date' => now(),
                'example' => $card['example'] ?? null
            ]);
        }

        return $this->successResponse(new DeckResource($deck));
    }

    public function readExcelFile($filePath)
    {
        // Load the Excel file
        $spreadsheet = IOFactory::load($filePath);

        // Get the active sheet
        $sheet = $spreadsheet->getActiveSheet();

        // Convert sheet to array
        $data = $sheet->toArray();

        return $data;
    }

    public function importCards($motherLanguageCode, $foreignLanguageCode)
    {
        try {
            // Paths to your Excel files
            $motherLangPath = storage_path("app/public/language-cards/{$motherLanguageCode}.xlsx");
            $foreignLangPath = storage_path("app/public/language-cards/{$foreignLanguageCode}.xlsx");

            // Read files
            $motherLangData = $this->readExcelFile($motherLangPath);
            $foreignLangData = $this->readExcelFile($foreignLangPath);

            $data = [];

            // Skip header row (assumed to be index 0)
            $rowCount = min(count($motherLangData), count($foreignLangData));
            for ($i = 1; $i < $rowCount; $i++) {
                $mlangWord = $motherLangData[$i][0] ?? null;
                $flangWord = $foreignLangData[$i][0] ?? null;
                $example = $foreignLangData[$i][1] ?? null;

                if ($mlangWord && $flangWord) {
                    $data[] = [
                        'mlang_word' => $mlangWord,
                        'flang_word' => $flangWord,
                        'example' => $example,
                    ];
                }
            }

            return $data;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function learningLanguages()
    {
        $user = auth()->user()->load('decks.language');

        $result = $user->decks->map(function ($deck) {
            return [
                'language' => $deck->language,
                'deck_id' => $deck->id
            ];
        });

        return $this->successResponse($result);
    }
}
