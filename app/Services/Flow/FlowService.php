<?php
namespace App\Services\Flow;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\{
    PurchaseRequest, RequestItem, Approval, AvailabilityCheck, SourcingQuote,
    PurchaseOrder, PoItem, GoodsReceipt, GoodsReceiptItem, StatusHistory,
    Employee, Vendor
};
use App\Mail\Flow\FlowMail;
use Carbon\Carbon;

class FlowService
{
    private function changeStatus(string $entityType, string $entityId, string $status, string $changedBy, ?string $note = null)
    {
        StatusHistory::create([
            'id'          => Str::uuid()->toString(),
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'status'      => $status,
            'changed_by'  => $changedBy,
            'changed_at'  => now(),
            'note'        => $note,
        ]);
    }

    private function notifyRequester(PurchaseRequest $pr, string $title, string $message, array $meta = [])
    {
        $req = $pr->requester()->first();
        if ($req && $req->email) {
            Mail::to($req->email)->send(new FlowMail($title, $message, $meta));
        }
    }

    public function createRequestFromEmail(array $payload): PurchaseRequest
    {
        return DB::transaction(function () use ($payload) {
            $requester = Employee::where('email', $payload['from_email'])->first();
            if (!$requester) {
                $requester = Employee::where('role','requester')->firstOrFail();
            }

            $divisionId = $requester->division_id;

            $pr = new PurchaseRequest();
            $pr->id           = Str::uuid()->toString();
            $pr->requester_id = $requester->id;
            $pr->division_id  = $divisionId;
            $pr->title        = mb_strimwidth($payload['subject'] ?? 'Permohonan Pengadaan', 0, 140, '…');
            $pr->description  = $payload['body'] ?? null;
            $pr->priority     = 'MEDIUM';
            $pr->needed_by    = null;
            $pr->status       = 'SUBMITTED';
            $pr->created_at   = now();
            $pr->updated_at   = now();
            $pr->save();

            foreach ($payload['items'] as $it) {
                RequestItem::create([
                    'id'             => Str::uuid()->toString(),
                    'request_id'     => $pr->id,
                    'product_name'   => $it['product_name'],
                    'category_id'    => $it['category_id'] ?? null,
                    'specification'  => $it['spec'] ?? null,
                    'qty'            => $it['qty'],
                    'unit'           => $it['unit'],
                    'est_unit_price' => $it['est_unit_price'] ?? 0,
                ]);
            }

            $this->changeStatus('REQUEST', $pr->id, 'SUBMITTED', $requester->id, 'Inbound email created PR');
            $this->notifyRequester($pr, 'Permintaan Diterima', 'Permintaan Anda telah diterima dan masuk antrian review purchasing.', [
                'PR Title' => $pr->title, 'Status' => $pr->status
            ]);

            return $pr;
        });
    }

    public function purchasingReview(string $requestId, string $purchaserId, ?string $note = null): PurchaseRequest
    {
        return DB::transaction(function () use ($requestId, $purchaserId, $note) {
            $pr = PurchaseRequest::lockForUpdate()->findOrFail($requestId);
            $pr->status = 'UNDER_REVIEW';
            $pr->updated_at = now();
            $pr->save();

            $this->changeStatus('REQUEST', $pr->id, 'UNDER_REVIEW', $purchaserId, $note);
            $this->notifyRequester($pr, 'Permintaan Direview Purchasing', 'Permintaan Anda sedang ditinjau oleh tim Purchasing.', []);
            return $pr;
        });
    }

    public function approvalDecision(string $requestId, string $approverId, string $decision, ?string $note = null): PurchaseRequest
    {
        return DB::transaction(function () use ($requestId, $approverId, $decision, $note) {
            $pr = PurchaseRequest::lockForUpdate()->findOrFail($requestId);

            $appr = Approval::updateOrCreate(
                ['request_id' => $pr->id, 'level_no' => 1],
                ['approver_id' => $approverId, 'decision' => $decision, 'decided_at' => now(), 'note' => $note]
            );

            if ($decision === 'APPROVED') {
                $pr->status = 'APPROVED';
                $statusNote = 'Disetujui';
                $emailTitle = 'Permintaan Disetujui';
                $emailMsg   = 'Permintaan Anda telah disetujui. Proses dilanjutkan ke pengecekan ketersediaan.';
            } else {
                $pr->status = 'REJECTED';
                $statusNote = 'Ditolak';
                $emailTitle = 'Permintaan Ditolak';
                $emailMsg   = 'Maaf, permintaan Anda ditolak.';
            }

            $pr->updated_at = now(); $pr->save();

            $this->changeStatus('REQUEST', $pr->id, $pr->status, $approverId, $statusNote . ($note ? " - $note" : ''));
            $this->notifyRequester($pr, $emailTitle, $emailMsg, ['Keputusan' => $decision]);
            return $pr;
        });
    }

