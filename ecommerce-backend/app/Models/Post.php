<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'slug',
        'user_id',
        // thêm các trường khác nếu cần
    ];

    // Nhiều-nhiều với danh mục bài viết
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_post');
    }

    // Nhiều-nhiều với thẻ bài viết
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }

    public function thumbnail()
    {
        return $this->morphOne(Media::class, 'mediaable')->where('field', 'thumbnail');
    }
    public function gallery()
    {
        return $this->morphMany(Media::class, 'mediaable')->where('field', 'gallery');
    }
}
