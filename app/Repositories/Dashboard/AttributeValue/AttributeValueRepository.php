<?php
namespace App\Repositories\Dashboard\AttributeValue;

use App\Models\AttributeValue;
use App\Repositories\Base\BaseRepository;

class  AttributeValueRepository extends BaseRepository implements IAttributeValueRepository
{

     public function __construct(AttributeValue $model)
    {
        parent::__construct($model);
    }

    public function createAttributeValues($attribute , $value)
    {
        return $attribute->attributeValues()->create([
            'value' => $value,
        ]);
    }

    public function deleteAttributeValues($attribute_obj)
    {
        return $attribute_obj->attributeValues()->delete();
    }

}
