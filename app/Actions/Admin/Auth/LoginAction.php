<?php

namespace App\Actions\Admin\Auth;

use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class LoginAction
{
    use AsAction;

    /**
     * @param ActionRequest $request
     * @return Response
     */
    public function handle(ActionRequest $request): Response
    {

        return Inertia::render('Admin/Auth/Login');
    }
}