    public function warehouseCheck(string $checkedBy, array $checks): array
    {
        return DB::transaction(function () use ($checkedBy, $checks) {
            $out = [];
            foreach ($checks as $c) {
                $ac = AvailabilityCheck::create([
                    'id'                => Str::uuid()->toString(),
                    'request_item_id'   => $c['request_item_id'],
                    'warehouse_item_id' => $c['warehouse_item_id'] ?? null,
                    'status'            => $c['status'],
                    'available_qty'     => $c['available_qty'],
                    'checked_by'        => $checkedBy,
                    'checked_at'        => now(),
                ]);
                $out[] = $ac;

                $ri = RequestItem::findOrFail($c['request_item_id']);
                $pr = PurchaseRequest::lockForUpdate()->findOrFail($ri->request_id);
                if ($c['status'] === 'AVAILABLE' || $c['status'] === 'PARTIAL') {
                    if ($pr->status === 'APPROVED') {
                    }
                } else if ($c['status'] === 'NOT_AVAILABLE') {
                    $pr->status = 'SOURCING';
                    $pr->updated_at = now(); $pr->save();
                    $this->changeStatus('REQUEST', $pr->id, 'SOURCING', $checkedBy, 'Gudang tidak tersedia, lanjut sourcing');
                    $this->notifyRequester($pr, 'Lanjut Sourcing Vendor', 'Barang tidak tersedia di gudang. Tim Purchasing mencari vendor.');
                }
            }
            return $out;
        });
    }

    public function addQuotes(string $purchaserId, array $quotes): array
    {
        return DB::transaction(function () use ($purchaserId, $quotes) {
            $out = [];
            foreach ($quotes as $q) {
                $sq = SourcingQuote::create([
                    'id'               => Str::uuid()->toString(),
                    'request_item_id'  => $q['request_item_id'],
                    'vendor_id'        => $q['vendor_id'],
                    'quote_unit_price' => $q['quote_unit_price'],
                    'lead_time_days'   => $q['lead_time_days'] ?? 0,
                    'chosen'           => false,
                    'created_at'       => now(),
                ]);
                $out[] = $sq;

                $ri = RequestItem::findOrFail($q['request_item_id']);
                $pr = PurchaseRequest::lockForUpdate()->findOrFail($ri->request_id);
                if (!in_array($pr->status, ['SOURCING','PO_ISSUED','PARTIALLY_FULFILLED','FULFILLED'])) {
                    $pr->status = 'SOURCING';
                    $pr->updated_at = now(); $pr->save();
                    $this->changeStatus('REQUEST', $pr->id, 'SOURCING', $purchaserId, 'Tambah penawaran vendor');
                }
            }
            return $out;
        });
    }

    public function chooseVendor(string $purchaserId, array $choices): array
    {
        return DB::transaction(function () use ($purchaserId, $choices) {
            $out = [];
            foreach ($choices as $ch) {
                $sq = SourcingQuote::lockForUpdate()->findOrFail($ch['sourcing_quote_id']);
                SourcingQuote::where('request_item_id', $sq->request_item_id)->update(['chosen' => false]);
                $sq->chosen = true; $sq->save();

                $ri = RequestItem::findOrFail($sq->request_item_id);
                $pr = PurchaseRequest::lockForUpdate()->findOrFail($ri->request_id);
                $this->changeStatus('REQUEST', $pr->id, 'SOURCING', $purchaserId, 'Vendor dipilih untuk item: '.$ri->product_name);
                $out[] = $sq;
            }
            return $out;
        });
    }

