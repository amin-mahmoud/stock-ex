<?php

namespace App\Actions\Admin\Role;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;

class RoleDestroyAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ROLE_DELETE;


    /**
     * @param Role $role
     * @return RedirectResponse
     */
    public function handle(Role $role): RedirectResponse
    {

        if (count($role->users) > 0) {

             return redirect()->route('admin.role.index')->with('error', __('Can not be deleted !'));

        } else {

            $role->delete();
            return redirect()->route('admin.role.index')->with('error', __('Deleted Successfully!'));
        }

    }
}
