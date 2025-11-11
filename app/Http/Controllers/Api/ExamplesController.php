<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class ExamplesController extends Controller
{
    public function examples($word)
    {
        $response = Http::get('https://api.wordnik.com/v4/word.json/' . $word . '/examples', [
            'limit' => 3,
            'api_key' => 'mogvx0fqgzojg9qmx3gd8jed31w5386qc746t6ih95lirrp1m' // Get from https://developer.wordnik.com/
        ]);

        return $response->json()['examples'] ?? ['No examples found'];
    }
}
