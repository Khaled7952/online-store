<?php
namespace App\Repositories\Dashboard\Order;

use App\Models\Order;

class OrderRepository implements IOrderRepository
{
    public function getAll()
    {
        return Order::query()->latest();
    }
public function getById($id)
{
    return Order::with('orderItems')->findOrFail($id);
}


    public function markAsDelivered($order)
    {
        return $order->update(['status' => 'delivered']);
    }

    public function delete($order)
    {
        return $order->delete();
    }

    public function updateStatus($order, $status)
{
    $validStatuses = ['pending', 'completed', 'cancelled', 'delivered', 'returned'];
    if (!in_array($status, $validStatuses)) {
        return false;
    }

    return $order->update(['status' => $status]);
}

}
