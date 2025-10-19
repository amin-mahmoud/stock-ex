<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Sluggable\SlugOptions;
use Spatie\Sluggable\HasSlug;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasSlug, HasFactory, HasTranslations;

    protected $fillable = ['name', 'parent_id', 'image', 'slug', 'published'];
    public $translatable = ['name'];
    protected $appends = ['image_url', 'name_text', 'en_name_text'];
    protected $casts = ['published'=> 'boolean'];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function getNameTextAttribute()
    {
        return $this->name;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image == '' ? asset('admin/images/logo.svg')
            : Storage::url($this->image);
    }

    public function getEnNameTextAttribute()
    {
        return $this->getTranslation('name', 'en');
    }
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }
}
