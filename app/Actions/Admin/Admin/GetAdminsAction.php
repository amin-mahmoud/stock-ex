<?php

namespace App\Actions\Admin\Admin;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Admin;
use Inertia\Inertia;
use Inertia\Response;

class GetAdminsAction extends BaseAction
{

   public Abilities $ability = Abilities::MODULE_ADMINS_INDEX;

    public function handle(): Response
    {


        $admins = Admin::query() ->with('roles')->paginate(8);

        return Inertia::render('Admin/Admin/Index', compact('admins'));
    }

}
