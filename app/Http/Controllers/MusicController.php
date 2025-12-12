<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Music; 

class MusicController extends Controller
{
    /**
     * Handle the music track upload and store its metadata.
     */
    public function store(Request $request)
    {
        // 1. Validation
        // This validates the data coming from the second form in upload.blade.php
        $request->validate([
            'song_title' => 'required|string|max:255',
            'artist' => 'nullable|string|max:100',
            // File size validation (50MB = 51200 KB) 
            'music_file' => 'required|file|mimes:mp3,wav,ogg,flac,m4a|max:51200', 
            // Album art is optional, must be an image, max 2MB (2048 KB)
            'album_art' => 'nullable|image|max:2048', 
        ]);
        
        // 2. File Storage
        
        // Store the Music File and get its relative path (e.g., 'public/music/file.mp3')
        $musicPath = $request->file('music_file')->store('music', 'public');
        
        // Store the Album Art (if provided)
        $albumArtPath = null;
        if ($request->hasFile('album_art')) {
            $albumArtPath = $request->file('album_art')->store('album_art', 'public');
        }

        // --- Generate Public URLs ---
        // Using Storage::url() ensures the link is publicly accessible for playback
        $musicUrl = Storage::url($musicPath);
        $albumArtUrl = $albumArtPath ? Storage::url($albumArtPath) : null;


        // 3. Database Insertion
        
        // Create a new record in the 'music_tracks' table
        Music::create([
            // Use this line if user authentication is required:
            // 'user_id' => auth()->id(), 
            'title' => $request->song_title,
            'artist' => $request->artist,
            'file_path' => $musicUrl, // Storing the public URL of the music file
            'album_art_path' => $albumArtUrl,
        ]);

        // 4. Redirection
        // Redirect back to the upload page, fulfilling your requirement to stay on the same screen.
        return redirect()->back()->with('success', 'Music track uploaded successfully!');
    }
}