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

test('active rentals allow customer edits and additional equipment while retaining payments', function (int $paid) {
    $this->travelTo(\Carbon\Carbon::parse('2026-11-07 14:00:00', 'Asia/Jakarta'));
    $admin = User::factory()->create();
    $this->actingAs($admin);
    $category = Katalog::create(['nama' => 'Active edit']);
    $product = Product::create(['nama' => 'Pole', 'katalog_id' => $category->id, 'stock' => 4, 'harga_sewa' => 10000, 'status' => 'Tersedia']);
    $additional = Product::create(['nama' => 'Matras', 'katalog_id' => $category->id, 'stock' => 3, 'harga_sewa' => 5000, 'status' => 'Tersedia']);
    $rental = Sewa::create([
        'kode_sewa' => 'REN-ACTIVE-EDIT', 'nama_penyewa' => 'Awal', 'alamat' => 'Alamat awal',
        'no_wa' => '81234567890', 'jaminan' => 'KTP', 'cabang' => 'Situbondo',
        'tgl_sewa' => '2026-11-07', 'tgl_kembali' => '2026-11-09', 'jam_sewa' => '12:00', 'jam_kembali' => '12:00',
        'tgl_diambil' => '2026-11-07', 'jam_diambil' => '12:00', 'nama_pengambil' => 'Awal',
        'durasi_sewa' => 2, 'total_harga' => 20000, 'rental_subtotal' => 20000,
        'status' => 'active', 'paid_amount' => $paid, 'paid_at' => $paid === 20000 ? now() : null,
    ]);
    $rental->products()->attach($product->id, ['qty' => 1, 'harga_unit' => 10000]);
    $data = [
        'nama_penyewa' => 'Nama diperbarui', 'alamat' => 'Alamat baru', 'no_wa' => '81234567891',
        'instagram' => 'pendaki', 'jaminan' => 'SIM', 'cabang' => 'Situbondo',
        'tgl_sewa' => '2026-11-07', 'tgl_kembali' => '2026-11-09', 'jam_sewa' => '12:00', 'jam_kembali' => '12:00',
        'status' => 'active', 'items' => [['product_id' => $product->id, 'qty' => 2], ['product_id' => $additional->id, 'qty' => 1]],
    ];
    foreach (range(1, 2) as $attempt) {
        $this->put(route('admin.penyewa.update', $rental), $data)->assertSessionHasNoErrors()->assertRedirect();
        expect($rental->fresh()->nama_penyewa)->toBe('Nama diperbarui')
            ->and((int) $rental->fresh()->total_harga)->toBe(50000)
            ->and((int) $rental->fresh()->paid_amount)->toBe($paid)
            ->and($rental->fresh()->paid_at)->toBeNull()
            ->and($rental->fresh()->status)->toBe('active')
            ->and($rental->fresh()->nama_pengambil)->toBe('Awal')
            ->and($product->fresh()->stock_tersedia)->toBe(2)
            ->and($additional->fresh()->stock_tersedia)->toBe(2);
    }
    expect((int) \App\Models\StockMovement::where('sewa_id', $rental->id)->where('product_id', $product->id)->where('kind', 'out')->value('qty'))->toBe(2);

    $data['items'][0]['qty'] = 1;
    $this->put(route('admin.penyewa.update', $rental), $data)->assertSessionHasNoErrors();
    expect((int) $rental->fresh()->total_harga)->toBe(30000)
        ->and($product->fresh()->stock_tersedia)->toBe(3);
    $remainingItems = [$data['items'][0]];
    $this->put(route('admin.penyewa.update', $rental), [...$data, 'items' => $remainingItems])->assertSessionHasNoErrors();
    expect((int) $rental->fresh()->total_harga)->toBe(20000)
        ->and((int) $rental->fresh()->paid_amount)->toBe($paid)
        ->and($additional->fresh()->stock_tersedia)->toBe(3)
        ->and($rental->items()->where('product_id', $additional->id)->exists())->toBeFalse();
    $data['items'][0]['qty'] = 3;
    $data['items'][1]['qty'] = 100;
    $this->put(route('admin.penyewa.update', $rental), $data)->assertSessionHasErrors('items');
    expect((int) $rental->items()->where('product_id', $product->id)->value('qty'))->toBe(1)
        ->and((int) $rental->fresh()->total_harga)->toBe(20000);
    $this->travelBack();
})->with([0, 10000, 20000]);
