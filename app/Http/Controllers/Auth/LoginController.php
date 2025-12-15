<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    // fallback redirect jika bukan superadmin
    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Gunakan 'username' bukan 'email'
     */
    public function username()
    {
        return 'username';
    }

    /**
     * Redirect berdasarkan role setelah login.
     * Jika idrole == 1 -> admin dashboard.
     */
    protected function redirectTo()
    {
        $user = Auth::user();
        if ($user && isset($user->idrole) && (int) $user->idrole === 1) {
            return route('admin.dashboard');
        }
        return $this->redirectTo;
    }

    /**
     * Optional: override credentials jika butuh (case sensitive handling)
     */
    protected function credentials(Request $request)
    {
        return $request->only($this->username(), 'password');
    }
}