<?php

namespace App\Actions\Admin\Brand;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;

class UpdateBrandAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_BRAND_UPDATE;


    public function rules(): array
    {
        return [
            'name_en' => 'required|string',
            'name_ar' => 'required|string',
            'brand_image' => 'nullable',
            'published' => 'nullable',
        ];
    }

    public function handle(ActionRequest $request, $id): RedirectResponse
    {
        $brand =  Brand::findOrFail($id);

        $brand->name = [
            'ar'=>$request->name_ar,
            'en'=>$request->name_en,
        ];

        $brand->published = $request->published == false ? 0 : 1;

        $brand->update();

        if ($request->hasFile('image'))
        {

            $imagePath = $request->file('image')->store('public/brands-images');
            $brand->update([ 'image' => $imagePath]);
        }

        return redirect()->route('admin.brands.index')->with('success', __('Updated successfully'));
    }

}
