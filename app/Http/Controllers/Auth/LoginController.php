<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'user_type' => 'required|in:admin,teacher',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // "admin" and "teacher" are separate guards (see config/auth.php)
        $guard = $data['user_type'];

        if (Auth::guard($guard)->attempt(['email' => $data['email'], 'password' => $data['password']])) {
            $request->session()->regenerate();

            return redirect()->intended(route($guard.'.dashboard'));
        }

        return back()->withInput($request->only('user_type', 'email'))
            ->with('error', 'Invalid Username/Password!');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('teacher')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
