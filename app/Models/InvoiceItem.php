<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    public mixed $invoice_id;

    protected   $fillable = ['invoice_id', 'product_id', 'quantity', 'is_available', 'price'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function product()
    {

        return $this->belongsTo(Product::class);
    }
}
