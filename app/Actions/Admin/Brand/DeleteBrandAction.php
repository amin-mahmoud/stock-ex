<?php

namespace App\Actions\Admin\Brand;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;

class DeleteBrandAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_BRAND_DELETE;


    public function handle($id): RedirectResponse
    {
        $brand =  Brand::query()->findOrFail($id);
        $brand->delete();
        return redirect()->route('admin.brands.index')->with('error', __('Deleted successfully'));
    }

}
