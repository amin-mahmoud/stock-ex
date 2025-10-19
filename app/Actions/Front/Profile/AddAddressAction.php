<?php

namespace App\Actions\Front\Profile;

use App\Models\UserAddress;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class AddAddressAction
{
    use AsAction;

    public function rules(): array
    {

        return [
            'address1'=> 'required|string|max:255',
            'state'=> 'required|string|max:255',
            "city"=> 'required|string|max:255',
            "phone"=> 'required|numeric|digits:10',
        ];
    }

    public function handle(ActionRequest $request)
    {
            $user = $request->user();

           UserAddress::query()->create([
            'address1' => $request->address1,
            'state' => $request->state,
            'city' => $request->city,
            'phone' => $request->phone,
            'country_code' => 'KSA',
            'isMain' => 1,
            'user_id' => $user->id,
        ]);

        return back()->with('success', __('Success'));
   }

}
