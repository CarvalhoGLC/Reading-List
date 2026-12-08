<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        // TODO 1: return the view 'auth.register'
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // TODO 2: validate name (required, string, max 255),
        //         email (required, email, unique in the users table) and
        //         password (required, min 8, confirmed). Save the result in $data
        //         (see concept 4)
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);
        // TODO 3: create the user with User::create() using $data
        //         (no Hash::make here, see concept 5)
        $user = User::create($data);
        // TODO 4: log the user in with Auth::login()
        Auth::login($user);
        // TODO 5: regenerate the session (see concept 6)
        $request->session()->regenerate();
        // TODO 6: redirect to '/'
        return redirect("/");
    }
}