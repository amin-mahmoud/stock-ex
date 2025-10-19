<?php

namespace App\Actions\Admin\Category;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Category;
use Spatie\SimpleExcel\SimpleExcelWriter;

class ExportCategoriesAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_CATEGORY_INDEX;


    public function handle(): void
    {
        $writer = SimpleExcelWriter::streamDownload('stock-tech-categories.xlsx');

        $categories= Category::all();

        foreach ($categories as $category)
        {
            $writer->addRow([
                'id' => $category->id,
                'name' => $category->name,
                'main category' => $category->parent?->name ?? '---',
            ]);
        }

        $writer->toBrowser();
    }

}
