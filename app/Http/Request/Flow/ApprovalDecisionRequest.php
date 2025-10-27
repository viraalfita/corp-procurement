<?php
namespace App\Http\Requests\Flow;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalDecisionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'approver_id' => 'required|uuid',
            'decision'    => 'required|in:APPROVED,REJECTED',
            'note'        => 'nullable|string'
        ];
    }
}
