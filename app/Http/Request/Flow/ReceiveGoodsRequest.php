<?php
namespace App\Http\Requests\Flow;

use Illuminate\Foundation\Http\FormRequest;

class ReceiveGoodsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'receiver_id' => 'required|uuid',
            'po_id'       => 'required|uuid',
            'note'        => 'nullable|string',
            'items'       => 'required|array|min:1',
            'items.*.po_item_id'   => 'required|uuid',
            'items.*.qty_received' => 'required|numeric|min:0',
            'items.*.condition_note'=> 'nullable|string'
        ];
    }
}
