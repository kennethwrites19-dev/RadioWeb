<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;

class HomeController extends Controller
{
    public function index()
    {
        // Load videos you want to display
        $featuredVideos = Video::latest()->take(3)->get();

        return view('home', compact('featuredVideos'));
    }
}
