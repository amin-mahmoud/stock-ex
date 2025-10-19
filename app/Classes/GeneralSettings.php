<?php

namespace App\Classes;

use Illuminate\Support\Facades\Storage;
use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $site_name_ar;
    public string $site_name_en;
    public string $description_ar;
    public string $description_en;
    public string $phone;
    public string $email;
    public string $address_ar;
    public string $address_en;

    public string $logo;
    public string $logo_dark;
    public ?string $responsive_logo;
    public ?string $keywords;

    /**
     * @return string
     */
    final public static function group(): string
    {
        return 'general';
    }

    /**
     * @return string
     */
    final public function getLogo()
    {
        if(!$this->logo)
        {
            return asset('/admin/images/stock-tech.svg');
        }

        return Storage::url($this->logo);
    }


    /**
     * @return string
     */
    final public function getResponsiveLogo()
    {
        if(!$this->responsive_logo)
        {
            return asset('/admin/images/logo-responsive.jpg');
        }
        return Storage::url($this->responsive_logo);
    }

}
