<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// app/Http/Requests/CardRequest.php
class CardRequest extends FormRequest
{
    public function rules()
    {
        $cardId = $this->route('card') ? $this->route('card')->id : null;

        return [
            'flang_word' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cards')->where(function ($query) {
                    return $query->where('deck_id', $this->user()->deck->id);
                })->ignore($cardId)
            ],
            'mlang_word' => 'required|string|max:255',
            'example' => 'nullable|string|max:1000'
        ];
    }

    public function messages()
    {
        return [
            'flang_word.required' => 'الكلمة الإنجليزية مطلوبة',
            'flang_word.unique' => 'هذه الكلمة موجودة بالفعل في مجموعتك',
            'arabic_word.required' => 'الكلمة العربية مطلوبة'
        ];
    }
}