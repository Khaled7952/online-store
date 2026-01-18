<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttributeRequest;
use App\Services\Dashboard\Attribute\IAttributeService;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    protected $iAttributeService;
    public function __construct(IAttributeService $iAttributeService)
    {
        $this->iAttributeService = $iAttributeService;
    }
    public function index()
    {
        return view('dashboard.attributes.index');
    }

     public function getAll()
    {
        return $this->iAttributeService->getAttributesForDatatables();
    }

      public function create()
    {
        return view('dashboard.attributes.create');
    }

    public function store(AttributeRequest $request)
    {
        $data = $request->except(['_token']);
        $attribute = $this->iAttributeService->createAttribute($data);
        if (!$attribute) {
            return response()->json([
                'status' => 'error',
                'message' => __('dashboard.error_msg'),
            ],500);
        }
        return response()->json([
            'status' => 'success',
            'message' => __('dashboard.add_msg'),
        ],201);
    }

     public function update(AttributeRequest $request, string $id)
    {
        $data = $request->except(['_token']);
        $attribute =  $this->iAttributeService->updateAttribute($id , $data);
        if (!$attribute) {
            return response()->json([
                'status' => 'error',
                'message' => __('dashboard.error_msg'),
            ], 500);
        }
        return response()->json([
            'status' => 'success',
            'message' => __('dashboard.update_msg')
        ], 200);

    }

    public function destroy(string $id)
    {
        if (!$this->iAttributeService->deleteAttribute($id)) {
            return response()->json([
                'status' => 'error',
                'message' => __('dashboard.error_msg'),
            ], 500);
        }
        return response()->json([
            'status' => 'success',
            'message' => __('dashboard.deleted_msg')
        ], 200);
    }
}
