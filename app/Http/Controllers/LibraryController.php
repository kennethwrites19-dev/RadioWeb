<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video; // Assuming your Video model is imported
use App\Models\Music; // Assuming your Music model (for Music Tracks) is imported

class LibraryController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        // 1. Fetch Videos
        $videos = Video::latest()->get();

        // 2. Fetch Music Tracks
        $musicTracks = Music::latest()->get();

        // 3. Pass BOTH variables to the view
        return view('library', compact('videos', 'musicTracks'));
    }
}