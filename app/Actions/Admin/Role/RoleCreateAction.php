<?php

namespace App\Actions\Admin\Role;

use App\Actions\BaseAction;
use App\Classes\Abilities;

use Inertia\Inertia;

class RoleCreateAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ROLE_CREATE;


    /**
     * @return \Inertia\Response
     */
    public function handle(): \Inertia\Response
    {
        $data['abilities']=[
            'admin'=> Abilities::getAllAbilitiesGroupByModule(),
         ];


        return Inertia::render('Admin/Role/Create',compact('data'));
    }


}
