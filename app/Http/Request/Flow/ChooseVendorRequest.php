<?php
namespace App\Http\Requests\Flow;

use Illuminate\Foundation\Http\FormRequest;

class ChooseVendorRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'purchaser_id' => 'required|uuid',
            'choices'      => 'required|array|min:1',
            'choices.*.sourcing_quote_id' => 'required|uuid'
        ];
    }
}
