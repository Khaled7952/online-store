<?php

namespace App\Services\Dashboard\Slider;

interface ISliderService
{
    public function getAllForDatatable();
    public function getById($id);
    public function store(array $data);
    public function update($id, array $data);
    public function delete($id);
}
