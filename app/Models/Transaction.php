<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
     protected $fillable = ['transaction_id', 'success','order_id', 'user_id','amount', 'status', 'data'];
     protected $casts = ['data'=> 'array'];

 }
