<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        // 1. Get the currently authenticated user
        $user = Auth::user();

        // 2. Validate the incoming data from your HTML form
        $request->validate([
            'name' => 'required|string|max:255',
            'course_year' => 'nullable|string|max:255',
            'favorites' => 'nullable|string|max:255',
            // Image validation: must be an image file, max 2MB (2048 KB)
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        // 3. Handle the Avatar Upload
        if ($request->hasFile('avatar')) {
            
            // A. Check if user already has an avatar and delete the old file to save space
            // We check if the path contains 'storage/' to avoid deleting default placeholders if you have them
            if ($user->avatar && str_contains($user->avatar, 'storage/')) {
                // Convert "storage/avatars/filename.jpg" -> "public/avatars/filename.jpg" for deletion
                $oldPath = str_replace('storage/', 'public/', $user->avatar);
                if (Storage::exists($oldPath)) {
                    Storage::delete($oldPath);
                }
            }

            // B. Store the new file in 'storage/app/public/avatars'
            $path = $request->file('avatar')->store('avatars', 'public');

            // C. Save the path in the database with 'storage/' prefix 
            // so asset() works easily in your view
            $user->avatar = 'storage/' . $path;
        }

        // 4. Update the text fields
        $user->name = $request->input('name');
        $user->course_year = $request->input('course_year');
        $user->favorites = $request->input('favorites');

        
        $user->save();

        // 6. Redirect back to the profile page with a success message
        return redirect()->back()->with('status', 'profile-updated');
    }
}