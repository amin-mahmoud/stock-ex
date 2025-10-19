<?php

namespace App\Actions\Admin\Brand;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use Inertia\Inertia;
use Inertia\Response;

class CreateBrandAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_BRAND_CREATE;


    public function handle(): Response
    {
        $data['row'] = [];

        return Inertia::render('Admin/Brand/Create', compact('data')) ;
    }

}
