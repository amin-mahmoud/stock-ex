<?php

namespace App\Models;

 use Illuminate\Foundation\Auth\User as Authenticatable;

class Vendor extends Authenticatable
{

    protected $fillable = [
        'name', 'email_verified_at', 'password'
        ,'is_active', 'address', 'city', 'mobile',
        'prov', 'phone', 'countryCode'];


    protected $casts = ['is_active' => 'boolean'];

}
