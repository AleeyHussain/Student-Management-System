<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\RegistrationRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class CustomAuthController extends Controller
{
    /**
     * Show the Registration Form
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Show the Login Form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle Account Registration
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users|unique:registration_requests',
            'phone' => 'required|string|max:20',
            'school' => ['required', Rule::in(config('demo.schools'))],
            'role' => 'required|in:teacher,student',
            'password' => 'required|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);
        RegistrationRequest::create($data);

        return redirect('/register')->with('success', 'Your details have been sent to the admin. You can log in once your account is approved.');
    }

    /**
     * Handle User Login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 1. Logic for Specific Admin Login
        if ($credentials['email'] === 'admin@gmail.com' && $credentials['password'] === '12345678') {
            // Find the admin user record in the database
            $adminUser = User::where('email', 'admin@gmail.com')->where('role', 'admin')->first();

            if ($adminUser) {
                Auth::login($adminUser);
                $request->session()->regenerate();
                return redirect('/batches');
            }
        }

        // 2. Standard Login for Teachers and Students
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;
            
            if ($role == 'admin') {
                return redirect('/batches');
            }
            
            if ($role == 'teacher') {
                return redirect('/students');
            }

            return redirect('/students');
        }

        return back()->withErrors(['email' => 'Invalid Credentials']);
    }

    /**
     * Handle User Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}
