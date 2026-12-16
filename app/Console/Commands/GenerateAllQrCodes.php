<?php

namespace App\Console\Commands;

use App\Models\Item;
use App\Models\QrCode;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrGenerator;

class GenerateAllQrCodes extends Command
{
    protected $signature   = 'stockpilot:generate-qr-codes {--force : Regenerate even if QR already exists}';
    protected $description = 'Generate SVG QR codes for all items that are missing one';

    public function handle(): int
    {
        $query = Item::query();

        if (! $this->option('force')) {
            $query->whereDoesntHave('qrCode');
        }

        $items = $query->get();

        if ($items->isEmpty()) {
            $this->info('All items already have QR codes. Use --force to regenerate.');
            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($items->count());
        $bar->start();

        foreach ($items as $item) {
            $url      = route('items.show', $item);
            $filename = "qrcodes/QR-{$item->asset_code}.svg";

            $svgBytes = QrGenerator::format('svg')->size(300)->generate($url);
            Storage::disk('public')->put($filename, $svgBytes);

            QrCode::updateOrCreate(
                ['item_id' => $item->id],
                [
                    'qr_data'       => $url,
                    'qr_image_path' => $filename,
                    'generated_at'  => now(),
                    'generated_by'  => $item->registered_by,
                ]
            );

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Generated QR codes for {$items->count()} item(s).");

        return self::SUCCESS;
    }
}
