<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MatchRecord;
use Illuminate\Http\JsonResponse;

class MatchController extends Controller
{
    public function index(): JsonResponse
    {
        $matches = MatchRecord::latest()->get();
        return response()->json($matches);
    }

    public function show($id): JsonResponse
    {
        $match = MatchRecord::find($id);
        if (!$match) {
            return response()->json(['message' => 'Match not found'], 404);
        }
        return response()->json($match);
    }
}
