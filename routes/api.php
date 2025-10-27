<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;             
use App\Http\Controllers\Flow\InboundEmailController;
use App\Http\Controllers\Flow\PurchasingController;
use App\Http\Controllers\Flow\ApprovalController;
use App\Http\Controllers\Flow\WarehouseController;
use App\Http\Controllers\Flow\SourcingController;
use App\Http\Controllers\Flow\PurchaseOrderController;
use App\Http\Controllers\Flow\ProgressController;


Route::get('/reports/requests-by-division', [ReportController::class, 'requestsByDivision']);
Route::get('/reports/top-categories',        [ReportController::class, 'topCategories']);
Route::get('/reports/status-summary',        [ReportController::class, 'statusSummary']);
Route::get('/reports/leadtime',              [ReportController::class, 'leadTimeMonthly']);          // PR->PO, PO->GR
Route::get('/reports/vendor-spend',          [ReportController::class, 'vendorSpendMonthly']);       // top-5
Route::get('/reports/fulfillment',           [ReportController::class, 'fulfillmentMonthly']);       // AVAILABLE/PARTIAL/NOT_AVAILABLE
Route::get('/reports/approval-sla',          [ReportController::class, 'approvalSlaMonthly']);       // default 48 jam

Route::prefix('flow')->group(function () {
    Route::post('/inbound-email',                [InboundEmailController::class, 'store']);
    Route::post('/purchasing/{requestId}/review',[PurchasingController::class, 'review']);
    Route::post('/approvals/{requestId}/decision',[ApprovalController::class, 'decide']);
    Route::post('/warehouse/check',              [WarehouseController::class, 'checkItems']);
    Route::post('/sourcing/quotes',              [SourcingController::class, 'addQuotes']);
    Route::post('/sourcing/choose',              [SourcingController::class, 'chooseVendor']);
    Route::post('/po',                           [PurchaseOrderController::class, 'create']);
    Route::post('/gr',                           [PurchaseOrderController::class, 'receive']);
    Route::get('/progress/{requestId}',          [ProgressController::class, 'show']);
});
