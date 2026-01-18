<?php

namespace App\Repositories\Dashboard\ReturnedOrders;

interface IReturnedOrdersRepository

{
    public function createNew($complaintId);

    public function getByComplaintId($complaintId);

    public function getComplaintData($complaintId);

    public function updateOrder($id, array $data);

    public function softDelete($id);

    public function restore($id);

    public function forceDelete($id);

    public function searchByStatus($status);

    public function getAll();
}


