<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Comment;
use Illuminate\Support\Facades\Storage; // Import Storage facade for cleaner path usage

class VideoController extends Controller
{
    /**
     * Show the upload form.
     * * Note: Since you combined music and video upload, this method 
     * might not be strictly needed if you are routing directly to a 
     * combined view (e.g., using a single GET route).
     */
    public function create()
    {
        // This view path might need adjustment if you renamed your blade file.
        return view('videos.upload'); 
    }

    /**
     * Handle the video upload and store metadata.
     */
    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            // File size validation (200MB = 204800 KB)
            'video' => 'required|mimes:mp4,mov,avi,wmv|max:204800', 
            'thumbnail' => 'nullable|image|max:5000', // 5MB
        ]);

        // 2. File Storage
        // Store video in 'storage/app/public/videos'
        // The second argument 'public' ensures the file is stored in the publicly accessible disk
        $videoPath = $request->file('video')->store('videos', 'public');

        // Store thumbnail in 'storage/app/public/thumbnails'
        $thumbPath = $request->hasFile('thumbnail')
            ? $request->file('thumbnail')->store('thumbnails', 'public')
            : null;
        
        // 3. Database Insertion
        // We use Storage::url() to generate a full URL for the asset (optional, but good practice)
        Video::create([
            'title' => $request->title,
            'description' => $request->description,
            // Storing the relative path from the 'public' disk
            'file_path' => $videoPath, 
            'thumbnail' => $thumbPath,
            // Assuming you have a 'user_id' field and use auth()->id() here if users are logged in
            // 'user_id' => auth()->id(), 
        ]);

        // 4. Redirection
        // Redirect back to the previous page (the upload form) with a success message
        return redirect()->back()->with('success', 'Video uploaded successfully!');
    }

    /**
     * Show all videos (Index page).
     */
    public function index()
    {
        $videos = Video::latest()->get();
        return view('videos.index', compact('videos'));
    }
    
    /**
     * Show a single video and its comments.
     */
    public function show($id)
    {
        $video = Video::findOrFail($id);
        $comments = $video->comments()->orderBy('created_at', 'desc')->get();

        return view('videos.show', compact('video', 'comments'));
    }

    /**
     * Handle adding a new comment to a video.
     */
    public function addComment(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'comment'  => 'required'
        ]);

        // Note: It's safer to use the relationship method (if available) or add user_id
        Comment::create([
            'video_id' => $id,
            'username' => $request->username,
            'comment'  => $request->comment
        ]);

        return redirect()->back();
    }
}