<?php

namespace App\Console\Commands;

use App\Models\CustodyTransaction;
use App\Models\User;
use App\Models\EmailLog;
use App\Mail\WeeklyOverdueDigest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendWeeklyOverdueDigest extends Command
{
    protected $signature   = 'stockpilot:send-overdue-digest';
    protected $description = 'Send weekly overdue borrow items digest to Director';

    public function handle(): void
    {
        $overdueItems = CustodyTransaction::where('transaction_type', 'borrowing')
            ->whereNull('actual_return_date')
            ->whereDate('expected_return_date', '<', today())
            ->with(['item', 'toUser'])
            ->get();

        if ($overdueItems->isEmpty()) {
            $this->info('No overdue items. Digest not sent.');
            return;
        }

        $director = User::where('role', 'director')->first();
        if (! $director) {
            $this->error('No director account found.');
            return;
        }

        try {
            Mail::to($director->email)->send(new WeeklyOverdueDigest($overdueItems));

            EmailLog::create([
                'type'            => 'weekly_overdue_digest',
                'recipient_email' => $director->email,
                'subject'         => '[StockPilot] Weekly Overdue Digest – '.now()->format('M d, Y'),
                'sent_at'         => now(),
                'status'          => 'sent',
            ]);

            $this->info("Digest sent to {$director->email} ({$overdueItems->count()} overdue items).");
        } catch (\Exception $e) {
            EmailLog::create([
                'type'            => 'weekly_overdue_digest',
                'recipient_email' => $director->email,
                'subject'         => '[StockPilot] Weekly Overdue Digest',
                'status'          => 'failed',
                'error_message'   => $e->getMessage(),
            ]);
            $this->error('Failed to send digest: '.$e->getMessage());
        }
    }
}
