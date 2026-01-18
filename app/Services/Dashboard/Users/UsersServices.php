<?php

namespace App\Services\Dashboard\Users;

use Yajra\DataTables\Facades\DataTables;
use App\Repositories\Dashboard\Users\IUsersRepository;
use App\Services\Dashboard\Users\IUsersServices;

class UsersServices implements IUsersServices
{
    protected $userRepository;

    public function __construct(IUsersRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getUsersForDatatable()
    {
        $users = $this->userRepository->all();

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('is_active', function ($user) {
                return $user->getStatusTranslated();
            })
            ->addColumn('country', function ($user) {
                return $user->country?->name;
            })
            ->addColumn('governorate', function ($user) {
                return $user->governorate?->name;
            })
            ->addColumn('city', function ($user) {
                return $user->city?->name;
            })
            ->addColumn('num_of_orders', function ($user) {
                return $user->orders()->count() > 0 ? $user->orders()->count() : __('dashboard.not_found');
            })
            ->addColumn('action', function ($user) {
                return view('dashboard.users.datatables.actions', compact('user'));
            })
            ->make(true);
    }

    /**
     * جلب مستخدم واحد بالـ id
     */
    public function getUser($id)
    {
        return $this->userRepository->find($id);
    }

    /**
     * إضافة مستخدم جديد
     */
    public function storeUser($data)
    {
        return $this->userRepository->create($data);
    }

    /**
     * تحديث بيانات مستخدم
     */
    public function updateUser($data, $id)
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            abort(404);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $this->userRepository->update($id, $data);
    }


    public function deleteUser($id)
    {
        return $this->userRepository->delete($id);
    }


    public function changeStatus($id)
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            return false;
        }

        $status = $user->is_active ? 0 : 1;
        return $this->userRepository->changeStatus($user, $status);
    }
}
