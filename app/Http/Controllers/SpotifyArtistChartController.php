<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class SpotifyArtistChartController extends Controller
{
    public function index()
    {
        $artistCount = DB::table('spotify_most_streamed_2024')
            ->select(
                DB::raw('count(*) as track_count'),
                DB::raw('artist as artist_name')
            )
            ->groupBy('artist_name')
            ->orderByDesc('track_count')
            ->limit(10) // เอา Top 10 ศิลปิน
            ->pluck('track_count', 'artist_name');

        $labels = $artistCount->keys();
        $data   = $artistCount->values();

        return view('spotify.artist_chart', compact('labels', 'data'));
    }
}