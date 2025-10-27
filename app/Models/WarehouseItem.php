<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WarehouseItem extends Model
{
    use HasFactory;

    protected $table = 'warehouse_item';
    protected $fillable = ['sku', 'name', 'category_id', 'on_hand_qty', 'avg_cost'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function availabilityChecks()
    {
        return $this->hasMany(AvailabilityCheck::class, 'warehouse_item_id');
    }
}
