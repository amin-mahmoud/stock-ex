<?php

namespace App\Actions\Admin\Brand;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Brand;
 use Spatie\SimpleExcel\SimpleExcelWriter;

class ExportBrandsAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_BRAND_UPDATE;


    public function handle(): void
    {
        $writer = SimpleExcelWriter::streamDownload('stock-tech-brands.xlsx');

        $brands= Brand::all();

        foreach ($brands as $brand)
        {
            $writer->addRow([
                'id' => $brand->id,
                'name' => $brand->name,
            ]);
        }

        $writer->toBrowser();
    }

}
