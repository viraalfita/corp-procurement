<?php
namespace App\Http\Controllers\Flow;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Flow\FlowService;

class PurchasingController extends Controller
{
    public function __construct(private FlowService $svc) {}

    public function review(string $requestId, Request $req)
    {
        $req->validate([
            'purchaser_id' => 'required|uuid',
            'note' => 'nullable|string'
        ]);
        $pr = $this->svc->purchasingReview($requestId, $req->input('purchaser_id'), $req->input('note'));
        return response()->json(['message'=>'PR set UNDER_REVIEW','id'=>$pr->id]);
    }
}
