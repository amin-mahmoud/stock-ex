<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\LaravelSettings\Migrations\SettingsMigration;


class CreateGeneralSettingsTable extends SettingsMigration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {

            $this->migrator->add('general.site_name_ar', env('APP_NAME'));
            $this->migrator->add('general.site_name_en',  env('APP_NAME'));

            $this->migrator->add('general.description_ar',  env('APP_NAME'));
            $this->migrator->add('general.description_en',  env('APP_NAME'));

            $this->migrator->add('general.logo',  asset('/admin/images/logo.svg'));
            $this->migrator->add('general.logo_dark',  asset('/admin/images/logo.svg'));

            $this->migrator->add('general.phone',  '');

            $this->migrator->add('general.address_ar',  '');
            $this->migrator->add('general.address_en',  '');
            $this->migrator->add('general.email',  '');
        });
    }

};
