<?php

namespace App\Http\Controllers;

use App\Services\Voice\VoiceParser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoiceParseController extends Controller
{
    public function __construct(private readonly VoiceParser $parser) {}

    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'transcript' => ['required', 'string', 'min:1', 'max:2000'],
        ]);
        $categories = $request->user()->categories()->active()->get();
        $entry = $this->parser->parse($validated['transcript'], $categories);

        return response()->json($entry->toArray());
    }
}
