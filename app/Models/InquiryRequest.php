<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InquiryRequest extends Model
{
    protected $fillable = ['order_id', 'status'
        ,'inquiry_reason', 'inquiry_reason_text', 'notes'];
    const PENDING='pending';
    const ACCEPTED = 'accepted';
    const COMPLETED = 'completed';
    const REJECTED = 'rejected';

    protected $appends = ['updated_at_readable'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getUpdatedAtReadableAttribute()
    {
        return $this->created_at?->format('Y-m-d H:i:s');
    }
}
