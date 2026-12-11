<?php

namespace App\Controllers\Api\V1;

use App\Models\CategoryModel;

class Categories extends BaseApi
{
    public function index()
    {
        return $this->respond(['data' => (new CategoryModel())->select('id, name, slug')->orderBy('name')->findAll()]);
    }
}
