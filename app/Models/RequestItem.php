<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RequestItem extends Model
{
    use HasFactory;

    protected $table = 'request_item';
    protected $fillable = [
        'request_id', 'product_name', 'category_id', 'qty', 'unit', 'est_unit_price'
    ];

    public function request()
    {
        return $this->belongsTo(PurchaseRequest::class, 'request_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function availabilityChecks()
    {
        return $this->hasMany(AvailabilityCheck::class, 'request_item_id');
    }

    public function sourcingQuotes()
    {
        return $this->hasMany(SourcingQuote::class, 'request_item_id');
    }

    public function poItems()
    {
        return $this->hasMany(PoItem::class, 'request_item_id');
    }
}
