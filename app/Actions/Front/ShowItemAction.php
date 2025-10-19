<?php

namespace App\Actions\Front;

use App\Classes\GeneralSettings;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowItemAction
{
    use AsAction;
    public function handle($slug, GeneralSettings $settings): Response
    {
        $product = Product::query()->with('product_images', 'category', 'brand')->where([
            'slug'=> $slug,
            'published'=> 1,
        ])->firstOrFail();

        seo()->title($product->title)
            ->twitter(true)
            ->url(route('front.product.show', $product->slug))
            ->type('article')
            ->image($product->product_images?->first()?->image_url??$settings->getLogo())
            ->description( $product->short_description?? data_get($settings, 'description_'.session('session-locale')??app()->getLocale()));

        return  Inertia::render('Front/ShowItem', compact('product'));
    }

}
