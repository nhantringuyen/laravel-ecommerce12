<?php

namespace App\Repositories;

use App\Models\Category;

class PostCategoryRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Category::class;
    }

    // Optional: lấy các category của bài viết
    public function getPostCategories()
    {
        return $this->model->where('type', 'post')->get();
    }
}
