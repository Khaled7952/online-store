<?php

namespace App\Repositories\Dashboard\Users;

use App\Repositories\Base\IBaseRepositoryInterface;

interface IUsersRepository extends IBaseRepositoryInterface
{
    public function changeStatus($user, $status);
}

