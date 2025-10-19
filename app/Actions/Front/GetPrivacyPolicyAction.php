<?php

namespace App\Actions\Front;

use App\Classes\GeneralSettings;
use App\Models\Page;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Lorisleiva\Actions\Concerns\AsAction;

class GetPrivacyPolicyAction
{
    use AsAction;

    public function handle(GeneralSettings $settings)#: Response
    {

        $privacy = Page::query()->where('slug', Str::slug(Page::PRIVACY_POLICY))->firstOrFail();

        seo()
            ->type('article')
            ->twitter(true)
            ->title(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())))
            ->url(route('home'))
            ->image($settings->getLogo())
            ->description(data_get($settings, 'description_'.session('session-locale')??app()->getLocale()));

        return  Inertia::render('Front/PrivacyPolicy', compact('privacy'));
    }
}
