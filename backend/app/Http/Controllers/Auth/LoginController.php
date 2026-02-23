<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\TwoFactorCodeMail;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * При всеки нов логин: изтриваме стария 2FA код, генерираме нов и изпращаме по имейл (редирект към /two-factor).
     */
    protected function authenticated(Request $request, $user)
    {
        $user->refresh();
        $user->generateTwoFactorCode();

        Mail::to($user->email)->send(new TwoFactorCodeMail($user));

        return redirect()->route('two-factor.index');
    }

    /**
     * The user has logged out – redirect to Landing page (port 8200).
     */
    protected function loggedOut(Request $request)
    {
        return redirect()->away(config('app.frontend_url', 'http://localhost:8200'));
    }
}
