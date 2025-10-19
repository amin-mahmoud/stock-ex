<?php

namespace App\Actions\Admin\Campaigns;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Campaign;
use App\Models\TechService;
use Inertia\Inertia;
use Inertia\Response;

class TechServicesAction  extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_CAMPAIGN_INDEX;


    public function handle(): Response
    {
        $techServices = TechService::query()->orderBy('id', 'desc')->paginate(8);
        return Inertia::render('Admin/CampaignRequests/techServices', compact('techServices'));
    }

}
