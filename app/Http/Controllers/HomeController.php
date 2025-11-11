<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Deck;
use App\Models\Material;
use App\Models\User;
use Illuminate\Http\Request;

use App\Models\Language;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Lang;
use Log;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $languagesId = [];
        if (Auth::user()->role === 'super-admin') {
            $languagesId = Language::pluck('id');
        } else {
            array_push($languagesId, Auth::user()->primaryLanguage->id);
            foreach (Auth::user()->spokenLanguages as $language) {
                array_push($languagesId, $language->id);
            }
        }

        $languageStats = Language::select(
            'languages.id',
            'languages.name',
            'languages.image',
            'languages.code',
            DB::raw('COUNT(DISTINCT decks.user_id) as user_count')
        )
            ->leftJoin('decks', 'languages.id', '=', 'decks.language_id')
            ->whereIn('languages.id', $languagesId)
            ->groupBy('languages.id', 'languages.name')
            ->orderBy('user_count', 'desc')
            ->get();

        $totalUsers = User::where('role', 'user')->count();
        $totalUserDecks = Deck::all()->count();
        $totalMasteredCards = Card::whereNotNull('mastered_at')->count();
        $totalMaterials = Material::all()->count();

        $totalVideos = Material::where('type', 'video')->count();
        $totalDecks = Material::where('type', 'deck')->count();
        $totalArticles = Material::where('type', 'article')->count();

        $topLearners = User::with([
            'decks.cards' => function ($query) {
                $query->whereNotNull('mastered_at');
            }
        ])
            ->where('role', 'user')
            ->withCount([
                'cards' => function ($query) {
                    $query->whereNotNull('mastered_at');
                }
            ])
            ->orderBy('cards_count', 'desc')
            ->take(10) // Limit to first 10 results
            ->get();


        return view('home', compact(
            'languageStats',
            'totalUsers',
            'totalUserDecks',
            'totalMasteredCards',
            'totalMaterials',
            'totalVideos',
            'totalDecks',
            'totalArticles',
            'topLearners'
        ));
    }
}
