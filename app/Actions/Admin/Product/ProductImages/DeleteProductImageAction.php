<?php

namespace App\Actions\Admin\Product\ProductImages;

use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteProductImageAction
{
    use AsAction;

    public function handle($id): RedirectResponse
    {
        $image = ProductImage::find($id)?->delete();
        return redirect()->back()->with('success', __('Deleted successfully'));
    }

}
