<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin awal
        User::updateOrCreate(
            ['email' => 'admin@warton.id'],
            [
                'name' => "Bu'de Messy",
                'username' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Kategori Menu (sesuai Figma)
        $categoryData = [
            'Ayam' => 'Olahan daging ayam rumahan',
            'Ikan' => 'Olahan ikan goreng dan bakar',
            'Telur' => 'Olahan telur harian',
            'Sayuran' => 'Menu sayur segar pendamping nasi',
            'Lainnya' => 'Lauk tambahan dan mie',
        ];

        $categories = [];
        foreach ($categoryData as $name => $desc) {
            $categories[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $desc]
            );
        }

        // 3. Daftar 12 Menu Awal (sesuai Figma)
        $menus = [
            ['name' => 'Ayam Goreng', 'cat' => 'Ayam', 'price' => 15000, 'status' => 'tersedia', 'featured' => true, 'views' => 2500, 'image' => 'images/menu/ayam-goreng.jpg'],
            ['name' => 'Telur Balado', 'cat' => 'Telur', 'price' => 13000, 'status' => 'tersedia', 'featured' => true, 'views' => 1800, 'image' => 'images/menu/telur-balado.jpg'],
            ['name' => 'Ikan Goreng', 'cat' => 'Ikan', 'price' => 18000, 'status' => 'tersedia', 'featured' => true, 'views' => 1200, 'image' => 'images/menu/ikan-goreng.jpg'],
            ['name' => 'Tempe Orek', 'cat' => 'Lainnya', 'price' => 10000, 'status' => 'tersedia', 'featured' => true, 'views' => 1100, 'image' => 'images/menu/tempe-orek.jpg'],
            ['name' => 'Sayur Asem', 'cat' => 'Sayuran', 'price' => 12000, 'status' => 'menipis', 'featured' => false, 'views' => 980, 'image' => 'images/menu/sayur-asem.jpg'],
            ['name' => 'Sayur Sop', 'cat' => 'Sayuran', 'price' => null, 'status' => 'tersedia', 'featured' => false, 'views' => 540, 'image' => 'images/menu/sayur-sop.jpg'],
            ['name' => 'Rendang', 'cat' => 'Lainnya', 'price' => null, 'status' => 'tersedia', 'featured' => false, 'views' => 760, 'image' => 'images/menu/rendang.jpg'],
            ['name' => 'Telur Dadar', 'cat' => 'Telur', 'price' => null, 'status' => 'tersedia', 'featured' => false, 'views' => 420, 'image' => 'images/menu/telur-dadar.jpg'],
            ['name' => 'Ayam Kecap', 'cat' => 'Ayam', 'price' => null, 'status' => 'tersedia', 'featured' => false, 'views' => 610, 'image' => 'images/menu/ayam-kecap.jpg'],
            ['name' => 'Ikan Bakar', 'cat' => 'Ikan', 'price' => null, 'status' => 'tersedia', 'featured' => false, 'views' => 490, 'image' => 'images/menu/ikan-bakar.jpg'],
            ['name' => 'Semur Tahu', 'cat' => 'Lainnya', 'price' => null, 'status' => 'tersedia', 'featured' => false, 'views' => 380, 'image' => 'images/menu/semur-tahu.jpg'],
            ['name' => 'Mie Goreng', 'cat' => 'Lainnya', 'price' => null, 'status' => 'tersedia', 'featured' => false, 'views' => 510, 'image' => 'images/menu/mie-goreng.jpg'],
        ];

        foreach ($menus as $item) {
            Menu::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'category_id' => $categories[$item['cat']]->id,
                    'name' => $item['name'],
                    'description' => 'Hidangan rumahan segar khas Warung Nasi Yuniko.',
                    'price' => $item['price'],
                    'image' => $item['image'],
                    'status' => $item['status'],
                    'is_featured' => $item['featured'],
                    'views_count' => $item['views'],
                ]
            );
        }

        // 4. Data Stok Bahan Awal (sesuai Gambar 34 SRS)
        $ingredients = [
            ['name' => 'Beras', 'category' => 'Karbohidrat', 'current_stock' => 5, 'unit' => 'kg', 'min_stock' => 2],
            ['name' => 'Ayam', 'category' => 'Protein', 'current_stock' => 1, 'unit' => 'kg', 'min_stock' => 1],
            ['name' => 'Telur', 'category' => 'Protein', 'current_stock' => 30, 'unit' => 'pcs', 'min_stock' => 10],
            ['name' => 'Sawi', 'category' => 'Sayuran', 'current_stock' => 2, 'unit' => 'ikat', 'min_stock' => 1],
            ['name' => 'Tomat', 'category' => 'Sayuran', 'current_stock' => 3, 'unit' => 'kg', 'min_stock' => 1],
            ['name' => 'Cabai Merah', 'category' => 'Bumbu', 'current_stock' => 0.5, 'unit' => 'kg', 'min_stock' => 0.5],
        ];

        foreach ($ingredients as $ing) {
            Ingredient::updateOrCreate(['name' => $ing['name']], $ing);
        }
    }
}