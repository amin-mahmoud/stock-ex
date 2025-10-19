<?php

namespace App\Models;

 use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;

/**
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property integer $quantity
 * @property boolean $published
 * @property boolean $inStock
 * @property integer $min_per_order
 * @property float $price
 * @property  Category $category
 * @property Brand $brand
 * App\Models\Product
 *
 */
class Product extends Model
{
    use HasSlug;
    use HasFactory,  HasTranslations;

    public $translatable = ['title', 'description', 'short_description', 'short_description'];

    protected $appends = ['title_text', 'description_text', 'short_description_text'];

    protected $casts = ['inStock' => 'boolean', 'published' => 'boolean'];

    protected $fillable = [
        'title',
        'short_description',
        'slug',
        'description',
        'quantity',
        'published',
        'inStock',
        'min_per_order',
        'price',
        'weight',
        'category_id',
        'brand_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];


    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function product_images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTitleTextAttribute()
    {
        return $this->title;
    }

    public function getDescriptionTextAttribute()
    {
        return $this->description;
    }

    public function getShortDescriptionTextAttribute()
    {
        return $this->short_description;
    }


    public function scopeFiltered(Builder $quary)
    {
        $childrenIDs = [];

        $catsIDS = request('categories')??[];

        $lastCategory = Category::query()->where([
            'id'=>  Arr::last(request('categories')),
         ])->with('children')->first();


        if ($lastCategory && !$lastCategory->parent_id )
        {
            $catChildren = $lastCategory?->children?->pluck('id')?->toArray()??[];
            $catsIDS = array_unique( array_merge(request('categories'), $catChildren));
        }


        if ($lastCategory && $lastCategory->parent_id )
        {
              $catsIDS = array_diff(request('categories'), [$lastCategory->parent_id ]);
        }

        if (request()->source == 'home' && is_array(request('categories'))) {
            $mainCat = Arr::first(request('categories'));
            $mainCat = Category::query()->where('id', $mainCat)->with('children')->first();
            $childrenIDs = $mainCat?->children?->pluck('id')?->toArray();
        }



        $quary
            ->when(count($catsIDS) , function (Builder $q) use ($catsIDS) {

                 $q->whereIn('category_id', $catsIDS);

             })

            ->when(request('search'), function (Builder $q) {
            $searchTerm = '%' . request('search') . '%';
            $locale = app()->getLocale();

            $q->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, '$.\"$locale\"'))) LIKE LOWER(?)", [$searchTerm]);
            })

            ->when(count($childrenIDs), function (Builder $q) use ($childrenIDs) {

                $q->whereIn('category_id', $childrenIDs);
            })
            ->when(is_array(request('brands')), function (Builder $q) {
                $q->whereIn('brand_id', request('brands'));
            });

    }
}
