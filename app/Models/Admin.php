<?php

namespace App\Models;

 use Illuminate\Foundation\Auth\User as Authenticatable;
 use Illuminate\Support\Facades\Storage;
  use Silber\Bouncer\Database\HasRolesAndAbilities;

 class Admin extends Authenticatable
{
    use HasRolesAndAbilities;

    protected $fillable = [
        'name',
        'email',
        'is_active',
        'image',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

     protected $appends = [ 'image_url' ];

     protected $casts = ['is_active'=> 'boolean'];
     /**
      * @return string
      */
     public function getImageUrlAttribute(): string
     {
         return $this->image == '' ?  asset('admin/images/logo.svg') :Storage::url($this->image);
     }
}
