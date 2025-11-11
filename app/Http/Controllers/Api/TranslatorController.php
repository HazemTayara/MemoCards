<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\GeneralTrait;
use Illuminate\Http\Request;
use Datlechin\GoogleTranslate\Facades\GoogleTranslate;
use Log;

class TranslatorController extends Controller
{
    use GeneralTrait;
    public function translate(Request $request)
    {
        Log::info('Translation request', $request->all());

        $result = GoogleTranslate::source($request->source)
            ->target($request->target)
            ->translate($request->text);
        $data = $result->getTranslatedText();
        return $this->successResponse($data);
    }
}
