<?php
namespace App\Http\Controllers\Flow;

use App\Http\Controllers\Controller;
use App\Http\Requests\Flow\WarehouseCheckRequest;
use App\Services\Flow\FlowService;

class WarehouseController extends Controller
{
    public function __construct(private FlowService $svc) {}

    public function checkItems(WarehouseCheckRequest $req)
    {
        $rows = $this->svc->warehouseCheck($req->input('checked_by'), $req->input('checks'));
        return response()->json(['message'=>'Availability recorded','count'=>count($rows)]);
    }
}
