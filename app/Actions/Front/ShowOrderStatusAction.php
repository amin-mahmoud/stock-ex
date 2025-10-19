<?php

namespace App\Actions\Front;

use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowOrderStatusAction
{
    use AsAction;

    public function handle(): Response
    {

        return  Inertia::render('Front/OrderStatus');
    }

}
