<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AvailabilityCheck extends Model
{
    use HasFactory;

    protected $table = 'availability_check';
    protected $fillable = [
        'request_item_id', 'warehouse_item_id', 'status', 'available_qty', 'checked_by', 'checked_at'
    ];

    public function requestItem()
    {
        return $this->belongsTo(RequestItem::class, 'request_item_id');
    }

    public function warehouseItem()
    {
        return $this->belongsTo(WarehouseItem::class, 'warehouse_item_id');
    }
}
