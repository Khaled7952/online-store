<?php

namespace App\Services\Dashboard\ReturnedOrders;

use App\Repositories\Dashboard\ReturnedOrders\IReturnedOrdersRepository;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class ReturnedOrdersService implements IReturnedOrdersService
{
    protected IReturnedOrdersRepository $repo;

    public function __construct(IReturnedOrdersRepository $repo)
    {
        $this->repo = $repo;
    }

    public function createReturnOrder($complaintId)
    {
        return $this->repo->createNew($complaintId);
    }

    public function getComplaintData($complaintId)
    {
        return $this->repo->getComplaintData($complaintId);
    }

    public function getReturnOrderByComplaint($complaintId)
    {
        return $this->repo->getByComplaintId($complaintId);
    }

    public function updateReturnOrder($id, array $data)
    {
        return $this->repo->updateOrder($id, $data);
    }

    public function softDelete($id)
    {
        return $this->repo->softDelete($id);
    }

    public function restore($id)
    {
        return $this->repo->restore($id);
    }

    public function forceDelete($id)
    {
        return $this->repo->forceDelete($id);
    }

    public function getByStatus($status)
    {
        return $this->repo->searchByStatus($status);
    }

    public function getAll()
    {
        return $this->repo->getAll();
    }

    public function getAllForDatatables($request)
    {
        try {
            $query = $this->repo->getAll();

            if ($request->has('status') && $request->status !== null && $request->status !== '') {
                $query->where('status', $request->status);
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $search = $request->get('search')['value'] ?? null;

                    if ($search) {
                        $query->where(function ($q) use ($search) {
                            $q->where('refund_total', 'like', "%{$search}%")
                                ->orWhere('status', 'like', "%{$search}%")
                                ->orWhereHas('complaint', function ($c) use ($search) {
                                    $c->where('complaint_number', 'like', "%{$search}%")
                                        ->orWhere('order_number', 'like', "%{$search}%")
                                        ->orWhere('name', 'like', "%{$search}%")
                                        ->orWhere('phone', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addColumn('complaint_number', fn($row) => $row->complaint->complaint_number)
                ->addColumn('order_number', fn($row) => $row->complaint->order_number)
                ->addColumn('customer_name', fn($row) => $row->complaint->name)
                ->addColumn('customer_phone', fn($row) => $row->complaint->phone)
                ->addColumn('refund_total', fn($row) => number_format($row->refund_total, 2))
                ->addColumn('status', fn($row) => $row->status)
                ->addColumn('created_at', fn($row) => $row->created_at->format('Y-m-d H:i'))
                ->addColumn('action', fn($row) => view('dashboard.return_orders.datatables.action', compact('row')))
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Throwable $e) {
            Log::error('[ReturnOrders Datatables] ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
