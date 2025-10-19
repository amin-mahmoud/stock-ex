<?php

use Illuminate\Support\Facades\Schema;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

class AddKeywordsToGeneralSettingsTable extends SettingsMigration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function ()
        {
            $cats = \App\Models\Category::pluck('name')?->toArray();
               $keywords = implode(',',  $cats);
            $this->migrator->add('general.keywords',   $keywords??[]);
        });
    }

};
