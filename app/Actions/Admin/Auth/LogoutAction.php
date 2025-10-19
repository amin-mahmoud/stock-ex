<?php

namespace App\Actions\Admin\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Lorisleiva\Actions\Concerns\AsAction;

class LogoutAction
{
    use AsAction;

    /**
     * @return RedirectResponse
     */
    public function handle(): RedirectResponse
    {
        Auth::guard('admin')->logout();
        return to_route('admin.login');
    }
}
