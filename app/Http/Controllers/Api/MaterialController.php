<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\GeneralTrait;
use App\Models\LastOpened;
use Illuminate\Http\Request;
use App\Services\YoutubeService;
use Illuminate\Validation\Rule;
use App\Models\Material;
use Illuminate\Support\Facades\Validator;
use Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use PharIo\Manifest\Url;

class MaterialController extends Controller
{
    use GeneralTrait;
    protected $youtubeService;

    // Inject the service
    public function __construct(YoutubeService $youtubeService)
    {
        $this->youtubeService = $youtubeService;
    }

    public function getMaterials(Request $request)
    {
        $user = auth()->user();
        $perPage = $request->input('per_page', 10); // Allow customizable page size

        $validated = $request->validate([
            'flanguage_id' => 'required|exists:languages,id',
            'mlanguage_id' => 'required|exists:languages,id'
        ]);

        // Base query for materials
        $materialsQuery = Material::where('flanguage_id', $validated['flanguage_id'])
            ->where(function ($q) use ($validated) {
                $q->where('mlanguage_id', $validated['mlanguage_id'])
                    ->orWhereNull('mlanguage_id');
            });

        // Get paginated results for each type
        $videos = (clone $materialsQuery)->where('type', 'video')->paginate($perPage);
        $articles = (clone $materialsQuery)->where('type', 'article')->paginate($perPage);
        $decks = (clone $materialsQuery)->where('type', 'deck')->where('mlanguage_id', $request->mlanguage_id)->paginate($perPage);

        // Get last opened materials with pagination
        $lastOpened = DB::table('last_opened')
            ->join('materials', 'last_opened.material_id', '=', 'materials.id')
            ->where('last_opened.user_id', $user->id)
            ->where('materials.flanguage_id', $validated['flanguage_id'])
            ->select([
                'materials.*',
                'last_opened.stopped_at',
                'last_opened.updated_at as last_opened_at'
            ])
            ->orderBy('last_opened.updated_at', 'desc')
            ->paginate($perPage);

        // Format videos
        $formattedVideos = $videos->map(function ($video) {
            return [
                'id' => $video->id,
                'image' => $video->photo,
                'name' => $video->name,
                'duration' => formatDuration($video->duration),
                'rate' => $video->rate,
                'level' => $video->level,
            ];
        });

        // Format articles
        $formattedArticles = $articles->map(function ($article) {
            return [
                'id' => $article->id,
                'image' => 'http://192.168.122.44:4040' . '/storage/' . $article->photo,
                'name' => $article->name,
                'duration' => formatDuration($article->duration),
                'rate' => $article->rate,
                'level' => $article->level,
            ];
        });

        // Format decks
        $formattedDecks = $decks->map(function ($deck) {
            return [
                'id' => $deck->id,
                'image' => 'http://192.168.122.44:4040' . '/storage/' . $deck->photo,
                'name' => $deck->name,
                'duration' => $deck->material_cards->count() . ' cards',
                'rate' => $deck->rate,
                'level' => $deck->level,
            ];
        });

        // Format last opened materials with stopped_at
        $formattedLastOpened = $lastOpened->map(function ($item) {
            return [
                'id' => $item->id,
                'image' => $item->type == 'video' ? $item->photo : 'http://192.168.122.44:4040' . '/storage/' . $item->photo,
                'name' => $item->name,
                'duration' => $item->type == 'deck' ? Material::find($item->id)->material_cards->count() . ' cards' : formatDuration($item->duration),
                'type' => $item->type,
                'rate' => $item->rate,
                'level' => $item->level,
                'stopped_at' => $item->stopped_at,
            ];
        });

        $data = [
            'videos' => [
                'data' => $formattedVideos,
                'links' => [
                    'first' => $videos->url(1),
                    'last' => $videos->url($videos->lastPage()),
                    'prev' => $videos->previousPageUrl(),
                    'next' => $videos->nextPageUrl(),
                ],
                'meta' => [
                    'total_videos' => $videos->total(),
                    'current_page' => $videos->currentPage(),
                    'per_page' => $videos->perPage(),
                    'total_pages' => $videos->lastPage(),
                ]
            ],
            'articles' => [
                'data' => $formattedArticles,
                'links' => [
                    'first' => $articles->url(1),
                    'last' => $articles->url($articles->lastPage()),
                    'prev' => $articles->previousPageUrl(),
                    'next' => $articles->nextPageUrl(),
                ],
                'meta' => [
                    'total_articles' => $articles->total(),
                    'current_page' => $articles->currentPage(),
                    'per_page' => $articles->perPage(),
                    'total_pages' => $articles->lastPage(),
                ]
            ],
            'decks' => [
                'data' => $formattedDecks,
                'links' => [
                    'first' => $decks->url(1),
                    'last' => $decks->url($decks->lastPage()),
                    'prev' => $decks->previousPageUrl(),
                    'next' => $decks->nextPageUrl(),
                ],
                'meta' => [
                    'total_decks' => $decks->total(),
                    'current_page' => $decks->currentPage(),
                    'per_page' => $decks->perPage(),
                    'total_pages' => $decks->lastPage(),
                ]
            ],
            'last_openeds' => [
                'data' => $formattedLastOpened,
                'links' => [
                    'first' => $lastOpened->url(1),
                    'last' => $lastOpened->url($lastOpened->lastPage()),
                    'prev' => $lastOpened->previousPageUrl(),
                    'next' => $lastOpened->nextPageUrl(),
                ],
                'meta' => [
                    'total_last_openeds' => $lastOpened->total(),
                    'current_page' => $lastOpened->currentPage(),
                    'per_page' => $lastOpened->perPage(),
                    'total_pages' => $lastOpened->lastPage(),
                ]
            ],
        ];

        return $this->successResponse($data);
    }

