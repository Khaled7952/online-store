<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Notifications\SendOtpMobileNotify;
use Ichtrojan\Otp\Otp;

class ResetPasswordController extends Controller
{
    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showMobileForm()
    {
        Session::forget(['success', 'error', 'message']);
        return view('website.auth.password.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'mobile' => ['required', 'regex:/^05[0-9]{8}$/', 'size:10'],
        ], [
            'mobile.required' => __('website.validation.mobile.required'),
            'mobile.regex'    => __('website.validation.mobile.regex'),
            'mobile.size'     => __('website.validation.mobile.size'),
        ]);

        $user = User::where('mobile', $request->mobile)->first();

        if (!$user) {
            return back()->withErrors(['mobile' => __('website.mobile_not_found')])->withInput();
        }

        if (!$user->is_active) {
            return back()->withErrors(['mobile' => __('website.account_inactive')]);
        }

        Session::put('reset_mobile', $user->mobile);

        $notification = new SendOtpMobileNotify('reset');
        $tempUser = (object)['mobile' => $user->mobile];
        $notification->toSms($tempUser);

        return redirect()->route('website.password.verify.form');
    }

    public function showOtpForm()
    {
        if (!Session::has('reset_mobile')) {
            return redirect()->route('website.login.get');
        }

        return view('website.auth.password.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => ['required', 'numeric']]);

        if (!Session::has('reset_mobile')) {
            return redirect()->route('website.login.get');
        }

        $mobile = Session::get('reset_mobile');
        $otp = app(Otp::class)->validate($mobile, $request->otp);

        if (!$otp->status) {
            return back()->withErrors(['otp' => __('auth.invalid_otp')]);
        }

        Session::put('otp_verified', true);

        return redirect()->route('website.password.reset.form');
    }

    public function showResetForm()
    {
        if (!Session::has('otp_verified') || !Session::has('reset_mobile')) {
            return redirect()->route('website.login.get');
        }

        return view('website.auth.password.reset');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Session::has('reset_mobile')) {
            return redirect()->route('website.login.get');
        }

        $mobile = Session::get('reset_mobile');
        $user = User::where('mobile', $mobile)->first();

        if (!$user) {
            return redirect()->route('website.login.get');
        }

        $user->update([
            'password' => bcrypt($request->password),
        ]);

        Session::forget(['reset_mobile', 'otp_verified']);

        return redirect()->route('website.login.get')
            ->with('success', __('auth.password_reset_success'));
    }
}
