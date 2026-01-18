<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Website\CartSyncService;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('website.auth.login');
    }

  public function login(Request $request)
{
    $request->validate([
        'mobile'   => ['required', 'regex:/^05[0-9]{8}$/', 'size:10'],
        'password' => ['required', 'string', 'min:8'],
    ]);

    $credentials = $request->only('mobile', 'password');

    if (!Auth::attempt($credentials, $request->filled('remember'))) {
        return back()->withErrors(['general' => __('website.invalid_credentials')])->withInput();
    }

    $user = Auth::user();

    if (!$user->is_active) {
        Auth::logout();
        return back()->withErrors(['general' => __('website.account_inactive')]);
    }

    $cartSync = new CartSyncService();
    $cartSync->syncRedisToDatabase($user->id);

    return redirect()->intended(route('website.home'));

}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('website.login.get');
    }
}
