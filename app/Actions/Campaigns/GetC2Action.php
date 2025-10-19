<?php

namespace App\Actions\Campaigns;

use App\Classes\GeneralSettings;
use Lorisleiva\Actions\Concerns\AsAction;

class GetC2Action
{
    use AsAction;

    public function handle(GeneralSettings $settings)
    {
         seo()
             ->type('article')
             ->title(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())) .' | '. __('Home'))
             ->twitter(true)
            ->url(route('home'))
             ->site(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())))
            ->image($settings->getLogo())
            ->description(data_get($settings, 'description_'.session('session-locale')??app()->getLocale()));

       return  view('campaigns.c2');
    }
}
