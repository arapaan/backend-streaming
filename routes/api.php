<?php

use App\Http\Controllers\AnimeController;
use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\WatchHistoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', LoginController::class);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/anime', [AnimeController::class, 'getAnimes']);

    Route::get('/genre', [GenreController::class, 'getGenres']);

    Route::get('/episode', [EpisodeController::class, 'getEpisodes']);

    Route::get('/freind', [FriendshipController::class, 'getFriendship']);

    Route::get('/Watch_history', [WatchHistoryController::class, 'getWatchHistory']);
});
