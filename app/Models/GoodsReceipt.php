<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GoodsReceipt extends Model
{
    use HasFactory;

    protected $table = 'goods_receipt';
    protected $fillable = ['po_id', 'received_at', 'received_by', 'note'];

    public function po()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id');
    }

    public function items()
    {
        return $this->hasMany(GoodsReceiptItem::class, 'gr_id');
    }
}
