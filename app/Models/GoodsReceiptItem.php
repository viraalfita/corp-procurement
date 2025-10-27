<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GoodsReceiptItem extends Model
{
    use HasFactory;

    protected $table = 'goods_receipt_item';
    protected $fillable = ['gr_id', 'po_item_id', 'qty_received', 'condition_note'];

    public function goodsReceipt()
    {
        return $this->belongsTo(GoodsReceipt::class, 'gr_id');
    }

    public function poItem()
    {
        return $this->belongsTo(PoItem::class, 'po_item_id');
    }
}
