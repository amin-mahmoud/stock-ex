<?php

namespace App\Actions\Front\Profile;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Inertia\Inertia;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateAvatarAction
{
    use AsAction;
    public function handle(ActionRequest $request)
    {

        if ($request->hasFile('image')) {

            $image = $request->file('image')->store('public/brands-images');
        }



   }

}
