<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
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
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            // REMOVED 'admin' from validation to prevent unauthorized admin accounts
            'role' => 'required|in:teacher,student' 
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect('/login')->with('success', 'Registration successful! Please login.');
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
