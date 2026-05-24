<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Condo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin(string $slug)
    {
        $condo = Condo::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('auth.login', compact('condo'));
    }

    public function login(Request $request, string $slug)
    {
        $condo = Condo::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = \App\Models\User::where('email', $credentials['email'])
            ->where('condo_id', $condo->id)
            ->where('is_active', true)
            ->first();

        if (!$user || !\Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'Credenciais inválidas.'])->withInput();
        }

        Auth::login($user, $request->boolean('remember'));

        return redirect()->route('dashboard', $slug);
    }

    public function logout(Request $request, string $slug)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login', $slug);
    }
}
