<?php

use App\Models\Katalog;
use App\Models\Product;
use App\Models\Sewa;
use App\Models\User;

test('authenticated users can search rentals, defaulting to all statuses if status parameter is missing', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $katalog = Katalog::create(['nama' => 'Camping Gear']);
    $product1 = Product::create([
        'nama' => 'Tenda Dome 4P',
        'katalog_id' => $katalog->id,
        'stock' => 5,
        'stock_tersedia' => 5,
        'harga_sewa' => 50000,
        'status' => 'Tersedia',
    ]);

    $sewa1 = Sewa::create([
        'kode_sewa' => 'REN-11111',
        'nama_penyewa' => 'Budi Santoso',
        'alamat' => 'Situbondo',
        'no_wa' => '081234567890',
        'jaminan' => 'KTP',
        'tgl_sewa' => now()->toDateString(),
        'tgl_kembali' => now()->addDays(2)->toDateString(),
        'durasi_sewa' => 2,
        'cabang' => 'Situbondo',
        'total_harga' => 100000,
        'status' => 'active',
    ]);
    $sewa1->products()->attach($product1->id, ['qty' => 1, 'harga_unit' => 50000]);

    $sewa2 = Sewa::create([
        'kode_sewa' => 'REN-22222',
        'nama_penyewa' => 'Ani Wijaya',
        'alamat' => 'Bondowoso',
        'no_wa' => '081234567891',
        'jaminan' => 'KTP',
        'tgl_sewa' => now()->toDateString(),
        'tgl_kembali' => now()->addDays(2)->toDateString(),
        'durasi_sewa' => 2,
        'cabang' => 'Bondowoso',
        'total_harga' => 100000,
        'status' => 'booking', // different status
    ]);

    // Search by renter name "Budi" (without status param) should default to "all" and find Budi (active status)
    $response = $this->get(route('admin.penyewa', ['search' => 'Budi']));
    $response->assertOk();
    $response->assertSee('Budi Santoso');
    $response->assertDontSee('Ani Wijaya');

    // Search by renter name "Ani" (without status param) should default to "all" and find Ani (booking status)
    $response = $this->get(route('admin.penyewa', ['search' => 'Ani']));
    $response->assertOk();
    $response->assertSee('Ani Wijaya');
    $response->assertDontSee('Budi Santoso');

    // Search by product name "Tenda" (without status param)
    $response = $this->get(route('admin.penyewa', ['search' => 'Tenda']));
    $response->assertOk();
    $response->assertSee('Budi Santoso');
    $response->assertDontSee('Ani Wijaya');

    // If explicit status is given, it should only return matches in that status
    $response = $this->get(route('admin.penyewa', ['search' => 'Ani', 'status' => 'active']));
    $response->assertOk();
    $response->assertDontSee('Ani Wijaya'); // Ani is "booking"

    $response = $this->get(route('admin.penyewa', ['search' => 'Ani', 'status' => 'booking']));
    $response->assertOk();
    $response->assertSee('Ani Wijaya');
});
