<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\CustodyTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function utilization(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        [$year, $mon] = explode('-', $month);

        $items = Item::withCount([
            'custodyTransactions as borrow_count' => fn($q) =>
                $q->where('transaction_type', 'borrowing')
                  ->whereYear('transaction_date', $year)
                  ->whereMonth('transaction_date', $mon),
        ])->orderByDesc('borrow_count')->get();

        return view('reports.utilization', compact('items', 'month'));
    }

    public function lostDamaged()
    {
        $items = Item::whereIn('status', ['lost', 'unavailable', 'under_maintenance'])
                     ->with('custodian')
                     ->get();

        $damageRecords = \App\Models\ConditionInspection::whereIn('condition_result', ['damaged', 'lost'])
                          ->with(['item', 'inspector'])
                          ->latest('inspection_date')
                          ->get();

        return view('reports.lost-damaged', compact('items', 'damageRecords'));
    }

    public function custodyLedger()
    {
        $active = CustodyTransaction::where('transaction_type', 'borrowing')
                      ->whereNull('actual_return_date')
                      ->with(['item', 'toUser'])
                      ->orderBy('expected_return_date')
                      ->get();

        return view('reports.custody-ledger', compact('active'));
    }

    public function exportUtilization(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        [$year, $mon] = explode('-', $month);
        $items = Item::withCount([
            'custodyTransactions as borrow_count' => fn($q) =>
                $q->where('transaction_type', 'borrowing')
                  ->whereYear('transaction_date', $year)
                  ->whereMonth('transaction_date', $mon),
        ])->orderByDesc('borrow_count')->get();

        return $this->csvResponse(
            "utilization-{$month}.csv",
            ['Asset Code', 'Name', 'Category', 'Borrow Count'],
            $items->map(fn($i) => [$i->asset_code, $i->name, $i->category, $i->borrow_count])
        );
    }

    public function exportLostDamaged()
    {
        $records = \App\Models\ConditionInspection::whereIn('condition_result', ['damaged', 'lost'])
                     ->with(['item', 'inspector'])->latest('inspection_date')->get();

        return $this->csvResponse(
            'lost-damaged.csv',
            ['Asset Code', 'Item Name', 'Condition', 'Date', 'Inspector', 'Notes'],
            $records->map(fn($r) => [
                $r->item->asset_code, $r->item->name,
                $r->condition_result, $r->inspection_date,
                $r->inspector->name, $r->notes,
            ])
        );
    }

    public function exportCustodyLedger()
    {
        $active = CustodyTransaction::where('transaction_type', 'borrowing')
                      ->whereNull('actual_return_date')
                      ->with(['item', 'toUser'])->get();

        return $this->csvResponse(
            'custody-ledger.csv',
            ['Asset Code', 'Item Name', 'Borrower', 'Expected Return', 'Days Overdue'],
            $active->map(fn($t) => [
                $t->item->asset_code, $t->item->name,
                $t->toUser?->name ?? '—',
                $t->expected_return_date?->format('Y-m-d') ?? '—',
                $t->expected_return_date ? max(0, now()->startOfDay()->diffInDays($t->expected_return_date->startOfDay(), false) * -1) : 0,
            ])
        );
    }

    private function csvResponse(string $filename, array $headers, $rows)
    {
        $callback = function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row->toArray());
            }
            fclose($out);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