    public function createPO(string $purchaserId, string $requestId, string $vendorId, array $items, ?string $expectedAt = null): PurchaseOrder
    {
        return DB::transaction(function () use ($purchaserId, $requestId, $vendorId, $items, $expectedAt) {
            $pr = PurchaseRequest::lockForUpdate()->findOrFail($requestId);

            $poNumber = 'PO-'.date('Y').'-'.strtoupper(Str::random(5));

            $po = new PurchaseOrder();
            $po->id          = Str::uuid()->toString();
            $po->request_id  = $pr->id;
            $po->vendor_id   = $vendorId;
            $po->po_number   = $poNumber;
            $po->status      = 'OPEN';
            $po->ordered_at  = now();
            $po->expected_at = $expectedAt ? Carbon::parse($expectedAt) : null;
            $po->total_amount= 0;
            $po->currency    = 'IDR';
            $po->save();

            $total = 0;
            foreach ($items as $it) {
                PoItem::create([
                    'id'             => Str::uuid()->toString(),
                    'po_id'          => $po->id,
                    'request_item_id'=> $it['request_item_id'],
                    'qty'            => $it['qty'],
                    'unit_price'     => $it['unit_price'],
                ]);
                $total += $it['qty'] * $it['unit_price'];
            }
            $po->total_amount = $total; $po->save();

            $pr->status = 'PO_ISSUED'; $pr->updated_at = now(); $pr->save();
            $this->changeStatus('REQUEST', $pr->id, 'PO_ISSUED', $purchaserId, 'PO dibuat: '.$po->po_number);
            $this->notifyRequester($pr, 'PO Diterbitkan', 'PO telah diterbitkan untuk permintaan Anda.', [
                'PO Number' => $po->po_number, 'Vendor' => $vendorId
            ]);

            return $po;
        });
    }

    public function receiveGoods(string $receiverId, string $poId, array $items, ?string $note = null): GoodsReceipt
    {
        return DB::transaction(function () use ($receiverId, $poId, $items, $note) {
            $po = PurchaseOrder::lockForUpdate()->findOrFail($poId);

            $gr = new GoodsReceipt();
            $gr->id          = Str::uuid()->toString();
            $gr->po_id       = $po->id;
            $gr->received_at = now();
            $gr->received_by = $receiverId;
            $gr->note        = $note;
            $gr->save();

            $allQty = 0; $allReceived = 0;
            foreach ($items as $it) {
                GoodsReceiptItem::create([
                    'id'             => Str::uuid()->toString(),
                    'gr_id'          => $gr->id,
                    'po_item_id'     => $it['po_item_id'],
                    'qty_received'   => $it['qty_received'],
                    'condition_note' => $it['condition_note'] ?? null,
                ]);
            }

            $poItems = PoItem::where('po_id', $po->id)->get();
            foreach ($poItems as $pi) {
                $allQty += (float)$pi->qty;
                $received = GoodsReceiptItem::where('po_item_id', $pi->id)->sum('qty_received');
                $allReceived += (float)$received;
            }

            $pr = PurchaseRequest::lockForUpdate()->findOrFail($po->request_id);
            if ($allReceived <= 0) {
            } else if ($allReceived < $allQty) {
                $po->status = 'PARTIAL'; $po->save();
                $pr->status = 'PARTIALLY_FULFILLED'; $pr->updated_at = now(); $pr->save();
                $this->changeStatus('REQUEST', $pr->id, 'PARTIALLY_FULFILLED', $receiverId, 'Barang diterima sebagian');
                $this->notifyRequester($pr, 'Sebagian Barang Diterima', 'Sebagian barang sudah diterima. Pengiriman berikutnya menyusul.');
            } else {
                $po->status = 'CLOSED'; $po->save();
                $pr->status = 'FULFILLED'; $pr->updated_at = now(); $pr->save();
                $this->changeStatus('REQUEST', $pr->id, 'FULFILLED', $receiverId, 'Barang diterima seluruhnya');
                $this->notifyRequester($pr, 'Selesai', 'Seluruh barang telah diterima. Permintaan Anda selesai.');
            }

            return $gr;
        });
    }

    public function progress(string $requestId): array
    {
        $pr = PurchaseRequest::with('division','requester','items')->findOrFail($requestId);
        $timeline = StatusHistory::where('entity_type','REQUEST')->where('entity_id',$pr->id)
            ->orderBy('changed_at','asc')->get();

        return [
            'request'  => $pr,
            'timeline' => $timeline,
        ];
    }
}
