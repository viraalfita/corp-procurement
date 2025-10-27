<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function requestsByDivision(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $q = DB::table('purchase_request as pr')
            ->join('division as d', 'd.id', '=', 'pr.division_id')
            ->selectRaw("date_trunc('month', pr.created_at) as month,
                         d.name as division_name,
                         COUNT(DISTINCT pr.id) as request_count")
            ->groupBy('month', 'division_name')
            ->orderBy('month', 'asc');

        if ($from && $to) {
            $q->whereBetween(DB::raw('pr.created_at::date'), [$from, $to]);
        }

        $rows = $q->get();

        $months = collect($rows)->pluck('month')->unique()->sort()->values()
            ->map(fn($m) => date('Y-m', strtotime($m)));

        $divisions = collect($rows)->pluck('division_name')->unique()->values();

        $datasets = [];
        foreach ($divisions as $div) {
            $data = [];
            foreach ($months as $m) {
                $val = collect($rows)->first(function ($r) use ($div, $m) {
                    return $r->division_name === $div && date('Y-m', strtotime($r->month)) === $m;
                });
                $data[] = $val ? (int)$val->request_count : 0;
            }
            $datasets[] = [
                'label' => $div,
                'data'  => $data,
            ];
        }

        return response()->json([
            'labels'   => $months,
            'datasets' => $datasets,
        ]);
    }

    public function topCategories(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $q = DB::table('request_item as ri')
            ->join('purchase_request as pr', 'pr.id', '=', 'ri.request_id')
            ->leftJoin('category as c', 'c.id', '=', 'ri.category_id')
            ->selectRaw("date_trunc('month', pr.created_at) as month,
                         COALESCE(c.name, 'Uncategorized') as category_name,
                         SUM(ri.qty) as total_qty,
                         COUNT(DISTINCT ri.id) as line_items")
            ->groupBy('month', 'category_name')
            ->orderBy('month', 'asc')
            ->orderBy('total_qty', 'desc');

        if ($from && $to) {
            $q->whereBetween(DB::raw('pr.created_at::date'), [$from, $to]);
        }

        $rows = $q->get();

        $agg = [];
        foreach ($rows as $r) {
            $cat = $r->category_name;
            if (!isset($agg[$cat])) $agg[$cat] = 0;
            $agg[$cat] += (float)$r->total_qty;
        }

        arsort($agg); 

        return response()->json([
            'raw'        => $rows,
            'aggregate'  => $agg,
        ]);
    }

    public function statusSummary(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $q = DB::table('purchase_request as pr')
            ->select('status', DB::raw('COUNT(*) as total'));

        if ($from && $to) {
            $q->whereBetween(DB::raw('pr.created_at::date'), [$from, $to]);
        }

        $rows = $q->groupBy('status')->get();

        return response()->json([
            'labels' => $rows->pluck('status'),
            'data'   => $rows->pluck('total')->map(fn($v)=>(int)$v),
        ]);
    }

    public function leadTimeMonthly(Request $request)
{
    $from = $request->query('from');
    $to   = $request->query('to');

    $wherePr = '';
    $wherePo = '';
    $bindings = [];

    if ($from && $to) {
        $wherePr = "WHERE pr.created_at::date BETWEEN :from::date AND :to::date";
        $wherePo = "WHERE pr.created_at::date BETWEEN :from::date AND :to::date";
        $bindings = ['from' => $from, 'to' => $to];
    }

    $sqlPrPo = <<<SQL
        WITH first_po AS (
            SELECT
                pr.id                              AS pr_id,
                date_trunc('month', pr.created_at) AS month,
                pr.created_at                      AS pr_created_at,
                MIN(po.ordered_at)                 AS first_po_at
            FROM purchase_request pr
            JOIN purchase_order   po ON po.request_id = pr.id
            $wherePr
            GROUP BY pr.id, pr.created_at
        )
        SELECT
            month,
            AVG(EXTRACT(EPOCH FROM (first_po_at - pr_created_at)) / 86400.0) AS avg_days
        FROM first_po
        WHERE first_po_at IS NOT NULL
        GROUP BY month
        ORDER BY month ASC;
    SQL;

    // ---- 2) PO -> GR (hari)
    $sqlPoGr = <<<SQL
        WITH first_dates AS (
            SELECT
                pr.id                              AS pr_id,
                date_trunc('month', pr.created_at) AS month,
                MIN(po.ordered_at)                 AS first_po_at,
                MIN(gr.received_at)                AS first_gr_at
            FROM purchase_request pr
            JOIN purchase_order   po ON po.request_id = pr.id
            JOIN goods_receipt    gr ON gr.po_id      = po.id
            $wherePo
            GROUP BY pr.id, pr.created_at
        )
        SELECT
            month,
            AVG(EXTRACT(EPOCH FROM (first_gr_at - first_po_at)) / 86400.0) AS avg_days
        FROM first_dates
        WHERE first_po_at IS NOT NULL AND first_gr_at IS NOT NULL
        GROUP BY month
        ORDER BY month ASC;
    SQL;

    $rowsPrPo = collect(DB::select($sqlPrPo, $bindings));
    $rowsPoGr = collect(DB::select($sqlPoGr, $bindings));

    $months = $rowsPrPo->pluck('month')
        ->merge($rowsPoGr->pluck('month'))
        ->unique()
        ->sort()
        ->values()
        ->map(fn($m) => date('Y-m', strtotime($m)));

    $seriesPrPo = [];
    $seriesPoGr = [];
    foreach ($months as $m) {
        $v1 = $rowsPrPo->first(fn($r) => date('Y-m', strtotime($r->month)) === $m);
        $v2 = $rowsPoGr->first(fn($r) => date('Y-m', strtotime($r->month)) === $m);
        $seriesPrPo[] = $v1 ? round((float)$v1->avg_days, 2) : 0.0;
        $seriesPoGr[] = $v2 ? round((float)$v2->avg_days, 2) : 0.0;
    }

    return response()->json([
        'labels' => $months,
        'datasets' => [
            ['label' => 'PR → PO (hari)', 'data' => $seriesPrPo],
            ['label' => 'PO → GR (hari)', 'data' => $seriesPoGr],
        ],
    ]);
}



    // ------------- 3) VENDOR SPEND (Top 5) per bulan -------------
    public function vendorSpendMonthly(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        // nilai = sum(po_item.qty * po_item.unit_price)
        $q = DB::table('purchase_order as po')
            ->join('vendor as v', 'v.id', '=', 'po.vendor_id')
            ->join('po_item as pi', 'pi.po_id', '=', 'po.id')
            ->selectRaw("
                date_trunc('month', po.ordered_at) as month,
                v.name as vendor_name,
                SUM(pi.qty * pi.unit_price) as total_amount
            ")
            ->when($from && $to, fn($w) => $w->whereBetween(DB::raw('po.ordered_at::date'), [$from, $to]))
            ->groupBy('month','vendor_name')
            ->orderBy('month','asc');

        $rows = $q->get();

        // Ambil TOP 5 vendor berdasarkan total keseluruhan
        $topVendors = $rows->groupBy('vendor_name')
            ->map(fn($g)=> $g->sum('total_amount'))
            ->sortDesc()
            ->keys()
            ->take(5)
            ->values();

        $months = $rows->pluck('month')->unique()->sort()->values()
            ->map(fn($m)=> date('Y-m', strtotime($m)));

        $datasets = [];
        foreach ($topVendors as $i => $vn) {
            $data = [];
            foreach ($months as $m) {
                $val = $rows->first(fn($r)=> $r->vendor_name===$vn && date('Y-m', strtotime($r->month))===$m);
                $data[] = $val ? (float)$val->total_amount : 0.0;
            }
            $datasets[] = ['label'=>$vn, 'data'=>$data];
        }

        return response()->json([
            'labels' => $months,
            'datasets' => $datasets,
        ]);
    }

    public function fulfillmentMonthly(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $rows = DB::table('availability_check as ac')
            ->join('request_item as ri', 'ri.id', '=', 'ac.request_item_id')
            ->join('purchase_request as pr', 'pr.id', '=', 'ri.request_id')
            ->selectRaw("date_trunc('month', pr.created_at) as month, ac.status, COUNT(*) as total")
            ->when($from && $to, fn($w) => $w->whereBetween(DB::raw('pr.created_at::date'), [$from, $to]))
            ->groupBy('month','ac.status')
            ->orderBy('month','asc')
            ->get();

        $months = $rows->pluck('month')->unique()->sort()->values()
            ->map(fn($m)=> date('Y-m', strtotime($m)));

        $statuses = ['AVAILABLE','PARTIAL','NOT_AVAILABLE'];
        $datasets = [];
        foreach ($statuses as $st) {
            $data = [];
            foreach ($months as $m) {
                $val = $rows->first(fn($r)=> $r->status===$st && date('Y-m', strtotime($r->month))===$m);
                $data[] = $val ? (int)$val->total : 0;
            }
            $datasets[] = ['label'=>$st, 'data'=>$data];
        }

        return response()->json([
            'labels' => $months,
            'datasets' => $datasets,
        ]);
    }
    public function approvalSlaMonthly(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');
        $slaHours = (int)($request->query('sla_hours', 48));

        $rows = DB::table('purchase_request as pr')
            ->join('approval as ap', 'ap.request_id', '=', 'pr.id')
            ->when($from && $to, fn($w) => $w->whereBetween(DB::raw('pr.created_at::date'), [$from, $to]))
            ->selectRaw("
                date_trunc('month', pr.created_at) as month,
                MIN(ap.decided_at) as first_approved_at,
                pr.created_at as pr_created_at
            ")
            ->groupBy('month','pr.id','pr.created_at')
            ->get();

        $grouped = $rows->groupBy('month')->map(function($g) use ($slaHours) {
            $total = $g->count();
            if ($total === 0) return 0;
            $ok = 0;
            foreach ($g as $r) {
                if (!$r->first_approved_at) continue;
                $diffHours = (strtotime($r->first_approved_at) - strtotime($r->pr_created_at)) / 3600.0;
                if ($diffHours <= $slaHours) $ok++;
            }
            return round(($ok / $total) * 100, 1);
        });

        $months = collect($grouped->keys())->sort()->values()
            ->map(fn($m)=> date('Y-m', strtotime($m)));

        $data = [];
        foreach ($months as $m) {
            $key = date('Y-m-01', strtotime($m.'-01'));
            $data[] = isset($grouped[$key]) ? (float)$grouped[$key] : 0.0;
        }

        return response()->json([
            'labels' => $months,
            'datasets' => [
                ['label' => 'Kepatuhan SLA Approval (%)', 'data' => $data]
            ]
        ]);
    }

}
