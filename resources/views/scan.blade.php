@extends('layouts.app')
@section('title', 'Scan QR Code')

@section('content')
<div class="sp-card" style="max-width:480px;margin:0 auto;text-align:center;">
    <h2 class="font-bold mb-4" style="font-size:1.1rem;">📷 Scan Item QR Code</h2>

    <div id="qr-reader" style="width:100%;border-radius:8px;overflow:hidden;border:2px solid #e5e7eb;"></div>
    <div id="qr-result" class="mt-4 text-sm text-gray"></div>

    <div style="margin:24px 0;color:#9ca3af;">— or enter asset code manually —</div>

    <form id="manual-form" method="GET" action="{{ route('items.index') }}">
        <div class="flex gap-2">
            <input type="text" name="search" placeholder="SP-EQP-0001" style="flex:1;">
            <button type="submit" class="btn btn-primary">Go →</button>
        </div>
    </form>

    <p class="text-sm text-gray mt-4">ℹ️ Point camera at QR label on the physical item. Requires HTTPS or localhost.</p>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const html5QrCode = new Html5Qrcode("qr-reader");
const qrConfig    = { fps: 10, qrbox: { width: 250, height: 250 } };

html5QrCode.start(
    { facingMode: "environment" },
    qrConfig,
    (decodedText) => {
        document.getElementById('qr-result').textContent = '✅ Detected: ' + decodedText;
        html5QrCode.stop();
        // Redirect to the item URL encoded in QR
        window.location.href = decodedText;
    },
    (err) => { /* suppress continuous errors */ }
).catch(err => {
    document.getElementById('qr-result').textContent =
        '⚠️ Camera access unavailable. Please use the manual entry below. (' + err + ')';
});
</script>
@endpush
