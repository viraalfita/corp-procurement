<?php
namespace App\Http\Controllers\Flow;

use App\Http\Controllers\Controller;
use App\Http\Requests\Flow\SourcingQuotesRequest;
use App\Http\Requests\Flow\ChooseVendorRequest;
use App\Services\Flow\FlowService;

class SourcingController extends Controller
{
    public function __construct(private FlowService $svc) {}

    public function addQuotes(SourcingQuotesRequest $req)
    {
        $rows = $this->svc->addQuotes($req->input('purchaser_id'), $req->input('quotes'));
        return response()->json(['message'=>'Quotes added','count'=>count($rows)]);
    }

    public function chooseVendor(ChooseVendorRequest $req)
    {
        $rows = $this->svc->chooseVendor($req->input('purchaser_id'), $req->input('choices'));
        return response()->json(['message'=>'Vendor chosen','count'=>count($rows)]);
    }
}
