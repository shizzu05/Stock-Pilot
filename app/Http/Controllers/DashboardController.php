<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\BorrowRequest;
use App\Models\CustodyTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total'            => Item::count(),
            'available'        => Item::where('status', 'available')->count(),
            'borrowed'         => Item::where('status', 'borrowed')->count(),
            'under_maintenance'=> Item::where('status', 'under_maintenance')->count(),
            'overdue'          => CustodyTransaction::where('transaction_type', 'borrowing')
                                      ->whereNull('actual_return_date')
                                      ->whereDate('expected_return_date', '<', today())
                                      ->count(),
        ];

        $pendingRequests = BorrowRequest::where('status', 'pending')
            ->with('requester')
            ->latest()
            ->take(5)
            ->get();

        $recentTransactions = CustodyTransaction::with(['item', 'recorder'])
            ->latest()
            ->take(5)
            ->get();

        $overdueItems = CustodyTransaction::where('transaction_type', 'borrowing')
            ->whereNull('actual_return_date')
            ->whereDate('expected_return_date', '<', today())
            ->with(['item', 'toUser'])
            ->get();

        // Members only see their own data
        if ($user->isMember()) {
            $myBorrows   = $user->borrowRequests()->with('items.item')->latest()->take(5)->get();
            $myActive    = CustodyTransaction::where('to_user_id', $user->id)
                               ->where('transaction_type', 'borrowing')
                               ->whereNull('actual_return_date')
                               ->with('item')
                               ->get();
            return view('dashboard.member', compact('myBorrows', 'myActive', 'stats'));
        }

        return view('dashboard.main', compact('stats', 'pendingRequests', 'recentTransactions', 'overdueItems'));
    }
}
