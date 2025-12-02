<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\GalleryController;
use App\Models\MatchRecord;
use App\Models\Gallery;
use App\Models\Member;

// Public API Routes
Route::apiResource('members', MemberController::class);
Route::apiResource('matches', MatchController::class);
Route::apiResource('galleries', GalleryController::class);

// Statistics
Route::get('/stats', function () {
    $members = Member::count();
    $wins = MatchRecord::where('result', 'W')->count();
    $losses = MatchRecord::where('result', 'L')->count();
    $draws = MatchRecord::where('result', 'D')->count();
    $photos = Gallery::count();
    
    return [
        'total_members' => $members,
        'total_wins' => $wins,
        'total_losses' => $losses,
        'total_draws' => $draws,
        'total_photos' => $photos,
        'total_matches' => $wins + $losses + $draws,
    ];
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
