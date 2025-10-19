<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    /**
     * @var mixed|string
     */
    public mixed $status;

    protected $fillable = [
        'order_id',
        'user_id',
        'status',
        'type',
        'vat',
        'address_id',
        'total',
        'transaction_id',
        'shipment_id',
        'shipment_fees',
        'commission',
        'is_paid',
        'cancellation_reason',
        'cancellation_reason_text',
        'notes'
        ];

    protected $appends = ['created_at_readable'];

    const ISSUED = 'issued';
    const WAITING_FOR_CONFIRMATION = 'waiting for user confirmation';
    const ACCEPTED = 'accepted';
    const REJECTED = 'rejected';


    #INVOICE TYPE
    const PRICE_OFFER = 'price offer';
    const INVOICE = 'invoice';


    #Cancellation reason
    const NOT_INTERESTED = 'not_interested';
    const UNSUITABLE_OFFER = 'unsuitable_offer';
    const OTHER = 'other';


    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userAddress()
    {
        return $this->belongsTo(UserAddress::class, 'address_id');
    }

    public function getCreatedAtReadableAttribute()
    {

        return $this->created_at?->format('Y-m-d H:i:s');
    }
}
