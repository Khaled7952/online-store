<?php
namespace App\Repositories\Dashboard\ReturnedOrders;

use App\Models\ReturnOrders;
use App\Models\Contact;

class ReturnedOrdersRepository implements IReturnedOrdersRepository
{
    public function createNew($complaintId)
{
    return ReturnOrders::create([
        'complaint_id'  => $complaintId,
        'products'      => [],
        'shipping_cost' => 0,
        'refund_total'  => 0,
        'status'        => 'pending',
        'notes'         => null,
    ]);
}


    public function getComplaintData($complaintId)
    {
        return Contact::findOrFail($complaintId);
    }

    public function getByComplaintId($complaintId)
    {
        return ReturnOrders::where('complaint_id', $complaintId)->first();
    }

    public function updateOrder($id, array $data)
    {
        $order = ReturnOrders::findOrFail($id);
        $order->update($data);
        return $order;
    }

    public function softDelete($id)
    {
        return ReturnOrders::findOrFail($id)->delete();
    }

    public function restore($id)
    {
        return ReturnOrders::withTrashed()->findOrFail($id)->restore();
    }

    public function forceDelete($id)
    {
        return ReturnOrders::withTrashed()->findOrFail($id)->forceDelete();
    }

    public function searchByStatus($status)
    {
        return ReturnOrders::where('status', $status)->latest();
    }

    public function getAll()
    {
        return ReturnOrders::with('complaint')->latest();

    }
}
