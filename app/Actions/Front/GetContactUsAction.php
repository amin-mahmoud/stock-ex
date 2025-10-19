<?php

namespace App\Actions\Front;

use App\Classes\GeneralSettings;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class GetContactUsAction
{
    use AsAction;

    public function handle(GeneralSettings $settings): Response
    {
        seo()
            ->type('article')
            ->title(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())))
            ->url(route('home'))
            ->twitter(true)
            ->image($settings->getLogo())
            ->description(data_get($settings, 'description_'.session('session-locale')??app()->getLocale()));

        return  Inertia::render('Front/ContactUs');
    }
}
