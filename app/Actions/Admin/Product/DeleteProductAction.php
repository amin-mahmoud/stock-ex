<?php

namespace App\Actions\Admin\Product;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class DeleteProductAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_PRODUCT_DELETE;

    public function handle($id): RedirectResponse
    {

        $product =  Product::query()->findOrFail($id);

        if ($product->orderItems()->exists() )
        {


            return redirect()->route('admin.products.index')->with('error', __('Can not be deleted !'));
        } else {

            $product->delete();
            return redirect()->route('admin.products.index')->with('error', __('Product deleted successfully'));
        }
    }
}
