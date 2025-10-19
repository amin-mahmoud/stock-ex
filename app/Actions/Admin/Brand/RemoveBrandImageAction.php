<?php

namespace App\Actions\Admin\Brand;

use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class RemoveBrandImageAction
{
    use AsAction;

    public function handle($id): RedirectResponse
    {
        $brand =  Brand::query()->findOrFail($id);
        $brand->update(['image'=> '']);
        return redirect()->route('admin.brands.index')->with('success', __('Deleted successfully'));
    }

}
