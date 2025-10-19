<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAddress extends Model
{
    use HasFactory;

    protected $fillable = ['address1', 'state', 'phone','zipcode', 'city', 'country_code', 'type', 'user_id', ];

    function user(): BelongsTo
    {

        return $this->belongsTo(User::class);
    }
}
