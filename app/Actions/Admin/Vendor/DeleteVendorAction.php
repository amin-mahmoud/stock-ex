<?php

namespace App\Actions\Admin\Vendor;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;

class DeleteVendorAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_VENDOR_DELETE ;


    public function handle($id): RedirectResponse
    {
        $vendor =  Vendor::query()->findOrFail($id);
        $vendor->delete();

        return redirect()->route('admin.vendors.index')->with('error', __('Deleted successfully'));
    }

}
