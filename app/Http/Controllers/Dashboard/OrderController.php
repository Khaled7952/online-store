<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\Order\IOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    protected $iOrderService;

    public function __construct(IOrderService $iOrderService)
    {
        $this->iOrderService = $iOrderService;
    }

    public function index()
    {
        return view('dashboard.orders.index');
    }

    public function getAll(Request $request)
    {
        return $this->iOrderService->getAllOrdersForDatatables($request);
    }

    public function show($id)
    {
        $orderWithItems = $this->iOrderService->getOrderById($id);

        if (!$orderWithItems) {
            Session::flash('error', __('dashboard.order_not_found'));
            return redirect()->route('dashboard.orders.index');
        }

        return view('dashboard.orders.show', compact('orderWithItems'));
    }



    public function markDelivered($id)
{
    $order = $this->iOrderService->getOrderById($id);

    if (!$order) {
        Session::flash('error', __('dashboard.order_not_found'));
        return redirect()->back();
    }

    $this->iOrderService->changeStatus($id, 'delivered');
    Session::flash('success', __('dashboard.order_marked_delivered'));
    return redirect()->route('dashboard.orders.show', $id);
}


public function markCompleted($id)
{
    $order = $this->iOrderService->getOrderById($id);

    if (!$order) {
        Session::flash('error', __('dashboard.order_not_found'));
        return redirect()->back();
    }

    $this->iOrderService->changeStatus($id, 'completed');
    Session::flash('success', __('dashboard.order_marked_completed'));
    return redirect()->route('dashboard.orders.show', $id);
}


public function markCancelled($id)
{
    $order = $this->iOrderService->getOrderById($id);

    if (!$order) {
        Session::flash('error', __('dashboard.order_not_found'));
        return redirect()->back();
    }

    $this->iOrderService->changeStatus($id, 'cancelled');
    Session::flash('success', __('dashboard.order_marked_cancelled'));
    return redirect()->route('dashboard.orders.show', $id);
}


public function markPending($id)
{
    $order = $this->iOrderService->getOrderById($id);

    if (!$order) {
        Session::flash('error', __('dashboard.order_not_found'));
        return redirect()->back();
    }

    $this->iOrderService->changeStatus($id, 'pending');
    Session::flash('success', __('dashboard.order_marked_pending'));
    return redirect()->route('dashboard.orders.show', $id);
}

public function markReturned($id)
{
    $order = $this->iOrderService->getOrderById($id);

    if (!$order) {
        Session::flash('error', __('dashboard.order_not_found'));
        return redirect()->back();
    }

    $this->iOrderService->changeStatus($id, 'returned');

    Session::flash('success', __('dashboard.order_marked_returned'));
    return redirect()->route('dashboard.orders.show', $id);
}




}
