<?php

namespace App\Services\Dashboard\Users;


interface IUsersServices
{
    public function getUsersForDatatable();
    public function getUser($id);
    public function storeUser($data);
    public function updateUser($data, $id);
    public function deleteUser($id);
    public function changeStatus($id);
 }
