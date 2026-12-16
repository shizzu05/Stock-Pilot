@extends('layouts.app')
@section('title', 'QR Code — ' . $item->asset_code)

@section('content')
<div class="mb-4"><a href="{{ route('items.show', $item) }}" class="text-sm text-gray">← Back to Item</a></div>

<div class="sp-card" style="max-width:480px;margin:0 auto;text-align:center;">
    <h2 class="font-bold mb-4" style="font-size:1.1rem;">QR Code — {{ $item->name }}</h2>
    <p class="text-sm text-gray mb-4"><code>{{ $item->asset_code }}</code></p>

    @if($item->qrCode && $item->qrCode->qr_image_path)
    <div style="border:2px solid #e5e7eb;border-radius:12px;padding:20px;display:inline-block;background:#fff;">
        <img src="{{ asset('storage/' . $item->qrCode->qr_image_path) }}"
             alt="QR Code for {{ $item->asset_code }}"
             style="width:240px;height:240px;object-fit:contain;"
             id="qr-img">
        <div style="margin-top:12px;font-size:.75rem;color:#6b7280;font-family:monospace;">
            {{ $item->asset_code }} · StockPilot
        </div>
    </div>
    <div class="flex gap-2 mt-4" style="justify-content:center;">
        <a href="{{ route('items.qr.download', $item) }}" class="btn btn-primary">⬇ Download PNG</a>
        <button onclick="printQR()" class="btn btn-secondary">🖨 Print Label</button>
    </div>
    <p class="text-sm text-gray mt-4">Generated: {{ $item->qrCode->generated_at?->format('M d, Y H:i') }}</p>
    @else
    <div class="alert alert-warning">QR code not yet generated for this item.</div>
    @endif
</div>

@push('scripts')
<script>
function printQR() {
    const img   = document.getElementById('qr-img');
    const win   = window.open('', '_blank', 'width=400,height=500');
    win.document.write(`
        <html><head><title>Print QR — {{ $item->asset_code }}</title>
        <style>
            body { text-align:center; font-family:monospace; padding:40px; }
            img  { width:220px; height:220px; border:1px solid #ccc; padding:8px; }
            h3   { margin-top:12px; font-size:14px; }
            p    { color:#666; font-size:12px; }
        </style></head><body>
        <img src="${img.src}" alt="QR">
        <h3>{{ $item->asset_code }}</h3>
        <p>{{ $item->name }}</p>
        <p>{{ $item->category }}</p>
        <script>window.print(); window.close();<\/script>
        </body></html>
    `);
    win.document.close();
}
</script>
@endpush
@endsection
