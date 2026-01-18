<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\Slider\ISliderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SliderController extends Controller
{
    protected ISliderService $sliderService;

    public function __construct(ISliderService $sliderService)
    {
        $this->sliderService = $sliderService;
    }

    public function index()
    {
        return view('dashboard.sliders.index');
    }

    public function getAll()
    {
        return $this->sliderService->getAllForDatatable();
    }

    public function store(Request $request)
    {
        $request->validate([
            'file_name'  => ['required', 'mimes:jpeg,png,jpg,gif,svg', 'max:3072'],
        ]);

        $data = $request->only(['note', 'file_name']);
        $slider = $this->sliderService->store($data);

        if (!$slider) {
            Session::flash('error', trans('dashboard.error_msg'));
            return redirect()->back();
        }

        Session::flash('success', trans('dashboard.add_msg'));
        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'file_name'  => ['required', 'mimes:jpeg,png,jpg,gif,svg', 'max:3072'],
        ]);

        $data = $request->only(['note', 'file_name']);
        $slider = $this->sliderService->update($id, $data);

        if (!$slider) {
            Session::flash('error', trans('dashboard.error_msg'));
            return redirect()->back();
        }

        Session::flash('success', trans('dashboard.update_msg'));
        return redirect()->back();
    }

    public function destroy($id)
    {
        if (!$this->sliderService->delete($id)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('dashboard.error_msg'),
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => __('dashboard.deleted_msg'),
        ], 200);
    }
}
