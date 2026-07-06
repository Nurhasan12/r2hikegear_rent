<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed User
        User::factory()->create([
            'name' => 'Admin HikeGear',
            'email' => 'admin@r2hikegear.com',
            'password' => bcrypt('password'), // standard login
        ]);

        // Seed Catalogs
        $katalogs = [
            'Tenda' => \App\Models\Katalog::create(['nama' => 'Tenda']),
            'Tas Carrier' => \App\Models\Katalog::create(['nama' => 'Tas Carrier']),
            'Sleeping Bag' => \App\Models\Katalog::create(['nama' => 'Sleeping Bag']),
            'Alat Masak' => \App\Models\Katalog::create(['nama' => 'Alat Masak']),
            'Aksesoris' => \App\Models\Katalog::create(['nama' => 'Aksesoris']),
            'Pakaian Outdoor' => \App\Models\Katalog::create(['nama' => 'Pakaian Outdoor']),
        ];

        // Seed Products
        $products = [
            [
                'nama' => 'Tenda Naturehike Mongar 2',
                'deskripsi' => 'Ultralight, 3 Seasons, Double Layer',
                'katalog_id' => $katalogs['Tenda']->id,
                'stock' => 10,
                'stock_tersedia' => 10,
                'harga_sewa' => 45000,
                'status' => 'Tersedia',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDOiSj5ZxcGwpdlvvpBG6DNOoyvM_2J3VEs9lFvZ0i9e35HBxhFrUuD_LT0DznSRLKk_kPSngqj1wnXeSvEcK4VPcjzM_XO4AfsEHY8tenSCU8GgrtBRbHl7Ld4d_CWYO_Z3qskmlwfIfGEIGGU3jWuM0xLMRA3XhMBAaNe71ZU1EfWn4wi_XpCkLbiKrevATh9G9hueIDAf0FXB3Z9XP-sQbk6huR2qsJ9sRvKl7Y907_JbHbcI1ph',
            ],
            [
                'nama' => 'Carrier Osprey Aether 70L',
                'deskripsi' => 'Heavy Load Support, Anti-Gravity',
                'katalog_id' => $katalogs['Tas Carrier']->id,
                'stock' => 8,
                'stock_tersedia' => 8,
                'harga_sewa' => 65000,
                'status' => 'Tersedia',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA2zei5XwK_tkPpvAM64OwC738E-Ufdj5fo008KIfZpCLc34gKe6sLVTEaUqAw9XTRF4NwBoPTNqJNTZAi4s3lgH62nnAhEXlNOgC8QTT2IC_UxpoRyS3WWP-pcx38VJyWSpGNculIaXr3hySpbIJTEyxq7VUqN5-mZqMGLtTLaI9PKvRrgFAGW1d_UVMkpYxIRrsIjaw_TTcOq1YauIgcSyoiyknC1LNxX5t5XAX41hHXtaTTOujgi',
            ],
            [
                'nama' => 'Sleeping Bag Summit 400',
                'deskripsi' => '800 Fill Power, Extreme -10°C',
                'katalog_id' => $katalogs['Sleeping Bag']->id,
                'stock' => 5,
                'stock_tersedia' => 0, // habiskans untuk testing
                'harga_sewa' => 35000,
                'status' => 'Habis',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAees30DK8FaysUPvudreFYdEs8MfzBE8uosDCXmSPwjstSXIlhE3CvX63BrBzf7XAltTiozYGnPxSqhH3b_FbL8VcFf536wYE0sE3EvuEWpN86mTiaPf8QLKMt7DZGpwvvZRE4rFkDcxMgwVEHwwZB8Pd0UyoiNzrZm5sG5EATf0m3D1lEXFaGE_-vbQvwKfQ2SHh64aDdE2GQ5GGEYYy2O-tpEnog-rvkAQCEq6qTc2T3ETQ--X-V',
            ],
            [
                'nama' => 'Jetboil Stash Cooking System',
                'deskripsi' => 'Fast Boil, Lightweight Titanium',
                'katalog_id' => $katalogs['Alat Masak']->id,
                'stock' => 12,
                'stock_tersedia' => 12,
                'harga_sewa' => 40000,
                'status' => 'Tersedia',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCj4_Zbrz9CAzoC4bohSZsmaxIcBUMUKlSsO39aHtDX9Jq7RtrU35dL3cfuybvl3nHE8Dr_nY6rROMPZm3niCRlOlosrlA105SR2ofijjBdgN49Z-a3MBcjZFrBGy71nfEL_G0X1LcN2cYPLL6QPrnzH3qKxspwszV-vAE-HIQrVUQv1fdgkgsfhW_SnWnrpm4YIdz7G6qweCHjWVVZz6Wt9nXt-O5zymOY9b4bVa9qZBjzNzdAFs7h',
            ],
            [
                'nama' => 'Headlamp Black Diamond 400',
                'deskripsi' => 'Waterproof, 400 Lumens, Rechargeable',
                'katalog_id' => $katalogs['Aksesoris']->id,
                'stock' => 15,
                'stock_tersedia' => 15,
                'harga_sewa' => 15000,
                'status' => 'Tersedia',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA_YANaHBaYKKW-xJJy3cUFpFogbuVb4fXJcZccRjm4ONUyTJO70sSbstlz4oenXt5MWjuhf9zMk6ao57u14nJLHlCZ_xllnVfV24uLovDhD7q45Qj6pK-ozW5NDgJCW8pt-eYxbwKe6KEaXSnc5cV0UjzLDnEErcyOWedBkuR75y34Df4lWekKfntnHofZGGP5sH2MK5cAXsiiiMUT9FH1VT6VMGSVHv2tLp5P5Xk4t22ayzs01M0y',
            ],
            [
                'nama' => 'Trekking Poles Carbon Pro',
                'deskripsi' => 'Lightweight Carbon, Cork Grip',
                'katalog_id' => $katalogs['Aksesoris']->id,
                'stock' => 20,
                'stock_tersedia' => 20,
                'harga_sewa' => 20000,
                'status' => 'Tersedia',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAyFGMPPVC-D66c43pLwAfcw7j_9ntZ_hRqi03LJE5HWq74uLMRMCthi5IkiiP9eGgdfHs_ShCeRywTGydduOGKI7DOqQyS0QltFPzI9nf-n8wX110LaOlWBcMy96bqb2_M08-1IIxkG1LcHAHVYq4rclZF0zPq66ahGA2kVXgtTsAJCnuhxtpdm_hdhvkcZXmojkxssTuxfWThJ5u3xIjabIMeFc40xjL8hl1YqH1yigtg-yXh3fle',
            ],
            [
                'nama' => "Jacket Arc'teryx Gamma SL",
                'deskripsi' => 'Breathable Softshell, Wind Resistant',
                'katalog_id' => $katalogs['Pakaian Outdoor']->id,
                'stock' => 10,
                'stock_tersedia' => 10,
                'harga_sewa' => 50000,
                'status' => 'Tersedia',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAhEvx8bjsoKcrG-cfpdkJnL6K1oT1ze0f4Dtm6y8bd6hLfTK3jpuEfE_l7Z66qcGu223c6eIxlOZOKdqJC-975YkQnDbrWANH30RaC1ZF58ZDb9rRGir2jz1eE6fK9uZWL9Ltqg5JOth7TlfTNcTn6nydSDc4qeHS2YgsX4wO5KXDEXSqlEPesTpPbYv4daE4Y4_9jb_XgxcL3yqGG7-VQNUHy5uU0IbyFVmusr2BZHRHks0yqDNhc',
            ],
            [
                'nama' => 'Sleeping Pad NeoAir XLite',
                'deskripsi' => 'Ultralight, R-Value 4.2, Compact',
                'katalog_id' => $katalogs['Sleeping Bag']->id,
                'stock' => 6,
                'stock_tersedia' => 6,
                'harga_sewa' => 30000,
                'status' => 'Tersedia',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDVhOdSyz11ErGckdp-PueC9_XFPNAzeKlS0CZKSCO9Dn8ELomiRyu49Wa2CpsCTJfz6pIlp6gNOQEIu0VZrKqD4nHSmqZaLO_Zq5ws01cfuQI8aSbJ_5ttZlvyE-LKv2CM23i1f5mg4ao6Ru8-xFizqtsWweXHsZEwsGqMu523I8br7hnYbIe5-VNi4mpdidENU2zFwD58M_Z4gSqA31z8R3Pg4WeN8cgH3WHrbyQBl6mXr5FlFr3I',
            ]
        ];

        foreach ($products as $prod) {
            \App\Models\Product::create($prod);
        }
    }
}
