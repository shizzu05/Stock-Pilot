<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowRequestController;
use App\Http\Controllers\CustodyTransactionController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ConditionInspectionController;
use Illuminate\Support\Facades\Route;

// ── Public (auth handled by Breeze) ──────────────────────────
require __DIR__.'/auth.php';

// ── Authenticated routes ──────────────────────────────────────
Route::middleware(['auth', 'role', 'verified'])->group(function () {

    // Dashboard — role-specific redirect
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Item Registry ─────────────────────────────────────────
    Route::prefix('items')->name('items.')->group(function () {
        Route::get('/',            [ItemController::class, 'index'])->name('index');
        Route::get('/create',      [ItemController::class, 'create'])
             ->middleware('role:director,officer')->name('create');
        Route::post('/',           [ItemController::class, 'store'])
             ->middleware('role:director,officer')->name('store');
        Route::get('/{item}',      [ItemController::class, 'show'])->name('show');
        Route::get('/{item}/edit', [ItemController::class, 'edit'])
             ->middleware('role:director,officer')->name('edit');
        Route::put('/{item}',      [ItemController::class, 'update'])
             ->middleware('role:director,officer')->name('update');
        Route::get('/{item}/qr',   [ItemController::class, 'qr'])->name('qr');
        Route::get('/{item}/qr/download', [ItemController::class, 'downloadQr'])->name('qr.download');
    });

    // QR scanner page
    Route::get('/scan', fn() => view('scan'))->name('scan');

    // ── Borrow Requests ───────────────────────────────────────
    Route::prefix('borrow-requests')->name('borrow-requests.')->group(function () {
        Route::get('/',              [BorrowRequestController::class, 'index'])->name('index');
        Route::get('/create',        [BorrowRequestController::class, 'create'])
             ->middleware('role:member')->name('create');
        Route::post('/',             [BorrowRequestController::class, 'store'])
             ->middleware('role:member')->name('store');
        Route::get('/{borrowRequest}',     [BorrowRequestController::class, 'show'])->name('show');
        Route::patch('/{borrowRequest}/approve', [BorrowRequestController::class, 'approve'])
             ->middleware('role:director')->name('approve');
        Route::patch('/{borrowRequest}/decline', [BorrowRequestController::class, 'decline'])
             ->middleware('role:director')->name('decline');
        Route::patch('/{borrowRequest}/return',  [BorrowRequestController::class, 'returnItems'])
             ->middleware('role:director,officer,member')->name('return');
    });

    // ── Custody Transactions ──────────────────────────────────
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/',          [CustodyTransactionController::class, 'index'])->name('index');
        Route::get('/create',    [CustodyTransactionController::class, 'create'])
             ->middleware('role:director,officer')->name('create');
        Route::post('/',         [CustodyTransactionController::class, 'store'])
             ->middleware('role:director,officer')->name('store');
        Route::get('/{transaction}', [CustodyTransactionController::class, 'show'])->name('show');
    });

    // ── Reports (Director + Adviser) ──────────────────────────
    Route::prefix('reports')->name('reports.')->middleware('role:director,adviser')->group(function () {
        Route::get('/utilization',    [ReportController::class, 'utilization'])->name('utilization');
        Route::get('/lost-damaged',   [ReportController::class, 'lostDamaged'])->name('lost-damaged');
        Route::get('/custody-ledger', [ReportController::class, 'custodyLedger'])->name('custody-ledger');
        Route::get('/utilization/export',    [ReportController::class, 'exportUtilization'])->name('utilization.export');
        Route::get('/lost-damaged/export',   [ReportController::class, 'exportLostDamaged'])->name('lost-damaged.export');
        Route::get('/custody-ledger/export', [ReportController::class, 'exportCustodyLedger'])->name('custody-ledger.export');
    });

    // ── Audit Log (Director + Adviser) ────────────────────────
    Route::get('/audit-log', [AuditLogController::class, 'index'])
         ->middleware('role:director,adviser')
         ->name('audit-log.index');

    // ── User Management (Director only) ───────────────────────
    Route::prefix('users')->name('users.')->middleware('role:director')->group(function () {
        Route::get('/',            [UserManagementController::class, 'index'])->name('index');
        Route::get('/create',      [UserManagementController::class, 'create'])->name('create');
        Route::post('/',           [UserManagementController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
        Route::put('/{user}',      [UserManagementController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle-active', [UserManagementController::class, 'toggleActive'])->name('toggle-active');
    });

    // ── Condition Inspections (Director + Officer) ────────────
    Route::get('/items/{item}/inspect',  [ConditionInspectionController::class, 'create'])
         ->middleware('role:director,officer')->name('inspections.create');
    Route::post('/items/{item}/inspect', [ConditionInspectionController::class, 'store'])
         ->middleware('role:director,officer')->name('inspections.store');

});

// Root redirect
Route::get('/', fn() => redirect()->route('dashboard'));