    public function getVideo(Material $material)
    {
        $mlangCode = auth()->user()->primaryLanguage->code;
        $flangCode = $material->foreignLanguage->code;
        if ($material->type == 'video') {
            $stoppedAt = DB::table('last_opened')
                ->where('user_id', auth()->id())
                ->where('material_id', $material->id)
                ->value('stopped_at');

            $responseData = [
                'name' => $material->name,
                'mlangCode' => $mlangCode,
                'flangCode' => $flangCode,
                'duration' => $material->duration,
                'image' => $material->photo,
                'video_id' => $material->video_id,
            ];

            if ($stoppedAt) {
                $responseData['stopped_at'] = $stoppedAt;
            }

            return $this->successResponse($responseData);
        } else {
            return $this->errorResponse('Material is not a video', 400);
        }
    }

    public function getArticle(Material $material)
    {
        $mlangCode = auth()->user()->primaryLanguage->code;
        $flangCode = $material->foreignLanguage->code;
        if ($material->type == 'article') {
            return $this->successResponse([
                'name' => $material->name,
                'mlangCode' => $mlangCode,
                'flangCode' => $flangCode,
                'duration' => $material->duration,
                'photo' => $material->photo,
                'text' => $material->text
            ]);
        } else {
            return $this->errorResponse('Material is not an article', 400);
        }
    }

    public function getDeck(Material $material)
    {
        if ($material->type == 'deck') {
            return $this->successResponse([
                'name' => $material->name,
                'photo' => $material->photo,
                'cards' => $material->material_cards
            ]);
        } else {
            return $this->errorResponse('Material is not a deck', 400);
        }
    }

