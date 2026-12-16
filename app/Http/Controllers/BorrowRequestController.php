<?php

namespace App\Http\Controllers;

use App\Models\BorrowRequest;
use App\Models\BorrowRequestItem;
use App\Models\Item;
use App\Models\CustodyTransaction;
use App\Models\AuditLog;
use App\Models\EmailLog;
use App\Mail\BorrowRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BorrowRequestController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $query = BorrowRequest::with(['requester', 'items.item'])->latest();

        if ($user->isMember()) {
            $query->where('requester_id', $user->id);
        }

        $requests = $query->paginate(15);
        return view('borrow-requests.index', compact('requests'));
    }

    public function create()
    {
        $items = Item::where('status', 'available')
                     ->where('quantity_available', '>', 0)
                     ->orderBy('category')
                     ->orderBy('name')
                     ->get();

        return view('borrow-requests.create', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_name'           => 'required|string|max:255',
            'event_date'           => 'required|date|after_or_equal:today',
            'expected_return_date' => 'required|date|after_or_equal:event_date',
            'items'                => 'required|array|min:1',
            'items.*.item_id'      => 'required|exists:items,id',
            'items.*.quantity'     => 'required|integer|min:1',
            'notes'                => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {
            $borrowRequest = BorrowRequest::create([
                'requester_id'         => auth()->id(),
                'event_name'           => $data['event_name'],
                'event_date'           => $data['event_date'],
                'expected_return_date' => $data['expected_return_date'],
                'status'               => 'pending',
            ]);

            foreach ($data['items'] as $row) {
                $item = Item::findOrFail($row['item_id']);
                abort_if($row['quantity'] > $item->quantity_available, 422,
                    "Requested quantity for {$item->name} exceeds availability.");

                BorrowRequestItem::create([
                    'borrow_request_id' => $borrowRequest->id,
                    'item_id'           => $row['item_id'],
                    'quantity_requested'=> $row['quantity'],
                ]);
            }

            // Send email notification to director
            $director = \App\Models\User::where('role', 'director')->first();
            if ($director) {
                try {
                    Mail::to($director->email)->send(new BorrowRequestNotification($borrowRequest));
                    $borrowRequest->update(['email_sent_at' => now()]);

                    EmailLog::create([
                        'type'            => 'borrow_request_notify',
                        'recipient_email' => $director->email,
                        'subject'         => "[StockPilot] New Borrow Request – {$borrowRequest->event_name}",
                        'related_id'      => $borrowRequest->id,
                        'sent_at'         => now(),
                        'status'          => 'sent',
                    ]);
                } catch (\Exception $e) {
                    EmailLog::create([
                        'type'            => 'borrow_request_notify',
                        'recipient_email' => $director->email,
                        'subject'         => "[StockPilot] New Borrow Request – {$borrowRequest->event_name}",
                        'related_id'      => $borrowRequest->id,
                        'status'          => 'failed',
                        'error_message'   => $e->getMessage(),
                    ]);
                }
            }

            AuditLog::record('borrow_request.created', $borrowRequest, [], $borrowRequest->toArray());
        });

        return redirect()->route('borrow-requests.index')
                         ->with('success', 'Borrow request submitted! The Director has been notified.');
    }

    public function show(BorrowRequest $borrowRequest)
    {
        abort_if(auth()->user()->isMember() && $borrowRequest->requester_id !== auth()->id(), 403);
        $borrowRequest->load(['requester', 'reviewer', 'items.item']);
        return view('borrow-requests.show', ['borrowRequest' => $borrowRequest]);
    }

    public function approve(Request $request, BorrowRequest $borrowRequest)
    {
        abort_unless(auth()->user()->isDirector(), 403);
        abort_unless($borrowRequest->status === 'pending', 422, 'Request is not pending.');

        $data = $request->validate(['review_notes' => 'nullable|string']);

        DB::transaction(function () use ($borrowRequest, $data) {
            $borrowRequest->update([
                'status'       => 'approved',
                'reviewed_by'  => auth()->id(),
                'review_notes' => $data['review_notes'] ?? null,
                'reviewed_at'  => now(),
            ]);

            foreach ($borrowRequest->items as $line) {
                $item = Item::lockForUpdate()->findOrFail($line->item_id);
                abort_if($line->quantity_requested > $item->quantity_available, 422,
                    "Insufficient available stock for {$item->name}.");

                // Decrement available quantity
                $newAvail = max(0, $item->quantity_available - $line->quantity_requested);
                $newStatus = $newAvail === 0 ? 'borrowed' : $item->status;
                $item->update(['quantity_available' => $newAvail, 'status' => $newStatus]);

                $line->update(['quantity_approved' => $line->quantity_requested]);

                // Create custody transaction
                CustodyTransaction::create([
                    'item_id'              => $item->id,
                    'transaction_type'     => 'borrowing',
                    'quantity'             => $line->quantity_requested,
                    'to_user_id'           => $borrowRequest->requester_id,
                    'recorded_by'          => auth()->id(),
                    'transaction_date'     => today(),
                    'expected_return_date' => $borrowRequest->expected_return_date,
                    'condition_before'     => 'good',
                    'borrow_request_id'    => $borrowRequest->id,
                ]);
            }

            AuditLog::record('borrow_request.approved', $borrowRequest,
                ['status' => 'pending'], ['status' => 'approved']);
        });

        return back()->with('success', 'Request approved and inventory updated.');
    }

    public function decline(Request $request, BorrowRequest $borrowRequest)
    {
        abort_unless(auth()->user()->isDirector(), 403);
        abort_unless($borrowRequest->status === 'pending', 422, 'Request is not pending.');

        $data = $request->validate(['review_notes' => 'nullable|string']);

        $borrowRequest->update([
            'status'       => 'declined',
            'reviewed_by'  => auth()->id(),
            'review_notes' => $data['review_notes'] ?? null,
            'reviewed_at'  => now(),
        ]);

        AuditLog::record('borrow_request.declined', $borrowRequest,
            ['status' => 'pending'], ['status' => 'declined']);

        return back()->with('success', 'Request declined.');
    }

    public function returnItems(Request $request, BorrowRequest $borrowRequest)
    {
        $user = auth()->user();
        $isBorrower = $borrowRequest->requester_id === $user->id;
        abort_unless($isBorrower || $user->canManageItems(), 403, 'You do not have permission to return these items.');
        abort_unless($borrowRequest->status === 'approved', 422, 'Only approved borrow requests can be returned.');

        $data = $request->validate([
            'condition_after' => 'required|in:good,fair,damaged,lost',
            'notes'           => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($borrowRequest, $data, $user) {
            $openBorrows = CustodyTransaction::where('borrow_request_id', $borrowRequest->id)
                ->where('transaction_type', 'borrowing')
                ->whereNull('actual_return_date')
                ->get();

            if ($openBorrows->isNotEmpty()) {
                foreach ($openBorrows as $openTx) {
                    $item = Item::lockForUpdate()->findOrFail($openTx->item_id);
                    $openTx->update(['actual_return_date' => today()]);

                    CustodyTransaction::create([
                        'item_id'            => $item->id,
                        'transaction_type'   => 'return',
                        'quantity'           => $openTx->quantity,
                        'from_user_id'       => $borrowRequest->requester_id,
                        'recorded_by'        => $user->id,
                        'transaction_date'   => today(),
                        'actual_return_date' => today(),
                        'condition_before'   => $openTx->condition_before,
                        'condition_after'    => $data['condition_after'],
                        'notes'              => $data['notes'] ?? 'Returned via Borrow Request',
                        'borrow_request_id'  => $borrowRequest->id,
                    ]);

                    $this->restoreItemOnReturn($item, $openTx->quantity, $data['condition_after']);
                }
            } else {
                foreach ($borrowRequest->items as $line) {
                    $item = Item::lockForUpdate()->findOrFail($line->item_id);
                    $qty = $line->quantity_approved ?? $line->quantity_requested;

                    CustodyTransaction::create([
                        'item_id'            => $item->id,
                        'transaction_type'   => 'return',
                        'quantity'           => $qty,
                        'from_user_id'       => $borrowRequest->requester_id,
                        'recorded_by'        => $user->id,
                        'transaction_date'   => today(),
                        'actual_return_date' => today(),
                        'condition_after'    => $data['condition_after'],
                        'notes'              => $data['notes'] ?? 'Returned via Borrow Request',
                        'borrow_request_id'  => $borrowRequest->id,
                    ]);

                    $this->restoreItemOnReturn($item, $qty, $data['condition_after']);
                }
            }

            $borrowRequest->update(['status' => 'returned']);

            AuditLog::record('borrow_request.returned', $borrowRequest,
                ['status' => 'approved'],
                ['status' => 'returned', 'condition_after' => $data['condition_after']]
            );
        });

        $suffix = in_array($data['condition_after'], ['damaged', 'lost'])
            ? ' Item status updated automatically for inspection/review.'
            : '';

        return back()->with('success', 'Borrowed items marked as returned!' . $suffix);
    }

    private function restoreItemOnReturn(Item $item, int $qty, string $conditionAfter): void
    {
        $newAvail = min($item->quantity_total, $item->quantity_available + $qty);

        $newStatus = match ($conditionAfter) {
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
}
