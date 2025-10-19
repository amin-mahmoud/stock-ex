<?php

namespace App\Actions\Admin\Vendor;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Vendor;
 use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;

class StoreVendorAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_VENDOR_CREATE;

    public function rules(): array
    {

        return [
            'name' => 'required|string|max:250',
            'city' => 'required|string|max:250',
            'address' => 'required|string|max:200',
            'prov' => 'required|string|max:250',
            'countryCode' => 'required|string|max:250',
            'mobile' => 'required|string|unique:vendors,mobile|digits:12',
            'phone' => 'nullable|string|unique:vendors,phone',
            'is_active' => 'required|boolean',
        ];
    }

    public function handle(ActionRequest $request): RedirectResponse
    {

        $vendor = Vendor::query()->create($request->validated());

        return redirect()->route('admin.vendors.index')->with('success', __('Created successfully'));
    }

}
