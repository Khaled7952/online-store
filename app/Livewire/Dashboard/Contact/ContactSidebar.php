<?php

namespace App\Livewire\Dashboard\Contact;

use App\Services\Dashboard\Contacts\IContactService;
use Livewire\Component;
use App\Services\Dashboard\ContactService;

class ContactSidebar extends Component
{
    public $screen = 'inbox';
    protected $listeners = [
        'msg-deleted' => '$refresh',
        'refresh-messages' => '$refresh',
    ];

    protected IContactService $contactService;
    public function boot(IContactService $contactService)
    {
        $this->contactService = $contactService;
    }
    public function selectScreen($screen)
    {
       $this->screen = $screen;
       $this->dispatch('select-screen', $screen);
    }

    // delete All
    public function markAllAsRead()
    {
        $this->contactService->markAllAsRead();
        $this->dispatch('msg-deleted');
    }
    public function deleteAllReadContacts()
    {
        $this->contactService->deleteAllReadedContacts();
        $this->dispatch('msg-deleted');

    }
    public function deleteAllAnswereContacts()
    {
        $this->contactService->deleteAllAnsweredContacts();
        $this->dispatch('msg-deleted');

    }
    public function render()
    {
        return view('livewire.dashboard.contact.contact-sidebar',[
            'inboxCount' => $this->contactService->getInboxContacts()->count(),
            'answeredCount'=> $this->contactService->getAnsweredContacts()->count(),
            'readedCount'=> $this->contactService->getMarkReadContacts()->count(),
            'trashedCount'=> $this->contactService->getTrashedContacts()->count(),
        ]);
    }
}
