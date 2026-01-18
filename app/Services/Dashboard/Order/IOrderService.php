<?php

namespace App\Services\Dashboard\Order;

interface IOrderService
{
    public function getAllOrders();
    public function getOrderById($id);
    public function markOrderAsDelivered($order);
    public function deleteOrder($order);
    public function changeStatus($id, $status);
    public function getAllOrdersForDatatables($request);
}
