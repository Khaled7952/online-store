<?php

namespace App\Notifications;

use Ichtrojan\Otp\Otp;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendOtpMobileNotify extends Notification
{
    use Queueable;

    protected $otp;
    protected $message;
    protected $header;

    public function __construct($type = 'register')
{
    if ($type === 'reset') {
        $this->header =  config('app.name');
        $this->message = "يرجى استخدام هذا الكود لاستعادة كلمة المرور الخاصة بك.";
    } else {
        $this->header = config('app.name');
        $this->message = "يرجى استخدام هذا الكود لتفعيل حسابك.";
    }

    $this->otp = new Otp;
}


    public function via(object $notifiable): array
    {
        return ['sms'];
    }

    public function toSms($notifiable)
    {

        $otp = $this->otp->generate($notifiable->mobile, 'numeric', 5 , 1);

        $dests = preg_replace('/^0/', '966', $notifiable->mobile);

        $apiUrl = "https://api.oursms.com/api-a/msgs";
        $token = "TRxF805ubpiSztPVqisT";
        $src = "AltaqniA";
        $body = "{$otp->token}\n{$this->message}";

        $response = Http::asForm()->post($apiUrl, [
            'token' => $token,
            'src'   => $src,
            'dests' => $dests,
            'body'  => $body,
        ]);

        return $otp->token;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'mobile' => $notifiable->mobile,
        ];
    }
}
