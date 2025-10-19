<?php

namespace App\Actions\Admin\Product;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;

class GetProductsAction extends BaseAction
{

    public Abilities $ability = Abilities::MODULE_ADMIN_PRODUCT_INDEX;

    public function handle(ActionRequest $request): Response
    {

        $products = Product::with('category', 'brand', 'product_images')
            ->when(request('search'), function (Builder $q) {
                $searchTerm = '%' . request('search') . '%';
                $locale = app()->getLocale();

                $q->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, '$.\"$locale\"'))) LIKE LOWER(?)", [$searchTerm]);
            })
            ->orderBy('id', 'desc')->paginate(20)->onEachSide(1)->withQueryString();

        $categories = Category::query()->has('products')->get();
        $brands = Brand::query()->has('products')->get();

        $search_key = $this->getSearchQuery($products->url($products->currentPage()));

        return Inertia::render('Admin/Product/Index',
            compact('products', 'categories', 'brands', 'search_key'));
    }



}
