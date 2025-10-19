<?php

namespace App\Actions\Front\Profile;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateDetailsAction
{
    use AsAction;

    public function rules(): array
    {

        # TODO review rules
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'numeric', 'digits:10', Rule::unique(User::class, 'phone')->ignore(request()->user()->id)],
            'location' => ['required', 'string'],
            'vat_number' => ['required', 'numeric', 'digits:15', Rule::unique(User::class, 'vat_number')->ignore(request()->user()->id)],
            'cr_number' => ['required', 'numeric', 'digits:10', Rule::unique(User::class, 'cr_number')->ignore(request()->user()->id)],
        ];
      }

    public function handle(ActionRequest $request)
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email'))
        {
            $request->user()->email_verified_at = null;
        }

        if ($request->hasFile('image'))
        {
            $request->user()->image = $request->file('image')->store('public/users-images');
        }

        $request->user()->save();
        return back()->with('success', __('Updated'));
   }

}
