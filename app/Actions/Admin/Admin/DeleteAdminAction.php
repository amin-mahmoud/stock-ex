<?php

namespace App\Actions\Admin\Admin;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;

class DeleteAdminAction extends BaseAction
{

    public Abilities $ability = Abilities::MODULE_ADMINS_DELETE;

    public function handle($id): RedirectResponse
    {
        $admin =  Admin::query()->findOrFail($id);
        $admin->roles()->detach();
        $admin->delete();
        return redirect()->route('admin.admins.index')
            ->with('error', __('Deleted successfully'));
    }

}
