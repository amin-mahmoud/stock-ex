<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected  $fillable = ['name', "phone", "email", "message", "read_at","replied_at"];

    protected $appends = ['created_at_readable'];

    public function getCreatedAtReadableAttribute()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }
}
