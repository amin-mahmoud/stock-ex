<?php

namespace App\Actions\Admin\User;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;

class GetUsersAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_CLIENT_INDEX;

    public function handle(ActionRequest $request): Response
    {
         $users = User::query()
             ->orderBy('id', 'desc')
            ->when($request->search, function ($q) use ($request){
                $q->where('name','LIKE', '%'.strtolower($request->search).'%');
            })->paginate(8)->onEachSide(1)->withQueryString();

        $search_key = $this->getSearchQuery($users->url($users->currentPage()));

        return Inertia::render('Admin/User/Index',
            compact('users', 'search_key'));
    }

}
