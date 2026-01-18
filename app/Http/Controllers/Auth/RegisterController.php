<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Notifications\SendOtpMobileNotify;
use App\Services\Website\CartSyncService;
use Ichtrojan\Otp\Otp;

class RegisterController extends Controller
{
    protected $redirectTo = '/profile';

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        Session::forget(['success', 'error', 'message']);
        return view('website.auth.register');
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        if (!$this->checkTerms($request->input('terms'))) {
            return back()->withErrors(['terms' => __('auth.accept_terms')])->withInput();
        }

        $data = $request->only(['name', 'mobile', 'password', 'country_id', 'governorate_id', 'city_id']);
        Session::put('pending_register_user', $data);

        $notification = new SendOtpMobileNotify();
        $tempUser = (object)['mobile' => $data['mobile']];
        $notification->toSms($tempUser);

        return redirect()->route('website.verify.mobile');
    }

    protected function checkTerms($terms)
    {
        return $terms == 'on' || $terms == 1;
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'regex:/^05[0-9]{8}$/', 'size:10', 'unique:users,mobile'],
            'password' => ['required', 'string', 'min:8'],
            'country_id' => ['required', 'exists:countries,id'],
            'governorate_id' => ['required', 'exists:governrates,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'terms' => ['in:on,off'],
        ]);
    }

    public function showVerifyMobileForm()
    {
        if (!Session::has('pending_register_user')) {
            return redirect()->route('website.register.get');
        }

        return view('website.auth.verify_mobile');
    }

    public function verifyMobile(Request $request)
    {
        $request->validate(['otp' => ['required', 'numeric']]);

        if (!Session::has('pending_register_user')) {
            return redirect()->route('website.register.get');
        }

        $data = Session::get('pending_register_user');
        $otp = app(Otp::class)->validate($data['mobile'], $request->otp);

        if (!$otp->status) {
            return back()->withErrors(['otp' => __('auth.invalid_otp')]);
        }

        $user = User::create([
            'name' => $data['name'],
            'mobile' => $data['mobile'],
            'password' => Hash::make($data['password']),
            'country_id' => $data['country_id'],
            'governorate_id' => $data['governorate_id'],
            'city_id' => $data['city_id'],
            'is_mobile_verified' => true,
            'mobile_verified_at' => now(),
        ]);
        $user->cart()->create();
        $cartSync = new CartSyncService();
       $cartSync->syncRedisToDatabase($user->id);
        Session::forget('pending_register_user');
        auth()->login($user);

       return redirect()->intended(route('website.home'));
    }

    public function resendOtp()
    {
        if (!Session::has('pending_register_user')) {
            return redirect()->route('website.register.get');
        }

        $data = Session::get('pending_register_user');
        $notification = new SendOtpMobileNotify();
        $tempUser = (object)['mobile' => $data['mobile']];
        $notification->toSms($tempUser);

        return back();
    }
}
