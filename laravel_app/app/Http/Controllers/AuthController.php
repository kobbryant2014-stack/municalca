<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            Log::notice('Administrative login succeeded.', [
                'user_id' => Auth::id(),
                'ip_hash' => $this->hashValue($request->ip()),
                'user_agent_hash' => $this->hashValue($request->userAgent()),
            ]);

            return redirect()->intended(route('admin.dashboard'));
        }

        Log::warning('Administrative login failed.', [
            'email_hash' => $this->hashValue(mb_strtolower($credentials['email'])),
            'ip_hash' => $this->hashValue($request->ip()),
            'user_agent_hash' => $this->hashValue($request->userAgent()),
        ]);

        return back()->withErrors(['email' => 'Las credenciales no son válidas.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::notice('Administrative session closed.', [
            'user_id' => $userId,
            'ip_hash' => $this->hashValue($request->ip()),
        ]);

        return redirect()->route('home');
    }

    private function hashValue(?string $value): ?string
    {
        return filled($value) ? hash('sha256', $value) : null;
    }
}
