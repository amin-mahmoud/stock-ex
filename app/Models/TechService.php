<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TechService extends Model
{
    use HasFactory;

    protected $fillable = [ "name" , "phone", "email", "details" ,];


    protected $appends = ['created_at_readable'];

    public function getCreatedAtReadableAttribute()
    {
        return $this->created_at?->format('Y-m-d H:i:s');
    }
}
