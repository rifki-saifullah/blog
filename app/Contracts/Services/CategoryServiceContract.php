<?php

namespace App\Contracts\Services;

use App\Http\Requests\Category\CreateCategoryRequest;

interface CategoryServiceContract
{
    public function get(): object;

    public function create(array $data);

    public function find($id): object;
}
