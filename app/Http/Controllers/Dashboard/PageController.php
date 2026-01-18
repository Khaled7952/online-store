<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Services\Dashboard\Page\IPageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PageController extends Controller
{
    protected IPageService $pageService;

    public function __construct(IPageService $pageService)
    {
        $this->pageService = $pageService;
    }
     public function index()
    {
        return view('dashboard.pages.index');
    }

      public function getAll()
    {
        return $this->pageService->getAllForDatatable();
    }

        public function create()
    {
        return view('dashboard.pages.create');
    }

    /**
     * حفظ صفحة جديدة
     */
    public function store(PageRequest $request)
    {
        $data = $request->validated();
        $page = $this->pageService->store($data);

        if (!$page) {
            Session::flash('error', trans('dashboard.error_msg'));
            return redirect()->back();
        }

        Session::flash('success', trans('dashboard.add_msg'));
        return redirect()->route('dashboard.pages.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $page = $this->pageService->getById($id);

        if (!$page) {
            abort(404);
        }

        return view('dashboard.pages.edit', compact('page'));
    }

    public function update(PageRequest $request, $id)
    {
        $data = $request->validated();
        $page = $this->pageService->update($id, $data);

        if (!$page) {
            Session::flash('error', trans('dashboard.error_msg'));
            return redirect()->back();
        }

        Session::flash('success', trans('dashboard.update_msg'));
        return redirect()->route('dashboard.pages.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!$this->pageService->delete($id)) {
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

    public function deleteImage($id)
{
    $deleted = $this->pageService->deleteImage($id);

    if ($deleted) {
        return response()->json([
            'status' => 'success',
            'message' => __('dashboard.image_deleted_successfully')
        ]);
    }

    return response()->json([
        'status' => 'error',
        'message' => __('dashboard.image_not_found')
    ]);
}

}
