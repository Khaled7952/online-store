<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReplayContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $replyMessage, $clientName, $orderNumber;

    public function __construct($clientName, $replyMessage, $orderNumber)
    {
        $this->clientName   = $clientName;
        $this->replyMessage = $replyMessage;
        $this->orderNumber  = $orderNumber;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'رد من متجرنا بخصوص طلب الاسترجاع للطلب رقم: ' . $this->orderNumber,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.replay-contact',
            with: [
                'clientName'   => $this->clientName,
                'replyMessage' => $this->replyMessage,
                'orderNumber'  => $this->orderNumber,
            ],
        );
    }
}
