<?php

namespace App\Services\Dashboard\Page;

interface IPageService
{
     public function getAllForDatatable();
     public function getById($id);
     public function store(array $data);
      public function update($id, array $data);
      public function delete($id);
      public function deleteImage(int $id);
}


