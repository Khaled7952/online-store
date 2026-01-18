<?php

namespace App\Services\Dashboard\ReturnedOrders;

interface IReturnedOrdersService
{
    public function createReturnOrder($complaintId);
    public function getComplaintData($complaintId);
    public function getReturnOrderByComplaint($complaintId);
    public function updateReturnOrder($id, array $data);
    public function softDelete($id);
    public function restore($id);
    public function forceDelete($id);
    public function getByStatus($status);
    public function getAll();
    public function getAllForDatatables($request);
}
