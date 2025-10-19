<?php

namespace App\Actions\Admin\Admin;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;
 use Silber\Bouncer\BouncerFacade;

class StoreAdminAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMINS_CREATE;

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'email' => 'required|email|unique:admins,email',
            'roles_id' => 'required|exists:roles,id',
            'image' => 'nullable|file',
            'password' => 'nullable|min:6|confirmed',
            'is_active' => 'nullable',
        ];
    }

    public function handle(ActionRequest $request): RedirectResponse
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'is_active' => $request->is_active ? true : false,
        ];

        if ($request->hasFile('image')) {

            $data['image'] = $request->file('image')->store('public/admins-images');
        }

        $admin = Admin::create($data);


        $roles = Role::query()->whereIn('id', $request->roles_id)->get();

        foreach ($roles as $role){

            BouncerFacade::assign($role->name)->to($admin);

            foreach($role->abilities??[] as $ability){

                $admin->allow($ability->name);
            }
        }

        return redirect()->route('admin.admins.index')->with('success', __('Created successfully'));
    }

}
