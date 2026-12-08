<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        // TODO 13: return the view 'auth.login'
        return view('auth.login'); 
    }

    public function store(Request $request): RedirectResponse
    {
        // TODO 14: validate email (required, email) and password (required).
        //          Save the result in $credentials
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        // TODO 15: if Auth::attempt($credentials) succeeds:
        //          - regenerate the session
        //          - redirect to the intended page, falling back to '/'
        //            (see concept 14)
        if (Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended('/');
        }
        // TODO 16: if it fails, go back with an error on 'email':
        //          'These credentials do not match our records.'
        //          and keep only the email input (see concept 12)
        return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
    }

    public function destroy(Request $request): RedirectResponse
    {
        // TODO 17: log the user out
        Auth::logout();
        // TODO 18: invalidate the session and regenerate the CSRF token
        //          (see concept 13)
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // TODO 19: redirect to '/'
        return redirect('/');
    }
}