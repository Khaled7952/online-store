<?php
namespace App\Repositories\Dashboard\Page;

use App\Repositories\Base\IBaseRepositoryInterface;

interface  IPageRepository extends IBaseRepositoryInterface
{
    public function deleteImage(int $id);
}
