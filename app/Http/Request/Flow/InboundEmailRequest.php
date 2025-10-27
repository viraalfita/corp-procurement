<?php
namespace App\Http\Requests\Flow;

use Illuminate\Foundation\Http\FormRequest;

class InboundEmailRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'from_email' => 'required|email',
            'subject'    => 'required|string|max:150',
            'body'       => 'nullable|string',
            'items'      => 'required|array|min:1',
            'items.*.product_name'  => 'required|string|max:150',
            'items.*.qty'           => 'required|numeric|min:0.001',
            'items.*.unit'          => 'required|string|max:20',
            'items.*.category_id'   => 'nullable|uuid',
            'items.*.spec'          => 'nullable|string',
            'items.*.est_unit_price'=> 'nullable|numeric|min:0',
        ];
    }
}
