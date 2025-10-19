<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Spatie\SimpleExcel\SimpleExcelReader;

class ImportProducts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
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

    }
}
