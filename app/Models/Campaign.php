<?php

namespace App\Models;

 use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = ['campaign_number','name', 'phone', 'request', 'city', 'shop'];


    protected $appends = ['created_at_readable'];

    public function getCreatedAtReadableAttribute()
    {
        return $this->created_at?->format('Y-m-d H:i:s');
    }
}
