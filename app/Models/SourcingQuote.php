<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SourcingQuote extends Model
{
    use HasFactory;

    protected $table = 'sourcing_quote';
    protected $fillable = [
        'request_item_id', 'vendor_id', 'quote_unit_price', 'lead_time_days', 'chosen'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function requestItem()
    {
        return $this->belongsTo(RequestItem::class, 'request_item_id');
    }
}
