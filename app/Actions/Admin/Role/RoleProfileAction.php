<?php

namespace App\Actions\Admin\Role;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Role;
use Inertia\Inertia;

class RoleProfileAction extends BaseAction
{

    public Abilities $ability = Abilities::MODULE_ROLE_UPDATE;


    /**
     * @param Role $role
      */
    public function handle(Role $role)
    {
        $this->checkAbility(Abilities::MODULE_ROLE_UPDATE);

        $data['row'] = $role;

        $data['abilities'] = [
            'admin' => Abilities::getAllAbilitiesGroupByModule(),
         ];

        $role->loadCount('users', 'abilities');

        $role_abilities = $role->abilities->pluck('name')->toArray();


        unset($data['row']['abilities']);

        $data['row']['abilities'] = $role_abilities;

        return Inertia::render('Admin/Role/Edit', compact('data'));
    }


}
