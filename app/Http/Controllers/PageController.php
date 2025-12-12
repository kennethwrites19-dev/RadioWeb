<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{

    public function login()
    {
        return view('login');
    }

    public function admin()
    {
        return view('admin');
    }

    public function home()
    {
        return view('home');
    }

    public function profile()
    {
        return view('profile');
    }

    public function settings(): mixed
    {
        return view('settings');
    }

    public function notif(): mixed
    {
        return view('notif');
    }

    public function postLogin(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:8',
            ]);

            $credentials = $request->only('email', 'password');

            Log::info('Login attempt:', ['email' => $credentials['email']]);

            if (Auth::attempt($credentials)) {

                DB::table('login_attempts')->insert([
                    'user_id' => Auth::id(),
                    'email' => $credentials['email'],
                    'ip_address' => $request->ip(),
                    'created_at' => now(),
                ]);

                return redirect('/home');
            }

            return back()->withErrors(['error' => 'Invalid credentials.']);
        } catch (\Exception $e) {
            Log::error('Login error:', ['message' => $e->getMessage()]);
            return back()->withErrors(['error' => 'An error occurred. Please try again later.']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function password()
    {
        return view('password');
    }

    public function library()
    {
        return view('library');
    }

    public function register(Request $request)
    {
        $Incoming = $request->validate([
            'name' => ['required', 'min:3', 'max:20', Rule::unique('users', 'name')],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'min:8', 'max:15', 'confirmed'],
        ]);

        $Incoming['password'] = Hash::make($Incoming['password']);
        $user = User::create($Incoming);
        Auth::login($user);

        return redirect('/home');
    }

    public function showRegisterForm()
    {
        return view('register');
    }
}
