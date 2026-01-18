<?php

namespace App\Notifications;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class CreateReturnRequestNotification extends Notification
{
    use Queueable;

    public Contact $contact;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type'            => 'new_contact_message',
            'title'           => __('dashboard.new_customer_message'),
            'customer_name'   => $this->contact->name,
            'customer_phone'  => $this->contact->phone,
            'url'             => route('dashboard.contacts.index'),
            'created_at'      => now()->toDateTimeString(),
        ];
    }

    public function databaseType($notifiable): string
    {
        return 'CreateReturnRequestNotification';
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }

    public function broadcastType(): string
    {
        return 'CreateReturnRequestNotification';
    }
}
