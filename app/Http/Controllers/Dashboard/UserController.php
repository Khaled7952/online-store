<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\Users\IUsersServices;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(IUsersServices $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        return view('dashboard.users.index');
    }

    public function getAll()
    {
        return $this->userService->getUsersForDatatable();
    }

    public function create() {}
    public function store() {}
    public function edit($id) {}
    public function update(Request $request, $id) {}

    public function destroy($id)
    {
        if (!$this->userService->deleteUser($id)) {
            return response()->json([
                'status' => 'error',
                'message' => __('dashboard.error_msg'),
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => __('dashboard.success_msg')
        ], 200);
    }

    public function changeStatus(Request $request)
    {
        if ($this->userService->changeStatus($request->id)) {
            return response()->json([
                'status' => 'success',
                'message' => __('dashboard.success_msg'),
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Status not changed'
        ]);
    }
}
