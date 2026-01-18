<?php

namespace App\Services\Dashboard\Page;

use App\Repositories\Dashboard\Page\IPageRepository;
use App\Utils\ImageManger;
use Yajra\DataTables\Facades\DataTables;

class PageService implements IPageService
{
    protected IPageRepository $pageRepository;
    protected ImageManger $imageManager;

    public function __construct(IPageRepository $pageRepository, ImageManger $imageManager)
    {
        $this->pageRepository = $pageRepository;
        $this->imageManager = $imageManager;
    }

    public function getAllForDatatable()
    {
        $pages = $this->pageRepository->all();

        return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('title', fn($page) => $page->getTranslation('title', app()->getLocale()))
            ->addColumn('content', fn($page) => view('dashboard.pages.datatables.content', compact('page')))
            ->addColumn('image', fn($page) => $page->image ? view('dashboard.pages.datatables.image', compact('page')) : __('dashboard.no_image'))
            ->addColumn('action', fn($page) => view('dashboard.pages.datatables.action', compact('page')))
            ->addColumn('slug', fn($page) => $page->slug)
            ->rawColumns(['content', 'image', 'action'])
            ->make(true);
    }

    public function getById($id)
    {
        return $this->pageRepository->find($id);
    }

    public function store(array $data)
    {
        if (!empty($data['image'])) {
            $data['image'] = $this->imageManager->uploadSingleImage('/', $data['image'], 'pages');
        }

        return $this->pageRepository->create($data);
    }

    public function update($id, array $data)
    {
        $page = $this->getById($id);
        if (!$page) {
            return false;
        }

        if (!empty($data['image'])) {
            $this->imageManager->deleteImageFromLocal($page->image);
            $data['image'] = $this->imageManager->uploadSingleImage('/', $data['image'], 'pages');
        }
        return $this->pageRepository->update($id, $data);
    }

    public function delete($id)
    {
        $page = $this->getById($id);
        if (!$page) {
            return false;
        }

        if (!empty($page->image)) {
            $this->imageManager->deleteImageFromLocal($page->image);
        }

        return $this->pageRepository->delete($id);
    }

    public function deleteImage(int $id) {

        return $this->pageRepository->deleteImage($id);
    }
}
