<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    // Show the settings page
    public function index(): View
    {
        // FIX: Changed auth()->user() to Auth::user() to stop the red error
        return view('settings', ['user' => Auth::user()]);
    }

    // Update Profile (Username/Email)
    public function updateProfile(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            // FIX: Changed auth()->id() to Auth::id()
            'email' => 'sometimes|email|max:255|unique:users,email,'.Auth::id(),
        ]);

        $request->user()->update($request->only('name', 'email'));

        return back()->with('status', 'Profile updated successfully!');
    }

    // Update Password
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'Password updated successfully!');
    }

    // Update Preferences (Dropdowns/Switches via AJAX)
    public function updatePreferences(Request $request)
    {
        $data = $request->all();
        $request->user()->update($data);

        return response()->json(['message' => 'Settings saved']);
    }

    // Delete Account
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // FIX: Changed auth()->logout() to Auth::logout()
        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}