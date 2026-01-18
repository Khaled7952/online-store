<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\ReturnOrders;
use App\Services\Dashboard\ReturnedOrders\IReturnedOrdersService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ReturnOrdersController extends Controller
{
    protected IReturnedOrdersService $service;

    public function __construct(IReturnedOrdersService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return view('dashboard.return_orders.index');
    }

    public function getAll(Request $request)
    {
        return $this->service->getAllForDatatables($request);
    }

    public function store(Request $request)
    {
        $request->validate([
            'complaint_number' => 'required|exists:contacts,complaint_number',
        ]);

        $contact = Contact::where('complaint_number', $request->complaint_number)->first();

        $this->service->createReturnOrder($contact->id);

        Session::flash('success', __('dashboard.return_order_created_success'));
        return redirect()->route('dashboard.returnOrders.index');
    }

    public function edit($id)
    {
        $returnOrder = ReturnOrders::with('complaint')->findOrFail($id);
        return view('dashboard.return_orders.edit', compact('returnOrder'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,shipping,returned',
            'refund_total'   => 'nullable|numeric',
            'shipping_cost'  => 'nullable|numeric',
            'notes'          => 'nullable|string',
        ]);

        $this->service->updateReturnOrder($id, $data);

        Session::flash('success', __('dashboard.return_order_updated'));
        return redirect()->route('dashboard.returnOrders.index', $id);
    }

   public function updateProducts(Request $request, $id)
{
    $validated = $request->validate([
        'products'                     => 'required|array',
        'products.*.product_id'        => 'required|numeric',
        'products.*.name'              => 'required|string',
        'products.*.return_qty'        => 'required|numeric|min:0',
        // 'products.*.status'            => 'required|string',
        'products.*.selected'          => 'nullable',
    ]);

    $filtered = collect($validated['products'])
        ->filter(fn($p) => isset($p['selected']))
        ->values()
        ->all();

    $this->service->updateReturnOrder($id, [
        'products' => $filtered,
    ]);

    Session::flash('success', __('dashboard.return_order_products_updated'));
    return redirect()->route('dashboard.returnOrders.index', $id);
}


    public function destroy($id)
    {
        $this->service->softDelete($id);

        Session::flash('success', __('dashboard.return_order_deleted'));
        return redirect()->route('dashboard.returnOrders.index');
    }
}
