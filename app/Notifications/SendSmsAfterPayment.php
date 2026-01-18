<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendSmsAfterPayment extends Notification
{
    use Queueable;

    protected $orderId;
    protected $mobile;
    protected $message;
    protected $header;

    public function __construct($orderId, $mobile, $locale = 'ar')
    {
        $this->orderId = $orderId;
        $this->mobile  = $mobile;
        $this->header  = config('app.name');

        if ($locale === 'ar') {
            $this->message = "تم استلام طلبك رقم {$this->orderId} بنجاح.\nجاري العمل عليه الآن، وشكرًا لتسوقك من {$this->header}!";
        } else {
            $this->message = "Your order number {$this->orderId} has been received successfully.\nIt is now being processed — thank you for shopping with {$this->header}!";
        }
    }

    public function via(object $notifiable): array
    {
        return ['sms']; // مش مستخدمة فعليًا بس بنخليها للهيكل
    }

    public function toSms($notifiable)
    {
        // تحويل رقم الموبايل لصيغة دولية
        $dests = preg_replace('/^0/', '966', $this->mobile);

        $apiUrl = "https://api.oursms.com/api-a/msgs";
        $token  = "TRxF805ubpiSztPVqisT";
        $src    = "AltaqniA";
        $body   = $this->message;

        $response = Http::asForm()->post($apiUrl, [
            'token' => $token,
            'src'   => $src,
            'dests' => $dests,
            'body'  => $body,
        ]);

        // تسجيل النتيجة في اللوج
        Log::info('[SMS After Payment]', [
            'mobile' => $this->mobile,
            'status' => $response->successful() ? 'sent' : 'failed',
            'response' => $response->body(),
        ]);

        return $response->successful();
    }

    public function toArray(object $notifiable): array
    {
        return [
            'mobile'  => $this->mobile,
            'orderId' => $this->orderId,
        ];
    }
}
