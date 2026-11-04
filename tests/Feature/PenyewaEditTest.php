<?php

use App\Models\Katalog;
use App\Models\Product;
use App\Models\Sewa;
use App\Models\User;

test('authenticated admin can update rental date and time', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $katalog = Katalog::create(['nama' => 'Camping Gear']);
    $product = Product::create([
        'nama' => 'Tenda Dome 4P',
        'katalog_id' => $katalog->id,
        'stock' => 5,
        'stock_tersedia' => 5,
        'harga_sewa' => 50000,
        'status' => 'Tersedia',
    ]);

    $sewa = Sewa::create([
        'kode_sewa' => 'REN-TEST01',
        'nama_penyewa' => 'Budi Santoso',
        'alamat' => 'Jl. Mawar No 1',
        'no_wa' => '081234567890',
        'jaminan' => 'KTP',
        'cabang' => 'Situbondo',
        'tgl_sewa' => '2026-10-10',
        'jam_sewa' => '10:00',
        'tgl_kembali' => '2026-10-12',
        'jam_kembali' => '12:00',
        'durasi_sewa' => 2,
        'total_harga' => 100000,
        'status' => 'booking',
    ]);
    $sewa->products()->attach($product->id, ['qty' => 1, 'harga_unit' => 50000]);

    // Update with new hours
    $response = $this->put(route('admin.penyewa.update', $sewa->id), [
        'nama_penyewa' => 'Budi Santoso Updated',
        'alamat' => 'Jl. Melati No 2',
        'no_wa' => '081234567899',
        'instagram' => 'budi_santoso',
        'jaminan' => 'SIM',
        'cabang' => 'Bondowoso',
        'tgl_sewa' => '2026-10-11',
        'jam_sewa' => '08:30',
        'tgl_kembali' => '2026-10-13',
        'jam_kembali' => '17:45',
        'status' => 'active',
        'tgl_diambil' => '2026-10-11',
        'jam_diambil' => '09:00',
        'nama_pengambil' => 'Budi Sendiri',
        'items' => [
            ['product_id' => $product->id, 'qty' => 1],
        ],
    ]);

    $response->assertSessionHas('success');

    $sewa->refresh();
    expect($sewa->nama_penyewa)->toBe('Budi Santoso Updated');
    expect($sewa->tgl_sewa->format('Y-m-d'))->toBe('2026-10-11');
    expect($sewa->jam_sewa)->toBe('08:30');
    expect($sewa->tgl_kembali->format('Y-m-d'))->toBe('2026-10-13');
    expect($sewa->jam_kembali)->toBe('17:45');
    expect($sewa->status)->toBe('active');
    expect($sewa->jam_diambil)->toBe('09:00');
    expect($sewa->nama_pengambil)->toBe('Budi Sendiri');
});
