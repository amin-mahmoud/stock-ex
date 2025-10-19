<?php

namespace App\Actions\Admin\Category;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

class GetCategoriesAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_CATEGORY_INDEX;

    public function handle(): Response
    {
        $categories = Category::with('parent')
            ->when(request('search'), function (Builder $q) {
                $searchTerm = '%' . request('search') . '%';
                $locale = app()->getLocale();

                $q->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, '$.\"$locale\"'))) LIKE LOWER(?)", [$searchTerm]);
            })
            ->paginate(8)->onEachSide(1)->withQueryString();

        $search_key = $this->getSearchQuery($categories->url($categories->currentPage()));
        
        return Inertia::render('Admin/Category/Index',
            compact('categories', 'search_key'));
    }

}
