<?php

namespace App\Actions\Admin\Role;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Role;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;

class RoleIndexAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ROLE_INDEX;
    public function handle(ActionRequest $request): Response
    {
        $roles  = Role::query()
            ->withCount('abilities','admins')
            ->when($i=data_get($request,'search'), fn($q) => $q->where('name', 'like', "%" . trim($i) . "%")->orwhere('title', 'like', "%" . trim($i) . "%"));

         $roles =$roles->paginate();

         return Inertia::render('Admin/Role/Index', compact('roles'));
    }

}
