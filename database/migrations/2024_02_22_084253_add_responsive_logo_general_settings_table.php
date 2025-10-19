<?php

use Illuminate\Support\Facades\Schema;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

class AddResponsiveLogoGeneralSettingsTable extends SettingsMigration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function ()
        {
            $this->migrator->add('general.responsive_logo',  asset('/admin/images/logo-responsive.jpg'));
        });
    }

};
