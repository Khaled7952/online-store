<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendInvoiceMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $orderId;
    public $pdfPath;
    public $locale;
    public $isAdmin;

    public function __construct($orderId, $pdfPath, $locale = 'en', $isAdmin = false)
    {
        $this->orderId = $orderId;
        $this->pdfPath = $pdfPath;
        $this->locale  = $locale;
        $this->isAdmin = $isAdmin;
    }

    public function envelope(): Envelope
    {
        $subject = $this->isAdmin
            ? "🧾 فاتورة عميل جديد - رقم الطلب {$this->orderId}"
            : ($this->locale === 'ar'
                ? "شكراً لتسوقك معنا - فاتورتك الإلكترونية رقم {$this->orderId}"
                : "Thank you for shopping with us - Your invoice #{$this->orderId}");

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        // 🔹 للأدمن: رسالة ثابتة بسيطة
        if ($this->isAdmin) {
            return new Content(
                htmlString: "
                    <div style='font-family:Tahoma, sans-serif; direction:rtl; text-align:right;'>
                        <h3>👋 تم استلام طلب جديد</h3>
                        <p>تم استلام طلب جديد من أحد العملاء، رقم الطلب هو:</p>
                        <p style='font-size:16px; font-weight:bold; color:#007bff;'>#{$this->orderId}</p>
                        <p>تم إرفاق فاتورة العميل في المرفقات أدناه.</p>
                        <p>يرجى مراجعة تفاصيل الطلب من لوحة التحكم.</p>
                        <hr>
                        <small style='color:#666;'>تم الإرسال من النظام تلقائياً.</small>
                    </div>
                "
            );
        }

        $view = $this->locale === 'ar'
            ? 'emails.invoice_ar'
            : 'emails.invoice_en';

        return new Content(
            markdown: $view,
            with: [
                'orderId' => $this->orderId,
                'isAdmin' => $this->isAdmin,
            ],
        );
    }

    public function attachments(): array
    {
        // 🔹 نرفق الفاتورة في الحالتين (للعميل وللأدمن)
        return [
            Attachment::fromPath($this->pdfPath)
                ->as('invoice-' . $this->orderId . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
