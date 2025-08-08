<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type', // 'product' hoặc 'post'
        'slug',
    ];

    // Nhiều-nhiều với sản phẩm
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_tag');
    }

    // Nhiều-nhiều với bài viết
    public function posts()
    {
        return $this->belongsToMany(Post::class, 'post_tag');
    }
}
