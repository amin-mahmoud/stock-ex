<?php

namespace App\Actions\Front;

use App\Classes\GeneralSettings;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class GetShopAction
{
    use AsAction;

    public function handle(ActionRequest $request, GeneralSettings $settings): Response
    {
        $products = Product::with('product_images', 'category', 'brand');

        $products = $products->where('published', 1)
            ->orderBy('id', 'desc')
            ->filtered()->paginate(8)->onEachSide(1)->withQueryString();


        $brands = Brand::query()
            ->withCount(['products' => function ($q) {
                $q->where('published', 1);
            }])
            ->where('published', 1)
            ->orderBy("name->en", 'asc')
            ->get();


        $categories = Category::with(['children' => function ($query) {
            $query->withCount(['products' => function ($q) {
                $q->where('published', 1);
            }]);
        }, 'children.parent'])
            ->whereNull('parent_id')
            ->with('parent')
            ->withCount('products')
            ->where('published', 1)
            ->orderBy("name->en", 'asc')
            ->get();

        seo()
            ->type('article')
            ->title(data_get($settings, 'site_name_' . (session('session-locale') ?? app()->getLocale())) . '-' . __('Shop'))
            ->type('article')
            ->url(route('home'))
            ->image($settings->getLogo())
            ->description(data_get($settings, 'description_' . session('session-locale') ?? app()->getLocale()));

        $search_query = $this->getSearchQuery($products->url($products->currentPage()));


        return Inertia::render('Front/Shop', [

            'brands' => $brands,
            'categories' => $categories,
            'products' => $products,
            'selectedCats' => is_array($request->categories) ? $request->categories : [],
            'selectedBrs' => is_array($request->brands) ? $request->brands : [],
            'search' =>  $request->search,
            'search_query' =>  $search_query,
        ]);
    }


    public function getSearchQuery($url)
    {
        $queryString = parse_url($url, PHP_URL_QUERY);
        parse_str($queryString, $queryParams);
        $searchValue = isset($queryParams['search']) ? $queryParams['search'] : null;

        return $searchValue;
    }
}
