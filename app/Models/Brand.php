<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Sluggable\SlugOptions;
use Spatie\Sluggable\HasSlug;
use Spatie\Translatable\HasTranslations;

class Brand extends Model
{
    use HasFactory, HasTranslations;
    use HasSlug;

    protected $fillable = ['name', 'slug', 'image', 'published'];
    public $translatable = ['name'];

    protected $appends = ['image_url', 'name_text', 'en_name_text'];

    protected $casts = ['published'=> 'boolean'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }


    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    /**
     * @return string
     */
    public function getImageUrlAttribute(): string
    {
        return $this->image == '' ?  asset('admin/images/logo.svg') :Storage::url($this->image);
    }

    public function getNameTextAttribute()
    {
        return $this->name;
    }

    public function getEnNameTextAttribute()
    {
        return $this->getTranslation('name', 'en');
    }
}
