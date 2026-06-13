<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display login page
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login process
     */
public function store(LoginRequest $request)
{
    $request->authenticate();
    $request->session()->regenerate();

    // Redirect berdasarkan role
    if ($request->user()->role === 'admin') {
        return redirect()->intended('/admin/dashboard');
    }

    return redirect()->intended('/customer/dashboard');
}

    /**
     * Logout
     */
/**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Ubah dari '/' menjadi route('login')
        return redirect()->route('login');
    }
}