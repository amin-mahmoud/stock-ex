<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Role extends \Silber\Bouncer\Database\Role
{

    protected $fillable=[
        'name',
        'title',
        'scope',
    ];


    /**
     * @return MorphToMany
     */
    public function admins(): MorphToMany
    {
        return $this->morphedByMany(Admin::class, 'entity','assigned_roles');
    }



}
