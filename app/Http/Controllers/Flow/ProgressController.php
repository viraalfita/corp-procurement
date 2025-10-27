<?php
namespace App\Http\Controllers\Flow;

use App\Http\Controllers\Controller;
use App\Services\Flow\FlowService;

class ProgressController extends Controller
{
    public function __construct(private FlowService $svc) {}

    public function show(string $requestId)
    {
        return response()->json($this->svc->progress($requestId));
    }
}
