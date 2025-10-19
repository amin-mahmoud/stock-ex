<?php

namespace App\Actions\Admin\Admin;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Lorisleiva\Actions\ActionRequest;
 use Silber\Bouncer\BouncerFacade;

class UpdateAdminAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMINS_UPDATE;


    public function rules(): array
    {

        return [
            'name' => 'required|string',
             'image' => 'nullable|file',
            'password' => 'nullable|min:6|confirmed',
            'is_active' => 'required',
            'email' => ['required', 'email',
                Rule::unique(Admin::class, 'email')->ignore(request()->id)],

        ];
    }

    public function handle(ActionRequest $request, $id): RedirectResponse
    {

        $admin =  Admin::findOrFail($id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->is_active,
        ];

        if ($request->password){
            $data = array_merge($data,  [
                'password' => bcrypt($request->password),
            ]);
        }

        if ($request->hasFile('image')) {

            $data['image'] = $request->file('image')->store('public/admins-images');
        }


        $admin->update($data);


        $admin->roles()->detach();
        $admin->abilities()->detach();

        $roles = Role::query()->whereIn('id', $request->roles_id)->get();

        foreach ($roles as $role){

            BouncerFacade::assign($role->name)->to($admin);

            foreach($role->abilities??[] as $ability){

                $admin->allow($ability->name);
            }
        }

        return redirect()->route('admin.admins.index')->with('success', __('Updated successfully'));
    }

}
