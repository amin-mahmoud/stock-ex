<?php

namespace App\Actions\Admin\Category;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Category;
use Inertia\Inertia;

class CreateCategoryAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_CATEGORY_CREATE;


    public function handle()
    {
        $data['categories'] = Category::all() ;

        return Inertia::render('Admin/Category/Create', compact('data')) ;
    }

    protected function formatCategory($category)
    {
        $formattedCategory = [
            'id'   => $category->id,
            'name' => $category->name,
        ];

        return $formattedCategory;
    }

}
