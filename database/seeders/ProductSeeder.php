<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Elektronik
            ['name' => 'Laptop ASUS ROG Strix G15', 'category' => 'Elektronik', 'description' => 'Laptop gaming dengan processor AMD Ryzen 9 dan RTX 3060', 'price' => 15999000, 'status' => 'active'],
            ['name' => 'Smartphone Samsung Galaxy S23', 'category' => 'Elektronik', 'description' => 'Smartphone flagship dengan kamera 200MP dan chipset Snapdragon 8 Gen 2', 'price' => 12999000, 'status' => 'active'],
            ['name' => 'iPhone 15 Pro Max', 'category' => 'Elektronik', 'description' => 'Smartphone premium Apple dengan chip A17 Pro dan kamera 48MP', 'price' => 19999000, 'status' => 'active'],
            ['name' => 'Headphone Sony WH-1000XM5', 'category' => 'Elektronik', 'description' => 'Headphone noise cancelling premium dengan kualitas suara Hi-Res', 'price' => 4999000, 'status' => 'active'],
            ['name' => 'Smart TV LG 55 inch 4K', 'category' => 'Elektronik', 'description' => 'Smart TV 4K UHD dengan webOS dan Magic Remote', 'price' => 8999000, 'status' => 'active'],

            // Fashion
            ['name' => 'Kemeja Formal Pria Premium', 'category' => 'Fashion', 'description' => 'Kemeja formal dengan bahan katun combed 40s, cocok untuk acara resmi', 'price' => 299000, 'status' => 'active'],
            ['name' => 'Dress Wanita Elegant', 'category' => 'Fashion', 'description' => 'Dress wanita dengan desain modern dan bahan premium, nyaman dipakai', 'price' => 459000, 'status' => 'active'],
            ['name' => 'Sepatu Sneakers Nike Air Max', 'category' => 'Fashion', 'description' => 'Sepatu sneakers dengan teknologi Air Max untuk kenyamanan maksimal', 'price' => 1999000, 'status' => 'active'],
            ['name' => 'Tas Ransel Backpack Premium', 'category' => 'Fashion', 'description' => 'Tas ransel dengan bahan tahan air dan banyak kompartemen', 'price' => 349000, 'status' => 'active'],
            ['name' => 'Jam Tangan Casio G-Shock', 'category' => 'Fashion', 'description' => 'Jam tangan tahan air dan shock dengan fitur stopwatch dan alarm', 'price' => 1299000, 'status' => 'active'],

            // Makanan & Minuman
            ['name' => 'Kopi Arabika Premium 500gr', 'category' => 'Makanan & Minuman', 'description' => 'Kopi arabika pilihan dengan rasa yang kaya dan aroma yang harum', 'price' => 125000, 'status' => 'active'],
            ['name' => 'Teh Hijau Organik 250gr', 'category' => 'Makanan & Minuman', 'description' => 'Teh hijau organik tanpa pestisida, baik untuk kesehatan', 'price' => 89000, 'status' => 'active'],
            ['name' => 'Madu Murni Asli 500ml', 'category' => 'Makanan & Minuman', 'description' => 'Madu murni dari hutan tropis Indonesia, tanpa campuran', 'price' => 149000, 'status' => 'active'],
            ['name' => 'Snack Keripik Singkong Original', 'category' => 'Makanan & Minuman', 'description' => 'Keripik singkong renyah dengan rasa original yang gurih', 'price' => 25000, 'status' => 'active'],
            ['name' => 'Biskuit Premium Assorted 500gr', 'category' => 'Makanan & Minuman', 'description' => 'Biskuit premium dengan berbagai varian rasa dalam satu kemasan', 'price' => 65000, 'status' => 'active'],

            // Peralatan Rumah Tangga
            ['name' => 'Blender Philips HR2115', 'category' => 'Peralatan Rumah Tangga', 'description' => 'Blender dengan 5 kecepatan dan gelas kaca tahan panas', 'price' => 699000, 'status' => 'active'],
            ['name' => 'Rice Cooker Cosmos CR-1828', 'category' => 'Peralatan Rumah Tangga', 'description' => 'Rice cooker dengan kapasitas 1.8 liter dan fitur keep warm', 'price' => 399000, 'status' => 'active'],
            ['name' => 'Set Peralatan Masak Stainless Steel', 'category' => 'Peralatan Rumah Tangga', 'description' => 'Set peralatan masak lengkap dengan bahan stainless steel berkualitas', 'price' => 549000, 'status' => 'active'],
            ['name' => 'Vacuum Cleaner Portable', 'category' => 'Peralatan Rumah Tangga', 'description' => 'Vacuum cleaner portable dengan daya hisap kuat untuk membersihkan debu', 'price' => 799000, 'status' => 'active'],
            ['name' => 'Kipas Angin Standing 16 inch', 'category' => 'Peralatan Rumah Tangga', 'description' => 'Kipas angin standing dengan 3 kecepatan dan remote control', 'price' => 449000, 'status' => 'active'],

            // Kesehatan & Kecantikan
            ['name' => 'Skincare Set Whitening', 'category' => 'Kesehatan & Kecantikan', 'description' => 'Set skincare lengkap untuk perawatan wajah dengan formula whitening', 'price' => 299000, 'status' => 'active'],
            ['name' => 'Parfum Eau de Toilette 100ml', 'category' => 'Kesehatan & Kecantikan', 'description' => 'Parfum dengan aroma segar dan tahan lama sepanjang hari', 'price' => 199000, 'status' => 'active'],
            ['name' => 'Sikat Gigi Elektrik', 'category' => 'Kesehatan & Kecantikan', 'description' => 'Sikat gigi elektrik dengan teknologi sonic untuk pembersihan maksimal', 'price' => 349000, 'status' => 'active'],
            ['name' => 'Vitamin C 1000mg 30 Tablet', 'category' => 'Kesehatan & Kecantikan', 'description' => 'Suplemen vitamin C untuk meningkatkan daya tahan tubuh', 'price' => 89000, 'status' => 'active'],
            ['name' => 'Masker Wajah Sheet Mask 10pcs', 'category' => 'Kesehatan & Kecantikan', 'description' => 'Masker wajah sheet mask dengan berbagai varian untuk perawatan kulit', 'price' => 99000, 'status' => 'active'],

            // Olahraga & Outdoor
            ['name' => 'Matras Yoga Premium', 'category' => 'Olahraga & Outdoor', 'description' => 'Matras yoga dengan bahan TPE non-slip dan tebal 10mm', 'price' => 199000, 'status' => 'active'],
            ['name' => 'Dumbell Set 2x5kg', 'category' => 'Olahraga & Outdoor', 'description' => 'Set dumbell dengan berat 5kg per buah, cocok untuk latihan di rumah', 'price' => 349000, 'status' => 'active'],
            ['name' => 'Sepeda Lipat Portable', 'category' => 'Olahraga & Outdoor', 'description' => 'Sepeda lipat dengan frame aluminium ringan dan mudah dibawa', 'price' => 2999000, 'status' => 'active'],
            ['name' => 'Treadmill Elektrik Folding', 'category' => 'Olahraga & Outdoor', 'description' => 'Treadmill elektrik dengan fitur folding dan berbagai program latihan', 'price' => 4999000, 'status' => 'active'],
            ['name' => 'Tenda Camping 4 Person', 'category' => 'Olahraga & Outdoor', 'description' => 'Tenda camping dengan kapasitas 4 orang dan tahan air', 'price' => 899000, 'status' => 'active'],

            // Buku & Alat Tulis
            ['name' => 'Buku Novel Best Seller', 'category' => 'Buku & Alat Tulis', 'description' => 'Novel best seller dengan cerita yang menarik dan menginspirasi', 'price' => 89000, 'status' => 'active'],
            ['name' => 'Set Alat Tulis Premium', 'category' => 'Buku & Alat Tulis', 'description' => 'Set alat tulis lengkap dengan kualitas premium untuk kebutuhan sehari-hari', 'price' => 129000, 'status' => 'active'],
            ['name' => 'Notebook Premium A5', 'category' => 'Buku & Alat Tulis', 'description' => 'Notebook dengan kertas berkualitas tinggi dan cover yang elegan', 'price' => 45000, 'status' => 'active'],
            ['name' => 'Pulpen Parker Premium', 'category' => 'Buku & Alat Tulis', 'description' => 'Pulpen dengan desain elegan dan tinta yang halus untuk menulis', 'price' => 199000, 'status' => 'active'],
            ['name' => 'Buku Komik Collection', 'category' => 'Buku & Alat Tulis', 'description' => 'Koleksi komik dengan cerita seru dan gambar yang menarik', 'price' => 75000, 'status' => 'active'],

            // Mainan & Hobi
            ['name' => 'Lego Building Blocks Set', 'category' => 'Mainan & Hobi', 'description' => 'Set lego dengan berbagai bentuk dan warna untuk mengasah kreativitas', 'price' => 299000, 'status' => 'active'],
            ['name' => 'Action Figure Premium', 'category' => 'Mainan & Hobi', 'description' => 'Action figure dengan detail yang sangat baik dan aksesori lengkap', 'price' => 449000, 'status' => 'active'],
            ['name' => 'Puzzle 1000 Pieces', 'category' => 'Mainan & Hobi', 'description' => 'Puzzle dengan 1000 keping untuk mengasah ketelitian dan kesabaran', 'price' => 149000, 'status' => 'active'],
            ['name' => 'Rubik Cube Speed', 'category' => 'Mainan & Hobi', 'description' => 'Rubik cube dengan mekanisme halus untuk speed solving', 'price' => 99000, 'status' => 'active'],
            ['name' => 'Board Game Strategy', 'category' => 'Mainan & Hobi', 'description' => 'Board game strategi dengan gameplay yang menantang dan seru', 'price' => 399000, 'status' => 'active'],

            // Otomotif
            ['name' => 'Ban Mobil Premium 205/55R16', 'category' => 'Otomotif', 'description' => 'Ban mobil dengan teknologi grip yang baik dan tahan lama', 'price' => 899000, 'status' => 'active'],
            ['name' => 'Oli Mesin Mobil Synthetic', 'category' => 'Otomotif', 'description' => 'Oli mesin sintetis untuk performa mesin yang optimal', 'price' => 249000, 'status' => 'active'],
            ['name' => 'Car Charger USB C Fast Charging', 'category' => 'Otomotif', 'description' => 'Car charger dengan teknologi fast charging untuk smartphone', 'price' => 89000, 'status' => 'active'],
            ['name' => 'Dash Cam Full HD', 'category' => 'Otomotif', 'description' => 'Dash cam dengan resolusi Full HD dan fitur night vision', 'price' => 699000, 'status' => 'active'],
            ['name' => 'Cover Mobil Premium', 'category' => 'Otomotif', 'description' => 'Cover mobil dengan bahan tahan air dan UV protection', 'price' => 449000, 'status' => 'active'],

            // Peralatan Kantor
            ['name' => 'Printer Epson EcoTank', 'category' => 'Peralatan Kantor', 'description' => 'Printer dengan sistem EcoTank untuk hemat tinta dan biaya cetak', 'price' => 2999000, 'status' => 'active'],
            ['name' => 'Meja Kantor Adjustable', 'category' => 'Peralatan Kantor', 'description' => 'Meja kantor dengan tinggi yang dapat diatur sesuai kebutuhan', 'price' => 1999000, 'status' => 'active'],
            ['name' => 'Kursi Ergonomis Office', 'category' => 'Peralatan Kantor', 'description' => 'Kursi kantor dengan desain ergonomis untuk kenyamanan duduk', 'price' => 1499000, 'status' => 'active'],
            ['name' => 'Monitor LED 24 inch Full HD', 'category' => 'Peralatan Kantor', 'description' => 'Monitor LED dengan resolusi Full HD dan koneksi HDMI', 'price' => 2499000, 'status' => 'active'],
            ['name' => 'Keyboard Mechanical RGB', 'category' => 'Peralatan Kantor', 'description' => 'Keyboard mechanical dengan backlight RGB dan switch yang responsif', 'price' => 899000, 'status' => 'active'],

            // Lainnya
            ['name' => 'Power Bank 20000mAh Fast Charge', 'category' => 'Elektronik', 'description' => 'Power bank dengan kapasitas besar dan teknologi fast charging', 'price' => 299000, 'status' => 'active'],
            ['name' => 'Kamera Action GoPro', 'category' => 'Elektronik', 'description' => 'Kamera action dengan kualitas 4K dan tahan air untuk petualangan', 'price' => 4999000, 'status' => 'active'],
            ['name' => 'Drone Mini dengan Kamera', 'category' => 'Elektronik', 'description' => 'Drone mini dengan kamera HD dan fitur stabilisasi untuk foto udara', 'price' => 2999000, 'status' => 'active'],
            ['name' => 'Smart Watch Fitness Tracker', 'category' => 'Elektronik', 'description' => 'Smart watch dengan fitur fitness tracking dan notifikasi smartphone', 'price' => 999000, 'status' => 'active'],
            ['name' => 'Speaker Bluetooth Portable', 'category' => 'Elektronik', 'description' => 'Speaker bluetooth dengan suara jernih dan baterai tahan lama', 'price' => 399000, 'status' => 'active'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
