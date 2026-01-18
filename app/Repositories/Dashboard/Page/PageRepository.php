<?php
namespace App\Repositories\Dashboard\Page;

use App\Models\Page;
use App\Repositories\Base\BaseRepository;
use App\Repositories\Dashboard\Page\IPageRepository;

class PageRepository extends BaseRepository implements IPageRepository
{
    public function __construct(Page $model)
    {
        parent::__construct($model);
    }

    public function deleteImage(int $id)
    {
        $page = $this->model->find($id);

        if (!$page || !$page->image) {
            return false;
        }
        $imagePath = public_path('uploads/pages/' . $page->image);

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $page->update(['image' => null]);

        return true;
    }
}
