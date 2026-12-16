<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; background: #f9fafb; margin: 0; padding: 0; }
        .container { max-width: 640px; margin: 40px auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .header { background: #dc2626; color: #fff; padding: 28px 32px; }
        .header h1 { margin: 0; font-size: 1.3rem; }
        .header p  { margin: 6px 0 0; opacity: .85; font-size: .9rem; }
        .body  { padding: 28px 32px; }
        table  { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th     { background: #fef2f2; text-align: left; padding: 10px 12px; font-size: .8rem; color: #6b7280; text-transform: uppercase; }
        td     { padding: 10px 12px; border-top: 1px solid #f3f4f6; font-size: .875rem; }
        .overdue { background: #fef2f2; }
        .btn   { display: inline-block; padding: 12px 24px; background: #dc2626; color: #fff; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: .9rem; margin-top: 24px; }
        .footer{ background: #f3f4f6; padding: 16px 32px; text-align: center; font-size: .78rem; color: #9ca3af; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>⚠️ Weekly Overdue Items Digest</h1>
        <p>{{ $overdueItems->count() }} item(s) are past their expected return date as of {{ now()->format('F d, Y') }}.</p>
    </div>
    <div class="body">
        <p style="color:#6b7280;font-size:.9rem;">Please follow up with the borrowers listed below to arrange returns or document extensions.</p>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Asset Code</th>
                    <th>Borrower</th>
                    <th>Expected Return</th>
                    <th>Days Overdue</th>
                </tr>
            </thead>
            <tbody>
            @foreach($overdueItems as $t)
            @php $days = now()->startOfDay()->diffInDays($t->expected_return_date->startOfDay()); @endphp
            <tr class="overdue">
                <td>{{ $t->item->name }}</td>
                <td style="font-family:monospace;font-size:.8rem;">{{ $t->item->asset_code }}</td>
                <td>{{ $t->toUser->name }}</td>
                <td>{{ $t->expected_return_date->format('M d, Y') }}</td>
                <td style="color:#dc2626;font-weight:700;">{{ $days }} days</td>
            </tr>
            @endforeach
            </tbody>
        </table>

        <a href="{{ route('reports.custody-ledger') }}" class="btn">View Full Custody Ledger →</a>
    </div>
    <div class="footer">
        StockPilot · SME Sarimanok Esport · MSU Main Campus<br>
        This is an automated weekly digest sent every Monday. Do not reply.
    </div>
</div>
</body>
</html>
