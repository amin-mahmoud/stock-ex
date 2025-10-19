<?php

namespace App\Actions\Admin\Brand;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Brand;
use Inertia\Inertia;

class EditBrandAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_BRAND_UPDATE;


    public function handle($id)
    {
        $data['row'] = Brand::findOrFail($id);

        return Inertia::render('Admin/Brand/Edit', compact('data')) ;
    }

}
