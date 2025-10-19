<?php

namespace App\Actions\Admin\Product;

use App\Jobs\ImportProducts;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;
use Illuminate\Support\Facades\Storage;
use Spatie\SimpleExcel\SimpleExcelReader;


class BulkUploadAction
{
    use AsAction;

    public function rules()
    {
        return [
            'csv' => ['required', 'file', 'mimes:csv'],
        ];
    }
    public function handle(ActionRequest $request)
    {

        $newCsvFilePath = $request->file('csv')->storeAs('public', 'products_new.csv');

        Storage::move($newCsvFilePath, 'public/products.csv');

        $rows =  SimpleExcelReader::create(storage_path('app/public/products.csv'))
            ->useDelimiter(',')
            ->useHeaders(['ID','Title_ar','Title_en', 'Published','Description_ar',
                'Description_en','Short_description_ar','Short_description_en',
                'InStock',  'Quantity',  'Price', 'min_per_order', 'brand_id', 'category_id'])
            ->getRows();

        foreach ($rows as $row) {

            try {
                Product::firstOrCreate(
                    [
                        'quantity' => $row['Quantity'],
                        'price' => $row['Price'],
                        'min_per_order' => $row['min_per_order'],
                        'brand_id' => $row['brand_id'],
                        'category_id' => $row['category_id'],
                    ],
                    [
                        'title' => [
                            'ar' => $row['Title_ar'],
                            'en' => $row['Title_en'],
                        ],
                        'published' => 0,
                        'description' => [
                            'ar' => $row['Description_ar'],
                            'en' => $row['Description_en'],
                        ],
                        'short_description' => [
                            'ar' => $row['Short_description_ar'],
                            'en' => $row['Short_description_en'],
                        ],
                        'inStock' => 1,
                        'quantity' => $row['Quantity'],
                        'price' => $row['Price'],
                        'min_per_order' => $row['min_per_order'],
                        'brand_id' => $row['brand_id'],
                        'category_id' => $row['category_id'],
                    ]
                );
            } catch (QueryException $e) {

                Log::alert('message', [$e->getMessage()]);
            }
        }

        return back()->with('success', __('Your products have been uploaded'));
    }

}
