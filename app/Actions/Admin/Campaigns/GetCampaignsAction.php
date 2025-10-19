<?php

namespace App\Actions\Admin\Campaigns;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Campaign;
 use Inertia\Inertia;
use Inertia\Response;

class GetCampaignsAction  extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_CAMPAIGN_INDEX;


    public function handle(): Response
    {
        $campaigns = Campaign::query()->orderBy('id', 'desc')->paginate(8);
        return Inertia::render('Admin/CampaignRequests/Index', compact('campaigns'));
    }

}
