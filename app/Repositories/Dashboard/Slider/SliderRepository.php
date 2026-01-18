<?php
namespace App\Repositories\Dashboard\Slider;

use App\Models\Slider;
use App\Repositories\Base\BaseRepository;

class SliderRepository extends BaseRepository implements ISliderRepository
{
    public function __construct(Slider $model)
    {
        parent::__construct($model);
    }

}
