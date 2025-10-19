<?php

namespace App\Actions\Admin\Vendor;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use Inertia\Inertia;
use Inertia\Response;

class CreateVendorAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_VENDOR_CREATE;


    public function handle(): Response
    {
        $data['row'] = [];

        return Inertia::render('Admin/Vendor/Create', compact('data')) ;
    }

}
