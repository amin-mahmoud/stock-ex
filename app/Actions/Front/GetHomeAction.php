<?php

namespace App\Actions\Front;

use App\Classes\GeneralSettings;
use App\Models\Brand;
use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class GetHomeAction
{
    use AsAction;

    public function handle(GeneralSettings $settings): Response
    {

       $categories = Category::query()
           ->where('published', 1)
           ->where('parent_id', null)
           ->orderBy("name->".app()->getLocale(), 'asc')->get();

       $brands = Brand::where('published', 1)->orderBy("name->".app()->getLocale(), 'asc')->get();

         seo()
             ->type('article')
             ->title(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())) .' | '. __('Home'))
             ->twitter(true)
            ->url(route('home'))
             ->site(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())))
            ->image($settings->getLogo())
            ->description(data_get($settings, 'description_'.session('session-locale')??app()->getLocale()));

       return  Inertia::render('Front/Index', ['categories'=> $categories, 'brands'=> $brands]);
    }
}
