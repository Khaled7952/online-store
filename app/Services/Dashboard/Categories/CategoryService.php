<?php

namespace App\Services\Dashboard\Categories;

use App\Repositories\Dashboard\Categories\ICategoryRepository;
use App\Utils\ImageManger;
use Yajra\DataTables\Facades\DataTables;

class CategoryService implements ICategoryService
{
    private $iCategoryRepository, $imageManager;

    public function __construct(ICategoryRepository $iCategoryRepository, ImageManger $imageManager)
    {
        $this->iCategoryRepository = $iCategoryRepository;
        $this->imageManager = $imageManager;
    }

    public function getCategories()
    {
        return $this->iCategoryRepository->all();
    }
    public function getCategoriesForDatatable()
    {
        $categories = $this->iCategoryRepository->allWithProductsCount();

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('name', function ($category) {
                return $category->getTranslation('name', app()->getLocale());
            })
            ->addColumn('status', function ($category) {
                return $category->getStatusTranslated();
            })
            ->addColumn('products_count', function ($category) {
                return '<div class="badge badge-pill badge-border border-primary success lg">' . $category->products_count . '</div>';
            })
            ->addColumn('icon', function ($category) {
                return view('dashboard.categories.datatables.icon', compact('category'));
            })
            ->addColumn('action', function ($category) {
                return view('dashboard.categories.actions', compact('category'));
            })
            ->rawColumns(['products_count', 'action'])
            ->make(true);
    }

    public function store(array $data)
    {
        if (isset($data['icon']) && $data['icon'] != null) {

            $file_name = $this->imageManager->uploadSingleImage('/', $data['icon'], 'categories');
            $data['icon'] = $file_name;
        }
        return $this->iCategoryRepository->create($data);
    }

    public function findById($id)
    {
        return $this->iCategoryRepository->find($id);
    }

    public function update(array $data)
    {
        $category = $this->iCategoryRepository->find($data['id']);
        if (!$category) {
            return false;
        }
        if (isset($data['icon']) && $data['icon'] != null) {
            $this->imageManager->deleteImageFromLocal($category->icon);

            $file_name = $this->imageManager->uploadSingleImage('/', $data['icon'], 'categories');
            $data['icon'] = $file_name;
        }
        return $this->iCategoryRepository->update($data['id'], $data);
    }

    public function delete($id)
    {
        return $this->iCategoryRepository->delete($id);
    }

    public function getParentCategories()
    {
        return $this->iCategoryRepository->getParentCategories();
    }

    public function getCategoriesExceptChildren($id)
    {
        return $this->iCategoryRepository->getCategoriesExceptChildren($id);
    }
}
