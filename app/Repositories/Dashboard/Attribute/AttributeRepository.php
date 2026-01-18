<?php
namespace App\Repositories\Dashboard\Attribute;

use App\Models\Attribute;
use App\Repositories\Base\BaseRepository;

class  AttributeRepository extends BaseRepository implements IAttributeRepository
{

   public function __construct(Attribute $model)
    {
        parent::__construct($model);
    }

      public function getAttributesWithValues()
    {
        return $this->model->with('attributeValues')->get();
    }

       public function getAttributeWithValues($id)
    {
        return $this->model->with('attributeValues')->find($id);
    }





}
