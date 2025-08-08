<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'slug',
        'image',
        // thêm các trường khác nếu cần
    ];

    // Nhiều-nhiều với danh mục sản phẩm
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }

    // Nhiều-nhiều với thẻ sản phẩm
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_tag');
    }

    // public function thumbnail()
    // {
    //     return $this->belongsTo(Media::class, 'thumbnail_id');
    // }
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
