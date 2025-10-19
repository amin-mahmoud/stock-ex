<?php

namespace App\Actions\Admin\Category;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;

class StoreCategoryAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_CATEGORY_CREATE;

    public function rules(): array
    {
        return [
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|file',
            'published' => 'nullable',
        ];
    }

    public function handle(ActionRequest $request): RedirectResponse
    {

        $category = new Category;
        $category->name = [
            'ar'=>$request->name_ar,
            'en'=>$request->name_en,
        ];

        $category->parent_id = $request->parent_id;
        $category->published = $request->published == 1 ? 1: 0;

        if ($request->hasFile('image')) {

            $category->image = $request->file('image')->store('public/category-images');
        }

        $category->save();

        return redirect()->route('admin.categories.index')->with('success', __('Created successfully'));
    }

}
