<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; background: #f9fafb; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .header { background: #1a56db; color: #fff; padding: 28px 32px; }
        .header h1 { margin: 0; font-size: 1.3rem; }
        .header p  { margin: 6px 0 0; opacity: .85; font-size: .9rem; }
        .body  { padding: 28px 32px; }
        .info-row  { display: flex; padding: 10px 0; border-bottom: 1px solid #f3f4f6; }
        .info-label{ width: 140px; font-weight: 600; color: #6b7280; font-size: .85rem; flex-shrink: 0; }
        .info-value{ font-size: .9rem; }
        table  { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th     { background: #f9fafb; text-align: left; padding: 10px 12px; font-size: .8rem; color: #6b7280; text-transform: uppercase; letter-spacing: .04em; }
        td     { padding: 10px 12px; border-top: 1px solid #f3f4f6; font-size: .875rem; }
        .btn   { display: inline-block; padding: 12px 24px; background: #1a56db; color: #fff; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: .9rem; margin-top: 24px; }
        .footer{ background: #f3f4f6; padding: 16px 32px; text-align: center; font-size: .78rem; color: #9ca3af; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🏷 StockPilot — New Borrow Request</h1>
        <p>A member has submitted a borrow request for your review.</p>
    </div>
    <div class="body">
        <div class="info-row"><span class="info-label">Requestor</span>   <span class="info-value">{{ $borrowRequest->requester->name }}</span></div>
        <div class="info-row"><span class="info-label">Event</span>        <span class="info-value">{{ $borrowRequest->event_name }}</span></div>
        <div class="info-row"><span class="info-label">Event Date</span>   <span class="info-value">{{ $borrowRequest->event_date->format('F d, Y') }}</span></div>
        <div class="info-row"><span class="info-label">Return By</span>    <span class="info-value">{{ $borrowRequest->expected_return_date->format('F d, Y') }}</span></div>
        <div class="info-row"><span class="info-label">Submitted</span>    <span class="info-value">{{ $borrowRequest->created_at->format('F d, Y H:i') }}</span></div>

        <h3 style="margin-top:24px;margin-bottom:8px;font-size:.95rem;">Items Requested</h3>
        <table>
            <thead><tr><th>Item</th><th>Asset Code</th><th>Qty</th></tr></thead>
            <tbody>
            @foreach($borrowRequest->items as $line)
            <tr>
                <td>{{ $line->item->name }}</td>
                <td style="font-family:monospace;font-size:.8rem;">{{ $line->item->asset_code }}</td>
                <td>{{ $line->quantity_requested }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>

        <a href="{{ route('borrow-requests.show', $borrowRequest) }}" class="btn">
            Review &amp; Approve / Decline →
        </a>
    </div>
    <div class="footer">
        StockPilot · SME Sarimanok Esport · MSU Main Campus<br>
        This is an automated notification. Do not reply to this email.
    </div>
</div>
</body>
</html>
