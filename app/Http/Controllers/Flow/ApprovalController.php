<?php
namespace App\Http\Controllers\Flow;

use App\Http\Controllers\Controller;
use App\Http\Requests\Flow\ApprovalDecisionRequest;
use App\Services\Flow\FlowService;

class ApprovalController extends Controller
{
    public function __construct(private FlowService $svc) {}

    public function decide(string $requestId, ApprovalDecisionRequest $req)
    {
        $pr = $this->svc->approvalDecision(
            $requestId,
            $req->input('approver_id'),
            $req->input('decision'),
            $req->input('note')
        );
        return response()->json(['message'=>'Decision recorded','status'=>$pr->status]);
    }
}
