<?php

namespace App\Actions\Admin\Settings;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Classes\GeneralSettings;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;

class UpdateGeneralSettingsAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_SETTING_INDEX;

    /**
     * @return string[]
     */
    public function rules(): array
    {
         return [
            'site_name_ar'=> 'required|string|max:50',
            'site_name_en'=>'required|string|max:50',
            'description_ar'=>'nullable|string|max:9999',
            'description_en'=>'nullable|string|max:9999',
            'address_ar'=>'nullable|string|max:9999',
            'address_en'=>'nullable|string|max:9999',
            'email'=> 'nullable|email',
            'phone'=> 'nullable|numeric',
            'logo'=> 'nullable|image',
            'responsive_logo'=> 'nullable|image',
        ];
    }

    /**
     * @param GeneralSettings $generalSettings
     * @param ActionRequest $request
     * @return RedirectResponse
     */
    public function handle(GeneralSettings $generalSettings, ActionRequest $request): RedirectResponse
    {
        $request->validated();



        $generalSettings->site_name_ar = $request->input('site_name_ar');
        $generalSettings->site_name_en = $request->input('site_name_en');
        $generalSettings->keywords = is_array($request->input('keywords')) ? implode(',',  $request->input('keywords')) :  $request->input('keywords')  ;
        $generalSettings->description_ar = $request->input('description_ar')??'';
        $generalSettings->description_en = $request->input('description_en')??'';
        $generalSettings->phone = $request->input('phone')??'';
        $generalSettings->email = $request->input('email')??'';
        $generalSettings->address_ar = $request->input('address_ar')??'';
        $generalSettings->address_en = $request->input('address_en')??'';

        if ($request->hasFile('logo'))
        {
            $generalSettings->logo = request()->logo->store('public/settings-logos');
        }

        if ($request->hasFile('responsive_logo'))
        {
            $generalSettings->responsive_logo = request()->responsive_logo->store('public/settings-logos');
        }

        $generalSettings->save();

        return redirect()->back()->with('success', __('Updated'));
    }
}
