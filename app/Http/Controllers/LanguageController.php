<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Log;
use Storage;
use App\Models\Deck;
use App\Models\User;
use App\Models\Material;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    // List all languages
    public function index()
    {
        $languages = Language::all();

        return view('language.languages', compact('languages'));
    }

    // Store new language
    public function store(Request $request)
    {
        if (Auth::user()->role === 'super-admin') {
            try {
                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'code' => 'required|string|max:10|unique:languages',
                    'flag' => 'required|string|max:10',
                ]);

                $image = 'https://flagcdn.com/' . $validated['flag'] . '.svg';

                Language::create(
                    [
                        'name' => $validated['name'],
                        'code' => $validated['code'],
                        'image' => $image
                    ]
                );

                return redirect()->route('languages')
                    ->with('success', 'Language created successfully.');

            } catch (\Illuminate\Validation\ValidationException $e) {
                return redirect()->back()
                    ->withErrors($e->validator)
                    ->withInput();
            } catch (\Exception $e) {
                Log::error('Language creation failed: ' . $e->getMessage());

                return redirect()->back()
                    ->with('error', 'Failed to create language. Please try again.')
                    ->withInput();
            }
        } else {
            return redirect()->back()
                ->with('error', 'Sorry, you are not allowed to add a new Language.')
                ->withInput();
        }
    }

    public function details($id)
    {
        $language = Language::find($id);

        // Get native speakers count (users who have this as their mother tongue)
        $nativeSpeakersCount = User::where('role', 'user')->where('language_id', $id)->count();

        // Get learners count (users who have decks for this language)
        $learnersCount = Deck::where('language_id', $id)
            ->distinct('user_id')
            ->count('user_id');

        // Get materials count (assuming you have a materials table with language_id)
        $materialsCount = Material::where('flanguage_id', $id)->count();

        // Get language rank based on number of learners
        $languageRank = Language::select('languages.*')
            ->selectSub(function ($query) {
                $query->from('decks')
                    ->selectRaw('COUNT(DISTINCT user_id)')
                    ->whereColumn('decks.language_id', 'languages.id');
            }, 'learner_count')
            ->orderByDesc('learner_count')
            ->pluck('id')
            ->search($id) + 1;

        // Get languages learned by native speakers
        $languagesLearned = Deck::select('languages.name', DB::raw('COUNT(DISTINCT decks.user_id) as learners'))
            ->join('users', 'decks.user_id', '=', 'users.id')
            ->join('languages', 'decks.language_id', '=', 'languages.id')
            ->where('users.language_id', $id)
            ->where('decks.language_id', '!=', $id)
            ->groupBy('languages.id', 'languages.name')
            ->orderByDesc('learners')
            ->get();

        $learnersNativeLanguages = User::select('languages.id', 'languages.name', DB::raw('COUNT(users.id) as learners_count'))
            ->join('decks', 'users.id', '=', 'decks.user_id')
            ->join('languages', 'users.language_id', '=', 'languages.id')
            ->where('decks.language_id', $id)
            ->where('users.role', 'user')
            ->groupBy('languages.id', 'languages.name')
            ->orderByDesc('learners_count')
            ->get();
        Log::info($learnersNativeLanguages);

        // Get materials by type
        $materialsByType = Material::select('type', DB::raw('COUNT(*) as count'))
            ->where('flanguage_id', $id)
            ->groupBy('type')
            ->get();

        $topNativeLearners = User::select('users.id', 'users.name', DB::raw('COUNT(cards.id) as mastered_cards'))
            ->join('decks', 'decks.user_id', '=', 'users.id')
            ->join('cards', 'cards.deck_id', '=', 'decks.id')
            ->where('users.language_id', $id) // Users who have this as mother tongue
            ->where('cards.mastered_at', '!=', null) // Only mastered cards
            ->where('decks.language_id', '!=', $id) // Learning other languages
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('mastered_cards')
            ->limit(10) // Top 10 learners
            ->get();

        // Get top learners who are learning this language (most mastered cards)
        $topLearners = User::select('users.id', 'users.name', 'users.language_id', DB::raw('COUNT(cards.id) as mastered_cards'))
            ->join('decks', 'decks.user_id', '=', 'users.id')
            ->join('cards', 'cards.deck_id', '=', 'decks.id')
            ->where('decks.language_id', $id) // Learning this language
            ->where('cards.mastered_at', '!=', null) // Only mastered cards
            ->groupBy('users.id', 'users.name', 'users.language_id')
            ->orderByDesc('mastered_cards')
            ->limit(10) // Top 10 learners
            ->get();

        return view('language.detail-language', compact(
            'language',
            'nativeSpeakersCount',
            'learnersCount',
            'materialsCount',
            'languageRank',
            'languagesLearned',
            'learnersNativeLanguages',
            'materialsByType',
            'topNativeLearners',
            'topLearners'
        ));
    }
    // Update language
    public function update(Request $request, $id)
    {
        if (Auth::user()->role === 'super-admin') {
            try {
                $language = Language::find($id);

                if (!$language) {
                    return back()->with('error', 'Language not found');
                }
                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'code' => [
                        'nullable',
                        'string',
                        'max:10',
                        Rule::unique('languages')->ignore($language->id)
                    ],
                    'flag' => 'nullable|string|max:10',
                ]);

                $image = 'https://flagcdn.com/' . $validated['flag'] . '.svg';


                if (!$validated['flag']) {
                    $image = $language->image; // keep existing image if no new flag provided
                }

                $language->update([
                    'name' => $validated['name'],
                    'code' => $validated['code'] ?? $language->code,
                    'image' => $image
                ]);

                return redirect()->route('languages')->with('success', 'Language updated successfully.');
            } catch (\Throwable $th) {
                Log::error($th);
                return back()->withInput()->with('error', 'Error updating language: ' . $th->getMessage());
            }
        } else {
            return redirect()->back()
                ->with('error', 'Sorry, you are not allowed to update a Language.')
                ->withInput();
        }

    }

    // Delete language
    public function destroy(Language $language)
    {
        if ($language->image) {
            Storage::disk('public')->delete($language->image);
        }

        $language->delete();

        return redirect()->route('languages')->with('success', 'Language deleted successfully.');
    }
}