<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show the Login form
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('login');
    }

    // Handle Login form submission
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to log in with email and password
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Block deactivated accounts
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('error', 'Your account has been deactivated by Admin.')->onlyInput('email');
            }

            // Regenerate session ID to prevent session fixation attacks
            $request->session()->regenerate();

            return $this->redirectByRole($user);
        }

        return back()->with('error', 'Invalid email or password.')->onlyInput('email');
    }

    // Show the Patient Registration form
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('register');
    }

    // Handle new Patient Registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'phone' => ['required', 'string', 'max:30'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        // Save both User and Patient records together safely
        $user = DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'patient',
                'is_active' => true,
            ]);

            Patient::create([
                'user_id' => $newUser->id,
                'phone' => $validated['phone'],
                'gender' => $validated['gender'],
                'age' => $validated['age'],
                'blood_group' => $validated['blood_group'] ?? null,
                'city' => $validated['city'],
                'address' => $validated['address'] ?? null,
            ]);

            return $newUser;
        });

        // Automatically log in the newly registered patient
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/patient-dashboard')->with('success', 'Welcome to MediConnect, ' . $user->name . '!');
    }

    // Log out the current user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out successfully.');
    }

    // Helper method to send each role to its own dashboard
    private function redirectByRole(User $user)
    {
        if ($user->role === 'admin') {
            return redirect('/admin-dashboard')->with('success', 'Welcome back, Admin!');
        }

        if ($user->role === 'doctor') {
            return redirect('/doctor-dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return redirect()->intended('/patient-dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
    }
}