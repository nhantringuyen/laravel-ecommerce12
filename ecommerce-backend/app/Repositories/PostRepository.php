<?php

namespace App\Repositories;

use App\Models\Post;

class PostRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Post::class;
    }

    // Optional: thêm method đặc biệt cho bài viết
    public function findBySlug(string $slug): ?Post
    {
        return $this->model->where('slug', $slug)->first();
    }
}