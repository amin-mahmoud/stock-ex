<?php

namespace App\Classes;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

/**
 * used to get and set locale of the current session.
 * @author Omar Hossam EL-Din Kandil <okandil273@gmail.com>
 */
class Localization
{
    /**
     * will get the current language of the session
     * @return string $locale
     */
    public static function getLocale(): string
    {
        $locale = App::getLocale();
        return $locale;
    }

    /**
     * will set the current language of the session
     * @param string $language
     * @return bool
     */
    public static function setLocale(string $language): bool
    {
        $language = match ($language) {
            'en' => 'en',
            'ar' => 'ar',
            '*' => '*',
            default => 'ar'
        };
        return App::setLocale($language) ?? true;
    }

    public static function getHtmlDirection(): string
    {
        return App::getLocale() == 'ar' ? 'rtl' : 'ltr';
    }

    public static function setLocaleHeader($locale = '')
    {
        /*if ($locale==''){
            $locale = request()->header('Content-Language');
            if (!$locale)
                return response()->json(['message' => Lang::get('auth.setHeaderLang')], 200);
        }*/
        if ($locale != '')
            self::setLocale($locale);
    }
}
