<?php
namespace App\Http\Controllers\Flow;

use App\Http\Controllers\Controller;
use App\Http\Requests\Flow\InboundEmailRequest;
use App\Services\Flow\FlowService;

class InboundEmailController extends Controller
{
    public function __construct(private FlowService $svc) {}

    public function store(InboundEmailRequest $req)
    {
        $pr = $this->svc->createRequestFromEmail($req->validated());
        return response()->json(['message'=>'PR created from email','id'=>$pr->id], 201);
    }
}
