<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeederData extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@jewepe.test'],
            ['name' => 'Admin Jewepe', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        User::firstOrCreate(
            ['email' => 'staff@jewepe.test'],
            ['name' => 'Staff Inventory', 'password' => Hash::make('password'), 'role' => 'staff']
        );

        User::firstOrCreate(
            ['email' => 'owner@jewepe.test'],
            ['name' => 'Owner Jewepe', 'password' => Hash::make('password'), 'role' => 'owner']
        );

        $categoryData = [
            'Sepakbola' => ['code' => 'SPK', 'description' => 'Peralatan olahraga sepakbola seperti bola, sepatu, dan perlengkapan latihan.'],
            'Basket' => ['code' => 'BSK', 'description' => 'Peralatan olahraga basket untuk latihan dan pertandingan.'],
            'Badminton' => ['code' => 'BDM', 'description' => 'Peralatan badminton seperti raket, shuttlecock, dan perlengkapan pendukung.'],
            'Fitness' => ['code' => 'FTN', 'description' => 'Peralatan fitness untuk latihan kekuatan dan kebugaran.'],
            'Renang' => ['code' => 'RNG', 'description' => 'Peralatan renang seperti kacamata, pelampung, dan aksesoris latihan.'],
            'Voli' => ['code' => 'VOL', 'description' => 'Peralatan olahraga voli untuk latihan tim dan pertandingan.'],
            'Tenis' => ['code' => 'TNS', 'description' => 'Peralatan tenis seperti raket, bola, dan aksesoris lapangan.'],
            'Tenis Meja' => ['code' => 'TMJ', 'description' => 'Peralatan tenis meja seperti bet, bola, dan net meja.'],
            'Atletik' => ['code' => 'ATL', 'description' => 'Peralatan atletik untuk latihan fisik, kecepatan, dan pengukuran waktu.'],
        ];

        $categories = collect($categoryData)
            ->mapWithKeys(fn($data, $name) => [
                $name => Category::updateOrCreate(
                    ['name' => $name],
                    ['code' => $data['code'], 'description' => $data['description']]
                ),
            ]);

        $products = [
            ['code' => 'SPK-001', 'name' => 'Bola Sepak Pro', 'category' => 'Sepakbola', 'stock' => 24],
            ['code' => 'SPK-002', 'name' => 'Sepatu Futsal Speed', 'category' => 'Sepakbola', 'stock' => 8],
            ['code' => 'BSK-001', 'name' => 'Bola Basket Indoor', 'category' => 'Basket', 'stock' => 16],
            ['code' => 'BDM-001', 'name' => 'Raket Badminton Carbon', 'category' => 'Badminton', 'stock' => 6],
            ['code' => 'FTN-001', 'name' => 'Dumbbell 5 Kg', 'category' => 'Fitness', 'stock' => 32],
            ['code' => 'RNG-001', 'name' => 'Kacamata Renang Anti Fog', 'category' => 'Renang', 'stock' => 12],
            ['code' => 'VOL-001', 'name' => 'Bola Voli Training', 'category' => 'Voli', 'stock' => 4],
            ['code' => 'VOL-002', 'name' => 'Net Voli Portable', 'category' => 'Voli', 'stock' => 18],
            ['code' => 'TNS-001', 'name' => 'Raket Tenis Junior', 'category' => 'Tenis', 'stock' => 7],
            ['code' => 'TNS-002', 'name' => 'Bola Tenis Tube', 'category' => 'Tenis', 'stock' => 64],
            ['code' => 'TMJ-001', 'name' => 'Bet Tenis Meja', 'category' => 'Tenis Meja', 'stock' => 5],
            ['code' => 'TMJ-002', 'name' => 'Bola Tenis Meja Pack', 'category' => 'Tenis Meja', 'stock' => 120],
            ['code' => 'ATL-001', 'name' => 'Cones Latihan', 'category' => 'Atletik', 'stock' => 96],
            ['code' => 'ATL-002', 'name' => 'Stopwatch Digital', 'category' => 'Atletik', 'stock' => 3],
        ];

        foreach ($products as $item) {
            $product = Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'code' => $item['code'],
                    'product_number' => substr($item['code'], -3),
                    'stock' => $item['stock'],
                ]
            );

            $product->update([
                'category_id' => $categories[$item['category']]->id,
                'code' => $item['code'],
                'product_number' => substr($item['code'], -3),
            ]);

            StockTransaction::firstOrCreate(
                ['product_id' => $product->id, 'type' => 'in', 'note' => 'Stok awal'],
                [
                    'user_id' => $admin->id,
                    'quantity' => $product->stock,
                    'transaction_date' => now()->toDateString(),
                ]
            );
        }

        $stockOutSamples = [
            ['product' => 'Bola Sepak Pro', 'quantity' => 4, 'note' => 'Penjualan contoh'],
            ['product' => 'Bola Basket Indoor', 'quantity' => 3, 'note' => 'Penjualan contoh'],
            ['product' => 'Dumbbell 5 Kg', 'quantity' => 5, 'note' => 'Penjualan contoh'],
        ];

        foreach ($stockOutSamples as $sample) {
            $product = Product::where('name', $sample['product'])->first();
            $exists = StockTransaction::where('product_id', $product->id)
                ->where('type', 'out')
                ->where('note', $sample['note'])
                ->exists();

            if (! $exists && $product->stock >= $sample['quantity']) {
                $product->decrement('stock', $sample['quantity']);

                StockTransaction::create([
                    'product_id' => $product->id,
                    'user_id' => $admin->id,
                    'type' => 'out',
                    'quantity' => $sample['quantity'],
                    'transaction_date' => now()->toDateString(),
                    'note' => $sample['note'],
                ]);
            }
        }
    }
}
