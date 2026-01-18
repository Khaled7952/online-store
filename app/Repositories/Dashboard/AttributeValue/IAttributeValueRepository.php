<?php
namespace App\Repositories\Dashboard\AttributeValue;

use App\Repositories\Base\IBaseRepositoryInterface;

interface  IAttributeValueRepository extends IBaseRepositoryInterface
{
        public function createAttributeValues($attribute , $value);
        public function deleteAttributeValues($attribute_obj);

}
