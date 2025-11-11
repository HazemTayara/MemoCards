<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;
use App\Models\Language;
use Illuminate\Support\Facades\DB;
use App\Models\MaterialCard;
use Storage;

use Log;

class MaterialController extends Controller
{
    ///////////////////////////////////////////////////////// Videos ///////////////////////////////////////////////////////////////////
    public function videos(Request $request)
    {
        $user = Auth::user();
        if ($user->role === 'super-admin') {
            $query = Material::where('type', 'video');
        } else {
            // Get the user's spoken languages (including mother language)
            $userLanguageIds = $user->spokenLanguages->pluck('id')->toArray();
            if ($user->language_id) {
                $userLanguageIds[] = $user->language_id;
            }
            $userLanguageIds = array_unique($userLanguageIds);
            // Base query
            $query = Material::where('type', 'video')
                ->where(function ($query) use ($userLanguageIds) {
                    $query->whereIn('flanguage_id', $userLanguageIds)
                        ->orWhere('mlanguage_id', $userLanguageIds);
                })
                ->with(['foreignLanguage', 'motherLanguage']);
        }

        // Apply search filter
        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Apply language filter
        if ($request->has('language') && !empty($request->language)) {
            $query->where(function ($q) use ($request) {
                $q->where('flanguage_id', $request->language)
                    ->orWhere('mlanguage_id', $request->language);
            });
        }

        // Apply duration filter
        if ($request->has('min_duration') && $request->has('max_duration') && !empty($request->min_duration) && !empty($request->max_duration)) {
            $query->whereBetween('duration', [$request->min_duration * 60, $request->max_duration * 60]);
        }

        // Apply rating filter
        if ($request->has('rating') && !empty($request->rating)) {
            $query->where('rate', '>=', $request->rating);
        }

        // Apply level filter
        if ($request->has('level') && !empty($request->level)) {
            $query->where('level', $request->level);
        }

        if ($request->has('my_work') && !empty($request->my_work)) {
            $query->where('user_id', $user->id);
        }

        // Paginate results (increase per page for better infinite scroll experience)
        $materials = $query->orderBy('created_at', 'desc')
            ->paginate(12) // Increased from 10 to 12 for better infinite scroll
            ->appends($request->query());

        // Check if it's an AJAX request for infinite scroll
        if ($request->ajax()) {
            $view = view('video.partials.videos_list', compact('materials'))->render();

            return response()->json([
                'html' => $view,
                'last_page' => $materials->lastPage(),
                'current_page' => $materials->currentPage(),
                'next_page_url' => $materials->nextPageUrl()
            ]);
        }

        if ($user->role === 'super-admin') {
            $languages = Language::all();
            return view('video.videos', compact('materials', 'languages'));
        }

        return view('video.videos', compact('materials'));
    }

    public function createVideo()
    {
        $user = Auth::user();

        if ($user->role === 'super-admin') {
            $languages = Language::all();
            return view('video.create-video', compact('languages'));
        }
        // Get the user's spoken languages (including mother language)
        $userLanguageIds = $user->spokenLanguages->pluck('id')->toArray();
        if ($user->language_id) {
            $userLanguageIds[] = $user->language_id;
        }
        $userLanguageIds = array_unique($userLanguageIds);

        $languages = Language::whereIn('id', $userLanguageIds)->get();

        return view('video.create-video', compact('languages'));
    }

