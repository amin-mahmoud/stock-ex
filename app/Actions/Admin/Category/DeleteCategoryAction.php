<?php

namespace App\Actions\Admin\Category;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;

class DeleteCategoryAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_CATEGORY_DELETE;


    public function handle($id): RedirectResponse
    {
        $category =  Category::query()->findOrFail($id);
        $category->delete();
        return redirect()->route('admin.categories.index')->with('error', __('Deleted successfully'));
    }

}
