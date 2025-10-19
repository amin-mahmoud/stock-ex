<?php

namespace App\Actions\Admin\User;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Models\User;
use App\Notifications\ActivateAccountEmailNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Lorisleiva\Actions\ActionRequest;

class UpdateUserAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_CLIENT_INDEX;


    public function rules()
    {

        return [
            'is_active' => ['nullable', 'boolean'],
            'id' => ['nullable'],
        ];
    }
    public function handle(ActionRequest $request): RedirectResponse
    {

        $user =  User::findOrFail($request->user_id);
        $user->is_active = $request->is_active   ;
        $user->update();


        if ($request->is_active)
        {
            $this->activateUserNotify($user);
        }

        return redirect()->route('admin.users.index')->with('success', __('Updated successfully'));
    }

    public function activateUserNotify($user): void
    {
        $generalSettings = new GeneralSettings();
        try {

            Notification::send($user, new  ActivateAccountEmailNotification($generalSettings, session('session-locale')??app()->getLocale(), $user));

            if ($user->phone){

                event(new SendSms($user->phone,  __('Hello, we are happy to inform you that your account has been activated.'). ' ' .__('in Stocktech')));
            }

        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }

}