    public function storeVideo(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'flanguage_id' => 'required|exists:languages,id',
                'level' => 'required|in:easy,medium,hard',
                'video_id' => 'required|string|max:255|unique:materials',
                'photo' => 'required|string',
                'duration' => 'required|string',
            ]);


            $duration = $this->convertISO8601ToSeconds($validated['duration']);
            
            $material = Material::create([
                'user_id' => Auth::id(),
                'flanguage_id' => $validated['flanguage_id'],
                'name' => $validated['name'],
                'level' => $validated['level'],
                'photo' => $validated['photo'],
                'video_id' => $validated['video_id'],
                'duration' => $duration,
                'type' => 'video',
                'accepted' => true
            ]);

            return redirect()->route('videos')
                ->with('success', 'Video material created successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Video creation failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to create video. Please try again.')
                ->withInput();
        }
    }

    public function editVideo($id)
    {
        $video = Material::findOrFail($id);
        $languages = Language::all();
        return view('video.edit-video', compact('video', 'languages'));
    }

    public function updateVideo(Request $request, $id)
    {
        $video = Material::findOrFail($id);

        $validated = $request->validate([
            'language_id' => 'required|exists:languages,id',
            'level' => 'required|in:easy,medium,hard'
        ]);

        $video->update([
            'flanguage_id' => $validated['language_id'],
            'level' => $validated['level']
        ]);

        return redirect()->route('videos')->with('success', 'Video updated successfully!');
    }

    ///////////////////////////////////////////////////////// Aricles ///////////////////////////////////////////////////////////////////
    public function articles(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'super-admin') {
            $query = Material::where('type', 'article');
        } else {
            // Get the user's spoken languages (including mother language)
            $userLanguageIds = $user->spokenLanguages->pluck('id')->toArray();
            if ($user->language_id) {
                $userLanguageIds[] = $user->language_id;
            }
            $userLanguageIds = array_unique($userLanguageIds);
            // Base query
            $query = Material::where('type', 'article')
                ->where(function ($query) use ($userLanguageIds) {
                    $query->whereIn('flanguage_id', $userLanguageIds)
                        ->orWhere('mlanguage_id', $userLanguageIds);
                })
                ->with(['foreignLanguage', 'motherLanguage']);
        }

        // Apply search filter
        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Apply language filter
        if ($request->has('language') && !empty($request->language)) {
            $query->where(function ($q) use ($request) {
                $q->where('flanguage_id', $request->language)
                    ->orWhere('mlanguage_id', $request->language);
            });
        }

        // Apply duration filter
        if ($request->has('min_duration') && $request->has('max_duration') && !empty($request->min_duration) && !empty($request->max_duration)) {
            $query->whereBetween('duration', [$request->min_duration, $request->max_duration]);
        }

        // Apply rating filter
        if ($request->has('rating') && !empty($request->rating)) {
            $query->where('rate', '>=', $request->rating);
        }

        // Apply level filter
        if ($request->has('level') && !empty($request->level)) {
            $query->where('level', $request->level);
        }

        if ($request->has('my_work') && !empty($request->my_work)) {
            $query->where('user_id', $user->id);
        }

        // Paginate results (increase per page for better infinite scroll experience)
        $materials = $query->orderBy('created_at', 'desc')
            ->paginate(12) // Increased from 2 to 12 for better infinite scroll
            ->appends($request->query());

        // Check if it's an AJAX request for infinite scroll
        if ($request->ajax()) {
            $view = view('article.partials.articles_list', compact('materials'))->render();

            return response()->json([
                'html' => $view,
                'last_page' => $materials->lastPage(),
                'current_page' => $materials->currentPage(),
                'next_page_url' => $materials->nextPageUrl()
            ]);
        }

        if ($user->role === 'super-admin') {
            $languages = Language::all();
            return view('article.articles', compact('materials', 'languages'));
        }

        return view('article.articles', compact('materials'));
    }

    public function createArticle()
    {
        $user = Auth::user();

        if ($user->role === 'super-admin') {
            $languages = Language::all();
            return view('article.add-article', compact('languages'));

        } else {
            // Get the user's spoken languages (including mother language)
            $userLanguageIds = $user->spokenLanguages->pluck('id')->toArray();
            if ($user->language_id) {
                $userLanguageIds[] = $user->language_id;
            }
            $userLanguageIds = array_unique($userLanguageIds);

            $languages = Language::whereIn('id', $userLanguageIds)->get();


            return view('article.add-article', compact('languages'));
        }
    }

    public function storeArticle(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'flanguage_id' => 'required|exists:languages,id',
                'level' => 'required|in:easy,medium,hard',
                'photo' => 'required|image|max:2048', // 2MB max
                'text' => 'required|string',
                'type' => 'required|in:article,video,deck'
            ]);

            // Store the image
            $path = $request->file('photo')->store('articles', 'public');
            $duration = $this->estimateReadingTime($request->text);

            // Create the material
            $material = Material::create([
                'user_id' => Auth::id(),
                'flanguage_id' => $validated['flanguage_id'],
                'name' => $validated['name'],
                'level' => $validated['level'],
                'photo' => $path,
                'text' => $validated['text'],
                'type' => 'article',
                'duration' => $duration,
                'accepted' => true
            ]);

            return redirect()->route('articles')
                ->with('success', 'Article created successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Article creation failed: ' . $e->getMessage());

            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Article creation failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to create article. Please try again.')
                ->withInput();
        }
    }

    public function showArtilce(Material $material)
    {
        if ($material->type !== 'article') {
            abort(404);
        }

        // Ensure the user has access to this article's language
        $user = Auth::user();
        $userLanguageIds = $user->spokenLanguages->pluck('id')->toArray();

        if ($user->language_id) {
            $userLanguageIds[] = $user->language_id;
        }

        // Load relationships
        $material->load(['user', 'motherLanguage']);

        return view('article.show-article', compact('material'));
    }

    public function editArticle($id)
    {
        $article = Material::findOrFail($id);
        $languages = Language::all();
        return view('article.edit-article', compact('article', 'languages'));
    }

    public function updateArticle(Request $request, $id)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'flanguage_id' => 'required|exists:languages,id',
            'level' => 'required|in:easy,medium,hard',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'text' => 'required|string',
        ]);

        // Find the article
        $article = Material::findOrFail($id);

        // Handle image upload/removal
        if ($request->hasFile('photo')) {
            // Delete old image if exists
            if ($article->photo && Storage::exists('public/' . $article->photo)) {
                Storage::delete('public/' . $article->photo);
            }

            // Store new image
            $path = $request->file('photo')->store('articles', 'public');
            $article->photo = $path;
        }

        // Update article fields
        $article->update([
            'name' => $validated['name'],
            'flanguage_id' => $validated['flanguage_id'],
            'level' => $validated['level'],
            'text' => $validated['text'],
        ]);

        return redirect()->route('articles', $article->id)
            ->with('success', 'Article updated successfully!');
    }

    ///////////////////////////////////////////////////////// Decks ///////////////////////////////////////////////////////////////////
    public function decks(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'super-admin') {
            $query = Material::where('type', 'deck');
        } else {
            // Get the user's spoken languages (including mother language)
            $userLanguageIds = $user->spokenLanguages->pluck('id')->toArray();
            if ($user->language_id) {
                $userLanguageIds[] = $user->language_id;
            }
            $userLanguageIds = array_unique($userLanguageIds);
            // Base query
            $query = Material::where('type', 'deck')
                ->where(function ($query) use ($userLanguageIds) {
                    $query->whereIn('flanguage_id', $userLanguageIds)
                        ->where('mlanguage_id', Auth::user()->language_id);
                })
                ->with(['foreignLanguage', 'motherLanguage']);
        }

        // Apply search filter
        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Apply mlanguage filter
        if ($request->has('mlanguage') && !empty($request->mlanguage)) {
            $query->where(function ($q) use ($request) {
                $q->where('mlanguage_id', $request->mlanguage);
            });
        }

        if ($request->has('flanguage') && !empty($request->flanguage)) {
            $query->where(function ($q) use ($request) {
                $q->where('flanguage_id', $request->flanguage);
            });
        }

        // Apply cards filter
        if ($request->has('min_group') && $request->has('max_group') && !empty($request->min_group) && !empty($request->max_group)) {
            $minGroup = intval($request->min_group);
            $maxGroup = intval($request->max_group);

            // Filter materials where the count of material_cards is between min_group and max_group
            $query->whereHas('material_cards', function ($q) use ($minGroup, $maxGroup) {
                $q->select(DB::raw('count(*) as total'))
                    ->groupBy('material_id')
                    ->having('total', '>=', $minGroup)
                    ->having('total', '<=', $maxGroup);
            });
        }

        // Apply rating filter
        if ($request->has('rating') && !empty($request->rating)) {
            $query->where('rate', '>=', $request->rating);
        }

        // Apply level filter
        if ($request->has('level') && !empty($request->level)) {
            $query->where('level', $request->level);
        }

        if ($request->has('my_work') && !empty($request->my_work)) {
            $query->where('user_id', $user->id);
        }

        // Paginate results (increase per page for better infinite scroll experience)
        $materials = $query->orderBy('created_at', 'desc')
            ->paginate(12) // Increased from 10 to 12 for better infinite scroll
            ->appends($request->query());

        // Check if it's an AJAX request for infinite scroll
        if ($request->ajax()) {
            $view = view('deck.partials.decks_list', compact('materials'))->render();

            return response()->json([
                'html' => $view,
                'last_page' => $materials->lastPage(),
                'current_page' => $materials->currentPage(),
                'next_page_url' => $materials->nextPageUrl()
            ]);
        }

        if ($user->role === 'super-admin') {
            $languages = Language::all();
            return view('deck.decks', compact('materials', 'languages'));
        }

        return view('deck.decks', compact('materials'));
    }

    public function createDeck()
    {
        $user = Auth::user();

        if ($user->role === 'super-admin') {
            $languages = Language::all();
            return view('deck.add-deck', compact('languages'));
        }
        // Get the user's spoken languages (excluding mother language)
        $userLanguageIds = $user->spokenLanguages->pluck('id')->toArray();
        $userLanguageIds[] = $user->primaryLanguage->id;

        $languages = Language::whereIn('id', $userLanguageIds)->get();
        return view('deck.add-deck', compact('languages'));

    }

    public function downloadTemplate()
    {
        // Create a simple CSV template
        $csvData = "flanguage_word,mlanguage_word,example\n";
        $csvData .= "Hello,Hallo,\"Hello, how are you?\"\n";
        $csvData .= "Goodbye,Auf Wiedersehen,\"Goodbye, see you tomorrow\"\n";
        $csvData .= "Thank you,Danke,\"Thank you very much\"\n";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="deck-template.csv"',
        ];

        return response()->make($csvData, 200, $headers);
    }

    public function storeDeck(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'flanguage_id' => 'required|exists:languages,id',
                'mlanguage_id' => 'required|exists:languages,id',
                'level' => 'required|in:easy,medium,hard',
                'photo' => 'required|image|max:2048',
                'type' => 'required|in:article,video,deck',
                'cards_data' => 'required|json'
            ]);

            // Store the image
            $path = $request->file('photo')->store('materials/photos', 'public');

            // Create the material
            $material = Material::create([
                'user_id' => Auth::id(),
                'flanguage_id' => $validated['flanguage_id'],
                'mlanguage_id' => $validated['mlanguage_id'],
                'name' => $validated['name'],
                'level' => $validated['level'],
                'photo' => $path,
                'type' => $validated['type'],
                'duration' => 0,
                'accepted' => true
            ]);

            // Create cards from JSON data
            $cards = json_decode($validated['cards_data'], true);

            foreach ($cards as $cardData) {
                MaterialCard::create([
                    'material_id' => $material->id,
                    'flanguage_word' => $cardData['flanguage_word'],
                    'mlanguage_word' => $cardData['mlanguage_word'],
                    'example' => $cardData['example'] ?? null
                ]);
            }

            return redirect()->route('decks')
                ->with('success', 'Article created successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Return with validation errors
            return Log::error($e->getMessage());
            // return redirect()->back()
            //     ->withErrors($e->validator)
            //     ->withInput();

        } catch (\Exception $e) {
            Log::error('Deck creation failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to create deck. Please try again.')
                ->withInput();
        }
    }

    public function showDeck(Material $material)
    {
        // Verify this is a deck material
        if ($material->type !== 'deck') {
            abort(404);
        }

        // Verify user has access to this deck's languages
        $user = Auth::user();
        $userLanguageIds = $user->spokenLanguages->pluck('id')->toArray();

        if ($user->language_id) {
            $userLanguageIds[] = $user->language_id;
        }

        // if (
        //     !in_array($material->flanguage_id, $userLanguageIds) ||
        //     !in_array($material->mlanguage_id, $userLanguageIds)
        // ) {
        //     abort(403);
        // }

        // Load relationships with eager loading
        $material->load(['user', 'foreignLanguage', 'motherLanguage', 'material_cards']);

        return view('deck.show-deck', compact('material'));
    }

    public function editDeck($id)
    {
        $deck = Material::with('material_cards')->findOrFail($id);
        $languages = Language::all();

        return view('deck.edit-deck', [
            'deck' => $deck,
            'languages' => $languages,
            'currentFlanguage' => $deck->flanguage,
            'currentMlanguage' => $deck->mlanguage
        ]);
    }

    public function updateDeck(Request $request, $id)
    {
        Log::info($request->cards);

        // Validate deck data
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'flanguage_id' => 'required|exists:languages,id',
                'mlanguage_id' => 'required|exists:languages,id',
                'level' => 'required|in:easy,medium,hard',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'cards' => 'required|array|min:1',
                'cards.*.id' => 'nullable|exists:material_cards,id',
                'cards.*.flanguage_word' => 'required|string|max:255',
                'cards.*.mlanguage_word' => 'required|string|max:255',
                'cards.*.example' => 'nullable|string|max:500',
            ]);

            if ($request->flanguage_id == $request->mlanguage_id) {
                return redirect()->back();
            }

            $deck = Material::findOrFail($id);

            if ($request->hasFile('photo')) {
                Storage::delete('public/' . $deck->photo);
                $path = $request->file('photo')->store('decks', 'public');
                $deck->photo = $path;
            }

            // Update deck properties
            $deck->update([
                'name' => $validated['name'],
                'flanguage_id' => $validated['flanguage_id'],
                'mlanguage_id' => $validated['mlanguage_id'],
                'level' => $validated['level']
            ]);

            // Handle cards update
            $existingCardIds = $deck->material_cards->pluck('id')->toArray();
            $updatedCardIds = [];

            foreach ($validated['cards'] as $cardData) {
                if (isset($cardData['id'])) {
                    // Update existing card
                    $card = MaterialCard::find($cardData['id']);
                    $card->update([
                        'flanguage_word' => $cardData['flanguage_word'],
                        'mlanguage_word' => $cardData['mlanguage_word'],
                        'example' => $cardData['example']
                    ]);
                    $updatedCardIds[] = $cardData['id'];
                } else {
                    // Create new card
                    $card = $deck->material_cards()->create([
                        'flanguage_word' => $cardData['flanguage_word'],
                        'mlanguage_word' => $cardData['mlanguage_word'],
                        'example' => $cardData['example']
                    ]);
                    $updatedCardIds[] = $card->id;
                }
            }

            // Delete cards that were removed
            $cardsToDelete = array_diff($existingCardIds, $updatedCardIds);
            if (!empty($cardsToDelete)) {
                MaterialCard::whereIn('id', $cardsToDelete)->delete();
            }

            return redirect()->route('decks', $deck->id)
                ->with('success', 'Deck updated successfully!');
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
        }
    }
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    protected function estimateReadingTime(string $text, int $wordsPerMinute = 200): string
    {
        $wordCount = str_word_count(strip_tags($text));
        $minutes = floor($wordCount / $wordsPerMinute);

        if ($minutes < 1) {
            return 1;
        }

        return $minutes;
    }

    protected function convertISO8601ToSeconds(string $duration): int
    {
        $interval = new \DateInterval($duration);

        // Calculate total seconds
        $seconds = 0;

        // Add days in seconds
        $seconds += $interval->d * 86400; // 86400 seconds in a day

        // Add hours in seconds
        $seconds += $interval->h * 3600; // 3600 seconds in an hour

        // Add minutes in seconds
        $seconds += $interval->i * 60; // 60 seconds in a minute

        // Add seconds
        $seconds += $interval->s;

        return $seconds;
    }

}
