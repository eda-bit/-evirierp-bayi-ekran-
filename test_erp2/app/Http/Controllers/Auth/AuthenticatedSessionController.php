<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Log;  // <-- BU SATIR OLMALI

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        // GİRİŞ LOGU
        Log::create([
            'user_id' => auth()->id(),
            'action' => 'login',
            'description' => 'Kullanıcı giriş yaptı: ' . auth()->user()->email,
            'ip_address' => $request->ip()
        ]);

        $user = auth()->user();

        if ($user->role === 'superadmin') {
            return redirect()->route('bayiler.index');
        }

        return redirect()->route('dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // ÇIKIŞ LOGU
        if (auth()->check()) {
            Log::create([
                'user_id' => auth()->id(),
                'action' => 'logout',
                'description' => 'Kullanıcı çıkış yaptı: ' . auth()->user()->email,
                'ip_address' => $request->ip()
            ]);
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}