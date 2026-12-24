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
            'school' => ['required', 'exists:schools,name'],
            'role' => 'required|in:teacher,student',
            'password' => 'required|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);
        (new RegistrationRequest($data))
            ->forceFill(['school_id' => \App\Models\School::where('name', $data['school'])->value('id')])
            ->save();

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

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect(match (Auth::user()->role) {
                'super_admin' => '/schools',
                'student' => '/my-vouchers',
                'teacher' => '/students',
                default => '/dashboard',
            });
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
