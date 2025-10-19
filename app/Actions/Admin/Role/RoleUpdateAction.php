<?php

namespace App\Actions\Admin\Role;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Http\Requests\Admin\RoleRequest;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Silber\Bouncer\BouncerFacade;

class RoleUpdateAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ROLE_UPDATE;


    public function handle(Role $role, RoleRequest $request)
    {
        $data = $request->validated();

        // Sync the abilities with the role first
        $abilities = $data['abilities'] ?? [];
        unset($data['abilities']);
        BouncerFacade::sync($role)->abilities($abilities);

        // Update abilities for admins associated with the role
        $admins = $role->admins;
        foreach ($admins as $admin) {
            $admin->abilities()->detach();

            foreach ($admin->roles as $adminRole) {
                $rolex = Role::with('abilities')->find($adminRole->id);
                foreach ($rolex->abilities ?? [] as $ability) {
                    $admin->allow($ability->name);
                }
            }
        }

        return back()->with('success', __('Updated successfully'));
    }

}
