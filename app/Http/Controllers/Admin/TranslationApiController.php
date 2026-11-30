<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GoogleTranslationService;
use Illuminate\Http\Request;

class TranslationApiController extends Controller
{
    public function __construct(
        protected GoogleTranslationService $translationService
    ) {}

    /**
     * Translate one or more text values from source (default 'en') to targets ('id', 'pt', 'tet')
     */
    public function translate(Request $request)
    {
        $request->validate([
            'text' => ['nullable', 'string'],
            'fields' => ['nullable', 'array'], // e.g. ['title' => '...', 'excerpt' => '...', 'content' => '...']
            'source' => ['nullable', 'string', 'in:en,id,pt,tet'],
        ]);

        $source = $request->input('source', 'en');
        $targets = array_diff(['en', 'id', 'pt', 'tet'], [$source]);

        // Scenario 1: Multi-field translation batch
        if ($request->has('fields') && is_array($request->input('fields'))) {
            $fields = $request->input('fields');
            $translations = [];

            foreach ($fields as $fieldName => $textVal) {
                if (!empty($textVal)) {
                    foreach ($targets as $targetLang) {
                        $translations[$fieldName][$targetLang] = $this->translationService->translate($textVal, $targetLang, $source);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'source' => $source,
                'translations' => $translations,
            ]);
        }

        // Scenario 2: Single text translation
        $text = $request->input('text', '');
        if (empty($text)) {
            return response()->json([
                'success' => false,
                'message' => 'Text cannot be empty.',
            ], 422);
        }

        $translations = [];
        foreach ($targets as $targetLang) {
            $translations[$targetLang] = $this->translationService->translate($text, $targetLang, $source);
        }

        return response()->json([
            'success' => true,
            'source' => $source,
            'translations' => $translations,
        ]);
    }
}
