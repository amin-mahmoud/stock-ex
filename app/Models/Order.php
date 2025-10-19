<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property float $commission
 */
class Order extends Model
{

    protected $fillable = ['shipment_fees', 'commission','total_price', 'updated_total_price', 'status', 'session_id',
        'user_address_id', 'created_by', 'updated_by', 'order_delivered_at', 'order_on_way_at', 'order_received_at', 'user_confirmed_at'];

    protected $appends = ['created_at_readable',
        'order_delivered_at_readable',
        'order_on_way_at_readable',
        'order_received_at_readable',
        'user_confirmed_at_readable'];

    protected $casts = [
        'order_delivered_at' => 'datetime',
        'order_on_way_at' => 'datetime',
        'order_received_at' => 'datetime',
        'user_confirmed_at' => 'datetime'];

    const PENDING_FOR_PRICING = 'pending for pricing';
    const WAITING_FOR_CONFIRMATION = 'waiting for user confirmation';
    const CANCELLED = 'cancelled';
    const ORDER_RECEIVED = 'order received';
    const ON_THE_WAY = 'on the way';
    const DELIVERED = 'delivered';
    const USER_CONFIRMED = 'user confirmed';

    const STATUSES = [
        self::PENDING_FOR_PRICING,
        self::WAITING_FOR_CONFIRMATION,
        self::CANCELLED,
        self::ORDER_RECEIVED,
        self::DELIVERED,
        self::USER_CONFIRMED,
    ];

    /**
     * @return HasMany
     */
    function order_items(): HasMany
    {

        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasMany
     */
    function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class)->where('type', Invoice::INVOICE);
    }

    /**
     * @return HasMany
     */
    function priceOffers(): HasMany
    {
        return $this->hasMany(Invoice::class)->where('type', Invoice::PRICE_OFFER);
    }
    /**
     * @return HasOne
     */
    function inquiryRequest(): HasOne
    {
        return $this->hasOne(InquiryRequest::class);
    }

    /**
     * @return BelongsTo
     */
    function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo
     */
    function userAddress(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'user_address_id');
    }

    public function getCreatedAtReadableAttribute()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }

    public function getUserConfirmedAtReadableAttribute()
    {
        return $this->user_confirmed_at?->format('Y-m-d H:i:s');
    }

    public function getOrderReceivedAtReadableAttribute()
    {
        return $this->order_received_at?->format('Y-m-d H:i:s');
    }

    public function getOrderOnWayAtReadableAttribute()
    {
        return $this->order_on_way_at?->format('Y-m-d H:i:s');
    }

    public function getOrderDeliveredAtReadableAttribute()
    {
        return $this->order_delivered_at?->format('Y-m-d H:i:s');
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }
}
