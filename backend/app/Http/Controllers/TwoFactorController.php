<?php

namespace App\Http\Controllers;

use App\Mail\TwoFactorCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    /**
     * Показва формата за въвеждане на 2FA код. Кодът вече е генериран и изпратен при логин.
     */
    public function index()
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        return view('auth.two_factor');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = Auth::user();

        if (! $user || ! $user->two_factor_code) {
            return redirect()->route('login');
        }

        if ($user->two_factor_expires_at && $user->two_factor_expires_at->lt(now())) {
            $user->resetTwoFactorCode();
            Auth::logout();

            return redirect()->route('login')->withErrors([
                'code' => 'Кодът е изтекъл. Моля, влезте отново.',
            ]);
        }

        if ($request->input('code') !== $user->two_factor_code) {
            return back()->withErrors([
                'code' => 'Невалиден код. Опитайте отново.',
            ]);
        }

        $user->resetTwoFactorCode();

        return redirect()->route('home');
    }
}

