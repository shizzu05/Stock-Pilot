<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $director = User::where('role', 'director')->first();

        $sampleItems = [
            ['name' => 'Ring Light (Large)',     'category' => 'Equipment',        'quantity_total' => 2, 'recorded_location' => 'Storage Room A'],
            ['name' => 'HDMI Cable (2m)',         'category' => 'Equipment',        'quantity_total' => 5, 'recorded_location' => 'Storage Room A'],
            ['name' => 'Tarpaulin Stand',         'category' => 'Equipment',        'quantity_total' => 3, 'recorded_location' => 'Storage Room B'],
            ['name' => 'Extension Cord (5m)',     'category' => 'Equipment',        'quantity_total' => 4, 'recorded_location' => 'Storage Room A'],
            ['name' => 'Streaming PC Setup',      'category' => 'Equipment',        'quantity_total' => 1, 'recorded_location' => 'Main Office'],
            ['name' => 'Tarpaulin Banner A3',     'category' => 'Design Materials', 'quantity_total' => 10,'recorded_location' => 'Cabinet 1'],
            ['name' => 'Foam Board',              'category' => 'Design Materials', 'quantity_total' => 6, 'recorded_location' => 'Cabinet 1'],
            ['name' => 'Marker Set',              'category' => 'Design Materials', 'quantity_total' => 8, 'recorded_location' => 'Cabinet 2'],
            ['name' => 'Mountain Dew Tumbler',    'category' => 'Merchandise',      'quantity_total' => 20,'recorded_location' => 'Merchandise Box'],
            ['name' => 'Mountain Dew Keychain',   'category' => 'Merchandise',      'quantity_total' => 50,'recorded_location' => 'Merchandise Box'],
            ['name' => 'Team Jersey (Large)',     'category' => 'Merchandise',      'quantity_total' => 5, 'recorded_location' => 'Locker A'],
        ];

        foreach ($sampleItems as $data) {
            $assetCode = Item::generateAssetCode($data['category']);
            Item::create([
                'asset_code'        => $assetCode,
                'name'              => $data['name'],
                'category'          => $data['category'],
                'quantity_total'    => $data['quantity_total'],
                'quantity_available'=> $data['quantity_total'],
                'status'            => 'available',
                'recorded_location' => $data['recorded_location'],
                'registered_by'     => $director->id,
            ]);
        }
    }
}
