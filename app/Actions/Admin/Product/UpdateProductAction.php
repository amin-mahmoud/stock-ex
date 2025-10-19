<?php

namespace App\Actions\Admin\Product;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;

class UpdateProductAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_PRODUCT_UPDATE;


    public function rules(): array
    {

        return [
            'title_ar' => 'required|string|max:100',
            'title_en' => 'required|string|max:100',
            'short_description_ar' => 'required|string|max:150',
            'short_description_en' => 'required|string|max:150',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',

            'price' => 'required|numeric|max:1000000',
            'weight' => 'nullable|numeric|min:5',
            'min_per_order' =>  'required|numeric|max:1000000',
//            'quantity' => 'nullable|integer',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'inStock' =>'nullable',
            'published' =>'nullable',
        ];
    }
    public function handle(ActionRequest $request, $id): RedirectResponse
    {
        $product =  Product::findOrFail($id);

        $product->title = [
            'ar' => $request->title_ar,
            'en' => $request->title_en,
        ];
        $product->short_description = [
            'ar'=> $request->short_description_ar,
            'en'=> $request->short_description_en,
        ];

        $product->description = [
            'ar'=> $request->description_ar,
            'en'=> $request->description_en,
        ];

         $product->price = $request->price;
         $product->weight = $request->weight;
        $product->quantity = $request->quantity??0;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->min_per_order = $request->min_per_order;
        $product->inStock = $request->inStock == false ? 0 : 1 ;
        $product->published = $request->published  == false ? 0 : 1 ;
        $product->update();


        if ( is_array($request->productImages) && $request->has('productImages'))
        {
            $productImage = $request->productImages;

            foreach ($productImage as $image)
            {
                $imagePath = $image['raw']->store('public/products-images');
                ProductImage::query()->create([
                    'product_id' => $product->id,
                    'image' => $imagePath,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', __('Updated successfully'));
    }

}