    public function create(Request $request)
    {
        Log::info($request->all());
        try {
            $validated = $request->validate([
                'material_id' => 'required|exists:materials,id',
                'stopped_at' => 'nullable|integer|min:0'
            ]);

            $user = auth()->user();

            // Get material type
            $material = DB::table('materials')
                ->where('id', $validated['material_id'])
                ->first();

            // Check if record already exists
            $existingRecord = DB::table('last_opened')
                ->where('user_id', $user->id)
                ->where('material_id', $validated['material_id'])
                ->first();

            $stoppedAt = $validated['stopped_at'] ?? 0;

            if ($existingRecord) {
                Log::info('exist');
                // For card materials, increment the old stopped_at value by 1
                if (true) {
                   $stoppedAt = $existingRecord->stopped_at + 1;
                } else {
                    // For non-card materials, use the new value or keep existing
                    Log::info('no-increment');
                    $stoppedAt = $validated['stopped_at'] ?? $existingRecord->stopped_at;
                }

                // Update existing record
                DB::table('last_opened')
                    ->where('id', $existingRecord->id)
                    ->update([
                        'stopped_at' => $stoppedAt,
                        'updated_at' => now()
                    ]);

                return response()->json([
                    'message' => 'Material progress updated',
                    'stopped_at' => $stoppedAt
                ]);
            }

            // For new records, if it's a card material and stopped_at is not provided, start from 1
            if ($material && $material->type === 'card' && ($validated['stopped_at'] ?? 0) === 0) {
                $stoppedAt = 1;
            }

            // Create new record
            $recordId = DB::table('last_opened')->insertGetId([
                'user_id' => $user->id,
                'material_id' => $validated['material_id'],
                'stopped_at' => $stoppedAt,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return $this->successResponse();
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
        }
    }

    public function rate($materialId, Request $request)
    {
        try {
            // Validate the request data
            $validator = Validator::make($request->all(), [
                'rate' => 'required|integer|min:1|max:5'
            ]);

            if ($validator->fails()) {
                return $this->validationError(null, $validator->errors()->first());
            }

            // Find the material
            $material = Material::find($materialId);

            if (!$material) {
                return $this->notFoundResponse('Material not found');
            }

            // Check if user already rated (using session/cache)
            $userIdentifier = Auth::check() ? 'user_' . Auth::id() : 'ip_' . $request->ip();
            $ratingKey = "material_{$materialId}_rated_by_{$userIdentifier}";

            if (Cache::has($ratingKey)) {
                return $this->apiResponse(null, false, 'You have already rated this material', 400);
            }

            // Get current values
            $currentAverage = $material->rate ?? 0; // Use 0 if null (no ratings yet)
            $currentCount = $material->rating_count;
            $newRating = (int) $request->rate;

            // Calculate new average: (old_avg * count + new_rating) / (count + 1)
            $newCount = $currentCount + 1;

            if ($currentCount === 0) {
                // First rating
                $newAverage = $newRating;
            } else {
                $newAverage = (($currentAverage * $currentCount) + $newRating) / $newCount;
            }

            // Update the material
            $material->rate = round($newAverage, 2);
            $material->rating_count = $newCount;
            $material->save();

            // Mark user as having rated
            Cache::put($ratingKey, true, now()->addDays(30));

            $data = [
                'material_id' => $material->id,
                'user_rating' => $newRating,
                'average_rating' => $material->rate,
                'total_ratings' => $material->rating_count,
                'message' => 'Rating submitted successfully'
            ];

            return $this->successResponse($data);

        } catch (\Exception $e) {
            return $this->apiResponse(null, false, 'An error occurred while updating the rating: ' . $e->getMessage(), 500);
        }
    }

    /*/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    /// BELONGS TO DASHBOARD /////////// BELONGS TO DASHBOARD ///////////////// BELONGS TO DASHBOARD ///////////////// BELONGS TO DASHBOARD /////////////////////////
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/\/*/
    public function searchYoutubeVideo(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:2|max:100',  // Basic title validation
            'language' => [
                'required',
                'string',
                Rule::exists('languages', 'code'),  // Checks if language code exists
            ],
        ]);

        $youtubeService = new YoutubeService();
        $videos = $youtubeService->searchVideosWithSubtitles($validated['title'], $validated['language']);

        return response()->json(['videos' => $videos], 200);
    }

    /* public function getLastOpened(Request $request)
    // {
    //     $validated = $request->validate([
    //         'flanguage_id' => 'required|exists:languages,id'
    //     ]);

    //     $user = auth()->user();

    //     // Get last opened materials with pagination
    //     $lastOpened = DB::table('last_opened')
    //         ->join('materials', 'last_opened.material_id', '=', 'materials.id')
    //         ->where('last_opened.user_id', $user->id)
    //         ->where('materials.flanguage_id', $validated['flanguage_id'])
    //         ->select([
    //             'materials.*',
    //             'last_opened.stopped_at',
    //             'last_opened.updated_at as last_opened_at'
    //         ])
    //         ->orderBy('last_opened.updated_at', 'desc')
    //         ->paginate(10);

    //     return response()->json([
    //         'flanguage_id' => $validated['flanguage_id'],
    //         'total' => $lastOpened->total(),
    //         'last_opened' => $lastOpened->items(),
    //         'current_page' => $lastOpened->currentPage()
    //     ]);
    // } */
}
