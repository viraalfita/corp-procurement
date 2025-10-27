<?php
namespace App\Http\Requests\Flow;

use Illuminate\Foundation\Http\FormRequest;

class CreatePORequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'purchaser_id' => 'required|uuid',
            'request_id'   => 'required|uuid',
            'vendor_id'    => 'required|uuid',
            'expected_at'  => 'nullable|date',
            'items'        => 'required|array|min:1',
            'items.*.request_item_id' => 'required|uuid',
            'items.*.qty'            => 'required|numeric|min:0.001',
            'items.*.unit_price'     => 'required|numeric|min:0'
        ];
    }
}
