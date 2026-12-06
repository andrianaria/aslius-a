<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function welcome()
    {
        $user = auth()->user();
        return view('welcome', compact('user'));
    }
}
