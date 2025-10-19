<?php

namespace App\Actions\Admin\Vendor;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Vendor;
use Inertia\Inertia;
use Inertia\Response;

class EditVendorAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_VENDOR_UPDATE;


    public function handle($id): Response
    {

        $data['row'] = Vendor::query()->findOrFail($id);
        return Inertia::render('Admin/Vendor/Edit', compact('data')) ;
    }

}
