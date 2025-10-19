<?php

namespace App\Actions\Admin\Settings;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Classes\GeneralSettings;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;
class EditGeneralSettingsAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_SETTING_INDEX;

    /**
     * @param GeneralSettings $generalSettings
     * @return Response
     */
    public function handle(GeneralSettings $generalSettings): Response
    {
        $keywords = explode(',',  $generalSettings->keywords);
        return Inertia::render('Admin/Settings/EditGeneralSettings',
            compact('generalSettings', 'keywords')) ;
    }
}
