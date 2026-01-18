<?php

namespace App\Services\Dashboard\Order;

use App\Repositories\Dashboard\Order\IOrderRepository;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class OrderService implements IOrderService
{
    protected $iOrderRepository;

    public function __construct(IOrderRepository $iOrderRepository)
    {
        $this->iOrderRepository = $iOrderRepository;
    }

    public function getAllOrders()
    {
        return $this->iOrderRepository->getAll();
    }

    public function getOrderById($id)
    {
        return $this->iOrderRepository->getById($id);
    }

    public function markOrderAsDelivered($order)
    {
        return $this->iOrderRepository->markAsDelivered($order);
    }

    public function deleteOrder($order)
    {
        // هنرجعها لاحقًا لما نقرر مين عنده صلاحية الحذف
    }

    public function changeStatus($id, $status)
    {
        $order = $this->iOrderRepository->getById($id);
        if (!$order) return false;

        return $this->iOrderRepository->updateStatus($order, $status);
    }


    public function getAllOrdersForDatatables($request)
{
    try {
        $ordersQuery = $this->iOrderRepository->getAll();

        if ($request->has('status') && $request->status != '') {
            $ordersQuery->where('status', $request->status);
        }

        return DataTables::eloquent($ordersQuery)
            ->addIndexColumn()
            ->filter(function ($query) use ($request) {
                if ($search = $request->get('search')['value']) {
                    $query->where(function ($q) use ($search) {
                        $q->where('order_id', 'like', "%{$search}%")
                          ->orWhere('shipment_id', 'like', "%{$search}%")
                          ->orWhere('user_name', 'like', "%{$search}%")
                          ->orWhere('user_phone', 'like', "%{$search}%")
                          ->orWhere('status', 'like', "%{$search}%")
                          ->orWhere('country', 'like', "%{$search}%")
                          ->orWhere('governorate', 'like', "%{$search}%")
                          ->orWhere('city', 'like', "%{$search}%")
                          ->orWhere('street', 'like', "%{$search}%");
                    });
                }
            })
            ->addColumn('order_id', fn($row) => $row->order_id)
            ->addColumn('shipment_id', fn($row) => $row->shipment_id ?? '—')
            ->addColumn('user_name', fn($row) => $row->user_name)
            ->addColumn('user_phone', fn($row) => $row->user_phone)
            ->addColumn('address', fn($row) => "{$row->country}, {$row->governorate}, {$row->city}, {$row->street}")
            ->addColumn('total_price', fn($row) => number_format($row->total_price, 2))
            ->addColumn('status', fn($row) => ucfirst($row->status))
            ->addColumn('created_at', fn($row) => (string) $row->created_at)
            ->addColumn('action', fn($row) => view('dashboard.orders.datatables.action', compact('row')))
            ->rawColumns(['action'])
            ->make(true);
    } catch (\Throwable $e) {
        Log::error('❌ [Order Datatables] ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}



}
