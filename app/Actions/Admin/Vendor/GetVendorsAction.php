<?php

namespace App\Actions\Admin\Vendor;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

class GetVendorsAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_VENDOR_INDEX;

    public function handle(): Response
    {

        $vendors = Vendor::query()
            ->when(request('search'), function (Builder $q) {
                $searchTerm =   request('search')  ;
                $q->where("name", 'LIKE', '%'.$searchTerm.'%');
            })->paginate(8)->onEachSide(1)->withQueryString();

        $search_key = $this->getSearchQuery($vendors->url($vendors->currentPage()));

        return Inertia::render('Admin/Vendor/Index', compact('vendors', 'search_key'));
    }

}
