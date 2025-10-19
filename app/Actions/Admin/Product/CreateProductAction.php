<?php

namespace App\Actions\Admin\Product;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Brand;
use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;

class CreateProductAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_PRODUCT_CREATE;

    /**
     * @return Response
     */
    public function handle(): Response
    {
        $data['row'] = [];
        $data['categories'] = Category::query()->get();
        $data['brands']   = Brand::query()->get();

        return Inertia::render('Admin/Product/Create', compact('data')) ;
    }
}
