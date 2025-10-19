<?php

namespace App\Actions\Admin\Admin;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Admin;
use App\Models\Role;
use Inertia\Inertia;

class EditAdminAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMINS_UPDATE;


    public function handle($id)
    {
        $data['row'] = Admin::query()->with('roles')->findOrFail($id);
        $data['roles'] = Role::all();

        $data['admin_roles']= $data['row']->roles?->pluck('id')->toArray();

        return Inertia::render('Admin/Admin/Edit', compact('data')) ;
    }

}
