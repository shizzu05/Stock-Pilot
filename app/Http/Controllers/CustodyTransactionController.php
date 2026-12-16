<?php

namespace App\Http\Controllers;

use App\Models\CustodyTransaction;
use App\Models\BorrowRequest;
use App\Models\Item;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustodyTransactionController extends Controller
{
    public function index()
    {
        $transactions = CustodyTransaction::with(['item', 'toUser', 'fromUser', 'recorder'])
            ->latest()->paginate(20);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        $users = \App\Models\User::where('is_active', true)->orderBy('name')->get();
        return view('transactions.create', compact('items', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id'               => 'required|exists:items,id',
            'transaction_type'      => 'required|in:assignment,borrowing,return,transfer',
            'quantity'              => 'required|integer|min:1',
            'to_user_id'            => 'nullable|exists:users,id',
            'from_user_id'          => 'nullable|exists:users,id',
            'transaction_date'      => 'required|date',
            'expected_return_date'  => 'nullable|date',
            'condition_before'      => 'nullable|in:good,fair,damaged,lost',
            'condition_after'       => 'nullable|in:good,fair,damaged,lost',
            'notes'                 => 'nullable|string',
            'borrow_request_id'     => 'nullable|exists:borrow_requests,id',
            'parent_transaction_id' => 'nullable|exists:custody_transactions,id',
        ]);

        $parentTxId = $data['parent_transaction_id'] ?? null;
        unset($data['parent_transaction_id']);

        $data['recorded_by'] = auth()->id();

        DB::transaction(function () use ($data, $parentTxId) {
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);

            if ($data['transaction_type'] === 'borrowing') {
                abort_if($data['quantity'] > $item->quantity_available, 422,
                    "Requested quantity exceeds available stock ({$item->quantity_available}).");
            }

            $transaction = CustodyTransaction::create($data);

            // Update item status based on transaction type
            match ($data['transaction_type']) {
                'return'     => $this->handleReturn($item, $transaction, $parentTxId),
                'borrowing'  => $this->handleBorrow($item, $transaction),
                'assignment', 'transfer' => $this->handleAssignment($item, $transaction),
                default      => null,
            };

            AuditLog::record("transaction.{$data['transaction_type']}", $transaction,
                [], $transaction->toArray());
        });

        return redirect()->route('transactions.index')
                         ->with('success', 'Transaction recorded successfully.');
    }

    public function show(CustodyTransaction $transaction)
    {
        $transaction->load(['item', 'toUser', 'fromUser', 'recorder', 'borrowRequest']);
        return view('transactions.show', compact('transaction'));
    }

    // ── Private helpers ───────────────────────────────────────
    private function handleReturn(Item $item, CustodyTransaction $tx, ?int $parentTxId = null): void
    {
        $tx->update(['actual_return_date' => $tx->transaction_date]);

        // Close matching open borrowing transaction so Custody Ledger & Overdue Digest update accurately
        $openBorrowQuery = CustodyTransaction::where('item_id', $item->id)
            ->where('transaction_type', 'borrowing')
            ->whereNull('actual_return_date');

        if ($parentTxId) {
            $openBorrow = (clone $openBorrowQuery)->whereKey($parentTxId)->first();
        } else {
            if ($tx->borrow_request_id) {
                $openBorrowQuery->where('borrow_request_id', $tx->borrow_request_id);
            }
            if ($tx->from_user_id) {
                $openBorrowQuery->where('to_user_id', $tx->from_user_id);
            }
            $openBorrow = $openBorrowQuery->orderBy('transaction_date')->orderBy('id')->first();
        }

        if ($openBorrow) {
            $openBorrow->update(['actual_return_date' => $tx->transaction_date]);
        }

        // If linked to a BorrowRequest and all its borrowing rows are returned, mark request returned
        $requestId = $tx->borrow_request_id ?? $openBorrow?->borrow_request_id;
        if ($requestId) {
            $stillOpen = CustodyTransaction::where('borrow_request_id', $requestId)
                ->where('transaction_type', 'borrowing')
                ->whereNull('actual_return_date')
                ->exists();

            if (! $stillOpen) {
                BorrowRequest::whereKey($requestId)
                    ->where('status', 'approved')
                    ->update(['status' => 'returned']);
            }
        }

        $newAvail = min($item->quantity_total, $item->quantity_available + $tx->quantity);

        // Auto-status based on condition_after
        $newStatus = match ($tx->condition_after) {
            'damaged' => 'under_maintenance',
            'lost'    => 'lost',
            default   => ($newAvail > 0 ? 'available' : 'borrowed'),
        };

        $updates = ['quantity_available' => $newAvail, 'status' => $newStatus];
        if ($newAvail >= $item->quantity_total) {
            $updates['custodian_id'] = null;
        }
        $item->update($updates);
    }

    private function handleBorrow(Item $item, CustodyTransaction $tx): void
    {
        $newAvail = max(0, $item->quantity_available - $tx->quantity);
        $item->update([
            'quantity_available' => $newAvail,
            'status'             => $newAvail === 0 ? 'borrowed' : 'available',
            'custodian_id'       => $tx->to_user_id,
        ]);
    }

    private function handleAssignment(Item $item, CustodyTransaction $tx): void
    {
        $item->update(['custodian_id' => $tx->to_user_id]);
    }
}
