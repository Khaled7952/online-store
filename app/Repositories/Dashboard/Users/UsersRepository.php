<?php

namespace App\Repositories\Dashboard\Users;

use App\Models\User;
use App\Repositories\Base\BaseRepository;

class UsersRepository extends BaseRepository implements IUsersRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function changeStatus($user, $status)
    {
        return $user->update([
            'is_active' => $status,
        ]);
    }
}
