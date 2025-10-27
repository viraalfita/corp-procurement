<?php
namespace App\Http\Requests\Flow;

use Illuminate\Foundation\Http\FormRequest;

class SourcingQuotesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'purchaser_id' => 'required|uuid',
            'quotes'       => 'required|array|min:1',
            'quotes.*.request_item_id'  => 'required|uuid',
            'quotes.*.vendor_id'        => 'required|uuid',
            'quotes.*.quote_unit_price' => 'required|numeric|min:0',
            'quotes.*.lead_time_days'   => 'nullable|integer|min:0'
        ];
    }
}

