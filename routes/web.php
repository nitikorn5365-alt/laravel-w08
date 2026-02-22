<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpotifyArtistChartController;
Route::get('spotify-artist-chart', [SpotifyArtistChartController::class, 'index']);
Route::get('/', function () {
    return view('welcome');
});
