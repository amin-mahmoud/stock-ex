<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{

    protected $fillable = [
        'status',
        'txlogisticId',
        'billCode',
        'sortingCode',
        'sumFreight',
        'createOrderTime',
        'lastCenterName',
        'order_id',
        'vendor_id',
    ];

    protected $appends = ['created_at_readable'];

    const ACTIVE_STATUS = 'active';
    const CANCELED = 'canceled';

    public function order()
    {
        return $this->belongsTo(Order::class);
    }


    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function getCreatedAtReadableAttribute()
    {
        return $this->created_at?->format('Y-m-d H:i:s');
    }
}
