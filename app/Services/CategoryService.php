<?php

namespace App\Services;

use App\Contracts\Services\CategoryServiceContract;
use App\Models\Category;

class CategoryService implements CategoryServiceContract
{
    public function get(): object
    {
        return Category::orderBy('name', 'asc')->get();
    }

    public function create(array $data)
    {
        $category = new Category;
        $category->name = $data['name'];
        $category->save();
    }

    public function find($id): object
    {
        return Category::query()->findOrFail($id);
    }
}
