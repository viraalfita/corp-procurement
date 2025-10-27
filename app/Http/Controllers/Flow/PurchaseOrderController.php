<?php
namespace App\Http\Controllers\Flow;

use App\Http\Controllers\Controller;
use App\Http\Requests\Flow\CreatePORequest;
use App\Http\Requests\Flow\ReceiveGoodsRequest;
use App\Services\Flow\FlowService;

class PurchaseOrderController extends Controller
{
    public function __construct(private FlowService $svc) {}

    public function create(CreatePORequest $req)
    {
        $po = $this->svc->createPO(
            $req->input('purchaser_id'),
            $req->input('request_id'),
            $req->input('vendor_id'),
            $req->input('items'),
            $req->input('expected_at')
        );
        return response()->json(['message'=>'PO created','po_number'=>$po->po_number,'po_id'=>$po->id], 201);
    }

    public function receive(ReceiveGoodsRequest $req)
    {
        $gr = $this->svc->receiveGoods(
            $req->input('receiver_id'),
            $req->input('po_id'),
            $req->input('items'),
            $req->input('note')
        );
        return response()->json(['message'=>'Goods received','gr_id'=>$gr->id]);
    }
}
