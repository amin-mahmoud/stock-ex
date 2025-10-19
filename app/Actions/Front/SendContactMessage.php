<?php

namespace App\Actions\Front;


use App\Classes\GeneralSettings;
use App\Models\Admin;
use App\Models\ContactMessage;
 use App\Models\User;
use App\Notifications\ContactUs;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class SendContactMessage
{
    use AsAction;
    public function rules()
    {
        return [
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ];
    }

    /**
     * @param ActionRequest $request
     * @param GeneralSettings $generalSettings
     * @return Redirector|Application|RedirectResponse
     */
    public function handle(ActionRequest $request, GeneralSettings $generalSettings): Redirector|Application|RedirectResponse
    {

        $message = ContactMessage::query()->create([
            "name" => $request->name,
            "email" => $request->email,
            "subject" => $request->subject,
            "message" => $request->message,
        ]);

        $message->subject = $request->subject;

        $email = Str::length( $generalSettings->email)
            ?  $generalSettings->email : Admin::query()->first()?->email;

        try {

            Notification::route('mail', $email)->notify(new  ContactUs($message));

            if (env('EMAIL'))
            {
                Notification::route('mail', env('EMAIL'))->notify(new  ContactUs($message));
            }
        }
        catch (\Exception $e) {

            Log::error($e->getMessage());
        }

        return  redirect()->back()->with('success', __('Success send'));
    }
}
