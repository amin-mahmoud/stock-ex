<?php

namespace App\Actions\Admin\Brand;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Brand;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

class GetBrandsAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_BRAND_INDEX;

    public function handle(): Response
    {
        $brands = Brand::query()
            ->when(request('search'), function (Builder $q) {
                $searchTerm = '%' . request('search') . '%';
                $locale = app()->getLocale();

                $q->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, '$.\"$locale\"'))) LIKE LOWER(?)", [$searchTerm]);
            })
            ->paginate(8)->onEachSide(1)->withQueryString();

        $search_key = $this->getSearchQuery($brands->url($brands->currentPage()));

        return Inertia::render('Admin/Brand/Index', compact('brands', 'search_key'));
    }

}
