<?php

namespace App\Actions\Admin\Category;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class RemoveCategoryImageAction
{
    use AsAction;

    public function handle($id): RedirectResponse
    {
        $category =  Category::query()->findOrFail($id);
        $category->update(['image'=> '']);
        return redirect()->route('admin.categories.index')->with('success', __('Deleted successfully'));
    }

}
