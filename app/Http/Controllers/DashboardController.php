<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $cartCount = collect($request->session()->get('cart', []))->sum();

        return view('frontend.auth.dashboard', [
            'user' => $request->user(),
            'cartCount' => $cartCount,
        ]);
    }
}
