<?php
namespace App\Repositories\Dashboard\Contacts;

interface  IContactRepository
{
    public function getInboxContacts($keyword = null);
    public function getMarkReadContacts($keyword = null);
    public function getMarkUnreadContacts($keyword = null);
    public function getAnsweredContacts($keyword = null);
    public function getTrashedContacts($keyword = null);
    public function getContactById($id);
    public function deleteContact($contact);
    public function deleteAllReadedContacts();
    public function markAllAsRead();
    public function deleteAllAnsweredContacts();
    public function markRead($contact);
    public function markUnread($contact);
    public function latestContact();
    public function restoreContact($contact);
    public function forceDeleteContact($contact);
}
