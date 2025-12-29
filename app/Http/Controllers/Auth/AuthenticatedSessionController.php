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
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'up_mail' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt([
            'up_mail' => $request->up_mail,
            'password' => $request->password,
        ], $request->boolean('remember'))) {

            return back()->withErrors([
                'up_mail' => 'Invalid UP mail or password.',
            ])->onlyInput('up_mail');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
     }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
