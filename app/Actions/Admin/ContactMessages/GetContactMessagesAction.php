<?php

namespace App\Actions\Admin\ContactMessages;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\ContactMessage;
 use Inertia\Inertia;
use Inertia\Response;


class GetContactMessagesAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_CONTACT_INDEX;


    public function handle(): Response
    {
        $contacts = ContactMessage::query()->orderBy('id', 'desc')->paginate(8);
        return Inertia::render('Admin/ContactMessages/Index', compact('contacts'));
    }

}
