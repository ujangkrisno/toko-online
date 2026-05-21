<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@toko-online.test',
            'password' => bcrypt('admin123'),
        ]);

        $elektronik = Category::create(['name' => 'Elektronik', 'sort_order' => 1]);
        $fashion = Category::create(['name' => 'Fashion', 'sort_order' => 2]);
        $rumahTangga = Category::create(['name' => 'Rumah Tangga', 'sort_order' => 3]);
        $aksesoris = Category::create(['name' => 'Aksesoris', 'sort_order' => 4]);

        $products = [
            ['category_id' => $elektronik->id, 'name' => 'Smartphone X Pro', 'price' => 5499000, 'stock' => 15],
            ['category_id' => $elektronik->id, 'name' => 'Laptop Ultrabook 14"', 'price' => 12499000, 'stock' => 8],
            ['category_id' => $elektronik->id, 'name' => 'Wireless Bluetooth Earbuds', 'price' => 499000, 'stock' => 30],
            ['category_id' => $elektronik->id, 'name' => 'Smartwatch Sport Edition', 'price' => 1799000, 'stock' => 12],
            ['category_id' => $elektronik->id, 'name' => 'Power Bank 20000mAh', 'price' => 299000, 'stock' => 25],
            ['category_id' => $fashion->id, 'name' => 'Kemeja Pria Slim Fit', 'price' => 199000, 'stock' => 40],
            ['category_id' => $fashion->id, 'name' => 'Gaun Wanita Elegan', 'price' => 349000, 'stock' => 20],
            ['category_id' => $fashion->id, 'name' => 'Jaket Denim Premium', 'price' => 449000, 'stock' => 15],
            ['category_id' => $fashion->id, 'name' => 'Sepatu Sneakers Casual', 'price' => 599000, 'stock' => 18],
            ['category_id' => $fashion->id, 'name' => 'Tas Ransel Fashion', 'price' => 279000, 'stock' => 22],
            ['category_id' => $rumahTangga->id, 'name' => 'Set Peralatan Dapur 12 Pcs', 'price' => 399000, 'stock' => 10],
            ['category_id' => $rumahTangga->id, 'name' => 'Lampu Tidur LED Remote', 'price' => 149000, 'stock' => 35],
            ['category_id' => $rumahTangga->id, 'name' => 'Karpet Ruang Tamu 200x250', 'price' => 649000, 'stock' => 7],
            ['category_id' => $rumahTangga->id, 'name' => 'Air Purifier HEPA Filter', 'price' => 1299000, 'stock' => 5],
            ['category_id' => $aksesoris->id, 'name' => 'Jam Tangan Pria Classic', 'price' => 799000, 'stock' => 14],
            ['category_id' => $aksesoris->id, 'name' => 'Kacamata Hitam Polarized', 'price' => 249000, 'stock' => 28],
            ['category_id' => $aksesoris->id, 'name' => 'Dompet Kulit Premium', 'price' => 199000, 'stock' => 33],
            ['category_id' => $aksesoris->id, 'name' => 'Gelang Emas Putih 24K', 'price' => 2499000, 'stock' => 6],
        ];

        foreach ($products as $i => $p) {
            $product = Product::create([
                'category_id' => $p['category_id'],
                'name' => $p['name'],
                'description' => fake()->paragraphs(3, true),
                'price' => $p['price'],
                'stock' => $p['stock'],
                'is_active' => true,
            ]);
            $product->image = 'products/product-' . $product->id . '.jpg';
            $product->save();
        }

        $this->command->info('Seeded ' . count($products) . ' products in ' . Category::count() . ' categories.');
    }
}
