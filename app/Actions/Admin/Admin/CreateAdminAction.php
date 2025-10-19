<?php

namespace App\Actions\Admin\Admin;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Role;
use Inertia\Inertia;
use Inertia\Response;

class CreateAdminAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMINS_CREATE;


    public function handle(): Response
    {
        $data['row'] = [];
        $data['roles'] = Role::all();

        return Inertia::render('Admin/Admin/Create', compact('data')) ;
    }

}
