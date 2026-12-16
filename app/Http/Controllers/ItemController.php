<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\QrCode;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrGenerator;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['custodian', 'qrCode']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('asset_code', 'like', '%'.$request->search.'%');
            });
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $items = $query->latest()->paginate(15)->withQueryString();

        return view('items.index', [
            'items'      => $items,
            'categories' => Item::CATEGORIES,
            'statuses'   => Item::STATUSES,
        ]);
    }

    public function create()
    {
        return view('items.create', ['categories' => Item::CATEGORIES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:200',
            'category'          => 'required|in:'.implode(',', Item::CATEGORIES),
            'description'       => 'nullable|string',
            'quantity_total'    => 'required|integer|min:1',
            'recorded_location' => 'nullable|string|max:255',
        ]);

        $data['quantity_available'] = $data['quantity_total'];
        $data['asset_code']   = Item::generateAssetCode($data['category']);
        $data['registered_by']= auth()->id();
        $data['status']       = 'available';

        $item = Item::create($data);

        // Auto-generate QR code
        $this->generateQrCode($item);

        AuditLog::record('item.created', $item, [], $item->toArray());

        return redirect()->route('items.show', $item)
                         ->with('success', "Item {$item->asset_code} registered successfully.");
    }

    public function show(Item $item)
    {
        $item->load(['custodian', 'qrCode', 'custodyTransactions.recorder',
                     'conditionInspections.inspector', 'registeredBy']);
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        return view('items.edit', ['item' => $item, 'categories' => Item::CATEGORIES]);
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:200',
            'category'          => 'required|in:'.implode(',', Item::CATEGORIES),
            'description'       => 'nullable|string',
            'quantity_total'    => 'required|integer|min:1',
            'recorded_location' => 'nullable|string|max:255',
            'status'            => 'required|in:'.implode(',', Item::STATUSES),
        ]);

        $old = $item->toArray();
        $item->update($data);

        AuditLog::record('item.updated', $item, $old, $item->fresh()->toArray());

        return redirect()->route('items.show', $item)
                         ->with('success', 'Item updated successfully.');
    }

    public function qr(Item $item)
    {
        $item->load('qrCode');
        if (! $item->qrCode) {
            $this->generateQrCode($item);
            $item->refresh()->load('qrCode');
        }
        return view('items.qr', compact('item'));
    }

    public function downloadQr(Item $item)
    {
        $item->load('qrCode');
        $path = $item->qrCode?->qr_image_path;

        if (! $path || ! Storage::disk('public')->exists($path)) {
            $this->generateQrCode($item);
            $item->refresh()->load('qrCode');
            $path = $item->qrCode->qr_image_path;
        }

        return Storage::disk('public')->download($path, "QR-{$item->asset_code}.svg");
    }

    // ── Private helpers ───────────────────────────────────────
    private function generateQrCode(Item $item): void
    {
        $url       = route('items.show', $item);
        $filename  = "qrcodes/QR-{$item->asset_code}.svg";

        // Generate SVG (no Imagick/GD needed — pure PHP renderer)
        $svgBytes  = QrGenerator::format('svg')->size(300)->generate($url);
        Storage::disk('public')->put($filename, $svgBytes);

        QrCode::updateOrCreate(
            ['item_id' => $item->id],
            [
                'qr_data'       => $url,
                'qr_image_path' => $filename,
                'generated_at'  => now(),
                'generated_by'  => auth()->id() ?? $item->registered_by,
            ]
        );
    }
}
