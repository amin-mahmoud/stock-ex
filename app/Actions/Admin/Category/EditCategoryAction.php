<?php

namespace App\Actions\Admin\Category;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;

class EditCategoryAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_CATEGORY_UPDATE;


    public function handle($id): Response
    {
        $data['row'] = Category::findOrFail($id);
        $data['categories'] = Category::query()->where('id', '!=', $id)->get() ;

        return Inertia::render('Admin/Category/Edit', compact('data')) ;
    }


}
