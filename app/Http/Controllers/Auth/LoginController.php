<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectUser();
        }
        return view('auth.login');
    }

    /**
     * Proses autentikasi user.
     */
    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string', // Bisa username atau email
            'password' => 'required|string',
        ]);

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginField => $request->login,
            'password'  => $request->password,
            'is_active' => true,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectUser();
        }

        throw ValidationException::withMessages([
            'login' => [__('auth.failed')],
        ]);
    }

    /**
     * Logout user.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    /**
     * Redirect user sesuai role masing-masing.
     */
    protected function redirectUser()
    {
        $user = Auth::user();

        if ($user->hasRole('administrator')) {
            return redirect()->intended('/dashboard');
        } elseif ($user->hasRole('pendaftaran')) {
            return redirect()->intended('/queues');
        } elseif ($user->hasRole('laboratorium')) {
            return redirect()->intended('/laboratorium');
        } elseif ($user->hasRole('apotek')) {
            return redirect()->intended('/prescriptions');
        }

        return redirect()->intended('/dashboard');
    }
}
