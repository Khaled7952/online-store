<?php

namespace App\Livewire\Dashboard\Contact;

use App\Services\Dashboard\Contacts\IContactService;
use Livewire\Component;
use Livewire\Attributes\On;

class ReplayContact extends Component
{
    public $contact;

    public $id;
    public $email;
    public $phone;
    public $replayMessage;

    protected IContactService $contactService;

    public function boot(IContactService $contactService)
    {
        $this->contactService = $contactService;
    }


    #[On('call-replay-contact-component')]
    public function luanchModal($contactId)
    {
        $this->setDataInAttributes($contactId);

        $this->dispatch('luanch-replay-contact-modal');
    }


    public function setDataInAttributes($contactId)
    {
        $this->contact = $this->contactService->getContactById($contactId);

        $this->id     = $this->contact->id;
        $this->email  = $this->contact->email;
        $this->phone  = $this->contact->phone;

        $this->replayMessage = $this->contact->admin_reply ?? '';
    }


    public function replayContact()
    {
        if (!empty($this->contact->admin_reply)) {
            return;
        }

        $replayStatus = $this->contactService->replayContact(
            $this->id,
            $this->replayMessage
        );

        if (!$replayStatus) {
            return;
        }

        $this->dispatch('close-modal');
        $this->dispatch('replay-contact-success', __('dashboard.success_msg'));
        $this->dispatch('refresh-messages');
    }


    public function render()
    {
        return view('livewire.dashboard.contact.replay-contact');
    }
}
