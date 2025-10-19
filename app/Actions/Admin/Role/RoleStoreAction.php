<?php

namespace App\Actions\Admin\Role;

use App\Actions\BaseAction;
use App\Classes\Abilities;
 use App\Http\Requests\Admin\RoleRequest;
use App\Models\Role;
 use Silber\Bouncer\BouncerFacade;
use Illuminate\Http\RedirectResponse;

class RoleStoreAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ROLE_CREATE;

    /**
     * @param RoleRequest $request
     * @return RedirectResponse
     */
    public function handle(RoleRequest $request): RedirectResponse
    {
        $data=$request->validated();
        $abilities = $data['abilities'] ?? [];
        unset($data['abilities']);

        $role = Role::query()->create(array_merge($data,['role_type'=> 'admin']));
        $role->save();

        BouncerFacade::sync($role)->abilities($abilities);

         return back()->with('success', __('Created successfully'));
    }
}
