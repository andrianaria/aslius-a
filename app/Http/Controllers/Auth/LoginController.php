<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard'; // Customize the redirect path for successful login

    public function showLoginForm()
    {
        return view('auth.login'); // Customize the login view path
    }

    public function username()
    {
        return 'username'; // Customize the username field (can be 'email' or 'username')
    }
}
