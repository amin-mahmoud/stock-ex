<?php

namespace App\Traits;

use App\Classes\Abilities;
use App\Classes\Helpmate;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Silber\Bouncer\BouncerFacade;

trait AuthorizeAble
{
    protected Abilities $ability;

    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return !isset($this->ability) || Helpmate::checkAbility($this->ability);
    }

    /**
     * @param Abilities $ability
     * @param bool $authorized
     * @return RedirectResponse|void
     */
    public function checkAbility(Abilities  $ability, bool $authorized=true)
    {

        if (!$authorized || !Helpmate::checkAbility($ability)){

           return back()->with('error', __('Not Authorization !'));
        }
    }
    /**
     * @return void
      */
    public function getAuthorizationFailure()
    {

        throw (new AuthorizationException()) ;
    }
}
