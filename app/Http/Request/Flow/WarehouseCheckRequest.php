<?php
namespace App\Http\Requests\Flow;

use Illuminate\Foundation\Http\FormRequest;

class WarehouseCheckRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'checked_by' => 'required|uuid',
            'checks'     => 'required|array|min:1',
            'checks.*.request_item_id'   => 'required|uuid',
            'checks.*.warehouse_item_id' => 'nullable|uuid',
            'checks.*.status'            => 'required|in:AVAILABLE,PARTIAL,NOT_AVAILABLE',
            'checks.*.available_qty'     => 'required|numeric|min:0'
        ];
    }
}
