<?php

namespace App\Actions\Admin\Brand;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Brand;
 use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class StoreBrandAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_BRAND_CREATE;


    public function rules(): array
    {
        return [
            'name_en' => 'required|string',
            'name_ar' => 'required|string',
            'image' => 'required|file',
            'published' => 'nullable',
        ];
    }

    public function handle(ActionRequest $request): RedirectResponse
    {
        $brand = new Brand;

        $brand->name = [
            'ar'=>$request->name_ar,
            'en'=>$request->name_en,
        ];
        $brand->published = $request->published == 'false' ? 0 : 1;


        if ($request->hasFile('image')) {

            $brand->image = $request->file('image')->store('public/brands-images');
        }

        $brand->save();

        return redirect()->route('admin.brands.index')->with('success', __('Created successfully'));
    }

}
