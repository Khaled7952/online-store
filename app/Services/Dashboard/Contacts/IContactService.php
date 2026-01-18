<?php

namespace App\Services\Dashboard\Contacts;

interface IContactService
{
    public function getMarkReadContacts($keyword = null);
    public function getUnreadContacts($keyword = null);
    public function getInboxContacts($keyword = null);
    public function getAnsweredContacts($keyword = null);
    public function getTrashedContacts($keyword = null);
    public function getContactById($id);
    public function deleteContact($id);
    public function markAsRead($id);
    public function markUnread($id);
    public function restoreContact($id);
    public function forceDeleteContact($id);
    public function deleteAllReadedContacts();
    public function markAllAsRead();
    public function deleteAllAnsweredContacts();
    public function latestContact();
    public function replayContact($contactId, $replayMessage);
}
