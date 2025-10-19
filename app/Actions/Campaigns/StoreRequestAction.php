<?php

namespace App\Actions\Campaigns;

use App\Classes\GeneralSettings;
use App\Models\Campaign;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class StoreRequestAction
{
    use AsAction;

    public function rules()
    {
        return [
            'campaign_number' => 'integer',
            'name' => 'required|string',
            'phone' => 'required|digits:10',
            'request' => 'required|string',
            'city' => 'required|string',
            'shop' => 'required|string',
        ];
    }
    public function handle( ActionRequest $request): RedirectResponse
    {
         $request->validate();

        Campaign::query()->create($request->all());

       return  Redirect::away('https://api.whatsapp.com/send?phone=966509435150');
    }
}
