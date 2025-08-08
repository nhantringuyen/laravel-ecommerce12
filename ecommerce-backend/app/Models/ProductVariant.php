<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function thumbnail()
    {
        return $this->morphOne(Media::class, 'mediaable')->where('field', 'thumbnail');
    }
    public function gallery()
    {
        return $this->morphMany(Media::class, 'mediaable')->where('field', 'gallery');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_variant_attribute_value');
    }
}
