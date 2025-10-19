<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasTranslations;
    protected $fillable = ['title', 'slug','content'];

    protected array $translatable = ['title'];

    protected $appends = ['title_text', 'content_text'];

    const  PRIVACY_POLICY = 'privacy policy';

    protected function titleText(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->title,
        );
    }

    protected function contentText(): Attribute
    {
        return Attribute::make(
            get: fn() => $this-> content,
        );
    }
}
