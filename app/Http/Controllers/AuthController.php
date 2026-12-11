<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    /**
     * Show the login form.
    */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login form submission.
    */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)){
            throw ValidationException::withMessages([
                'email'=>'The Provided credentials are incorrect.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('courses.index'));
    }

    /**
     * Show the registration form.
    */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration form submission.
    */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'=>['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('courses.index');
    }

    /**
     * Handle logout request.
    */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
