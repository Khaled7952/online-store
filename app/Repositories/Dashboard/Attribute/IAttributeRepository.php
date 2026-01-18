<?php
namespace App\Repositories\Dashboard\Attribute;

use App\Repositories\Base\IBaseRepositoryInterface;

interface  IAttributeRepository extends IBaseRepositoryInterface
{

    public function getAttributesWithValues();
    public function getAttributeWithValues($id);

}
