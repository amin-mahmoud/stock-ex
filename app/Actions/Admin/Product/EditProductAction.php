<?php

namespace App\Actions\Admin\Product;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class EditProductAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_PRODUCT_UPDATE;

    /**
     * @return Response
     */
    public function handle(Product $product): Response
    {
        $data['row'] = $product->load('product_images');
        $data['categories'] = Category::query()->get();
        $data['brands']   = Brand::query()->get();

        return Inertia::render('Admin/Product/Edit', compact('data')) ;
    }
}
