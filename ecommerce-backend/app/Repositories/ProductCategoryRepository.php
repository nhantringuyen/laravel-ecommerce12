<?php

namespace App\Repositories;

use App\Models\Category;

class ProductCategoryRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Category::class;
    }

    // Optional: lấy các category của sản phẩm
    public function getProductCategories()
    {
        return $this->model->where('type', 'product')->get();
    }
}
