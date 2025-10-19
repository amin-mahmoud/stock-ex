<?php

namespace App\Actions\Admin\Category;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;

class UpdateCategoryAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_CATEGORY_UPDATE;

    public function rules(): array
    {
        return [
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable',
            'published' => 'nullable',
        ];
    }
    public function handle(ActionRequest $request, $id): RedirectResponse
    {

        $category =  Category::findOrFail($id);
        $category->name = [
            'ar'=>$request->name_ar,
            'en'=>$request->name_en,
        ];

        $category->parent_id = $request->parent_id;
        $category->published = $request->published == 1 ? 1: 0;

        $category->update();

        if ($request->hasFile('image'))
        {
            $imagePath = $request->file('image')->store('public/categories-images');
            $category->update([ 'image' => $imagePath]);
        }

        return redirect()->route('admin.categories.index')->with('success', __('Updated successfully'));
    }

}
