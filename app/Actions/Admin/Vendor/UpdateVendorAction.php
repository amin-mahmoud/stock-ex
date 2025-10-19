<?php

namespace App\Actions\Admin\Vendor;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Admin;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Lorisleiva\Actions\ActionRequest;

class UpdateVendorAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_VENDOR_UPDATE;


    public function rules(): array
    {
        return [
            'name' => 'required|string|max:250',
            'city' => 'required|string|max:250',
            'address' => 'required|string|max:200',
            'prov' => 'required|string|max:250',
            'countryCode' => 'required|string|max:250',
            'is_active' => 'required|boolean',

            'phone' => ['nullable', 'string',
                 'string','digits:12',

                Rule::unique(Vendor::class, 'phone')->ignore(request()->id)],

            'mobile' => ['required', 'string',
                Rule::unique(Vendor::class, 'mobile')->ignore(request()->id)],
        ];
    }

    public function handle(ActionRequest $request, $id): RedirectResponse
    {
        $vendor =  Vendor::query()->findOrFail($id);

       $data = $request->validated();

        $data = array_merge($data,['is_active'=>$request->is_active == false ? 0 : 1]);

        $vendor->update($data);

        return redirect()->route('admin.vendors.index')->with('success', __('Updated successfully'));
    }

}
