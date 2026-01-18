<?php

namespace App\Services\Dashboard\Attribute;

interface IAttributeService
{
    public function getAttributes();
    public function getAttribute($id);
    public function getAttributesForDatatables();
    public function createAttribute($data);
    public function updateAttribute($id, $data);
    public function deleteAttribute($id);
}
