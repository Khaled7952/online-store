<?php
namespace App\Repositories\Dashboard\Order;

interface IOrderRepository
{
    public function getAll();
    public function getById($id);
    public function markAsDelivered($order);
    public function delete($order);
    public function updateStatus($order, $status);

}

