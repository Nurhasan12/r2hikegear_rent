<?php

use App\Models\Katalog;
use App\Models\Product;
use App\Models\Sewa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-11-06 14:00:00', 'Asia/Jakarta'));
});

afterEach(function () {
    $this->travelBack();
});

test('case 1: normal return on due date enters washing buffer and becomes ready H+1', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $katalog = Katalog::create(['nama' => 'Camping Gear 1']);
    $product = Product::create([
        'nama' => 'Tenda Dome 4P',
        'katalog_id' => $katalog->id,
        'stock' => 1,
        'stock_tersedia' => 0,
        'stock_cuci' => 0,
        'stock_perbaikan' => 0,
        'harga_sewa' => 50000,
        'status' => 'Habis',
    ]);

    $today = Carbon::today()->toDateString();
    $yesterday = Carbon::yesterday()->toDateString();

    $sewa = Sewa::create([
        'kode_sewa' => 'REN-NORM01',
        'nama_penyewa' => 'Budi Santoso',
        'alamat' => 'Jl. Mawar No 1',
        'no_wa' => '081234567890',
        'jaminan' => 'KTP',
        'cabang' => 'Situbondo',
        'tgl_sewa' => $yesterday,
        'tgl_kembali' => $today,
        'durasi_sewa' => 1,
        'total_harga' => 50000,
        'status' => 'active',
    ]);
    $sewa->products()->attach($product->id, ['qty' => 1, 'harga_unit' => 50000]);

    // Admin returns today
    $this->post(route('admin.penyewa.return', $sewa->id), [
        'tgl_dikembalikan' => $today,
        'mode_cuci' => 'auto',
        'payment_option' => 'full', 'payment_method' => 'cash', 'payment_key' => (string) Str::uuid(),
    ])->assertSessionHasNoErrors()->assertRedirect();

    $sewa->refresh();
    $product->refresh();

    expect($sewa->status)->toBe('completed');
    expect($sewa->paid_at)->not->toBeNull();
    expect((int) $sewa->paid_amount)->toBe((int) $sewa->total_harga);
    expect($sewa->payments()->count())->toBe(1);
    expect($sewa->status_cuci)->toBe('proses_cuci');
    expect($sewa->isInWashingBuffer())->toBeTrue();
    expect($sewa->tgl_selesai_cuci->toDateString())->toBe(Carbon::today()->addDay()->toDateString());

    // Today it must be in washing buffer, not ready!
    expect($product->stock_tersedia)->toBe(0);
    expect($product->status)->toBe('Cuci');

    $response = $this->get(route('admin.katalog', ['start_date' => today()->toDateString(), 'end_date' => today()->toDateString()]));
    expect($response->viewData('kpiReady'))->toBe(0);
    expect($response->viewData('kpiCuci'))->toBe(1);
});

test('case 2: backdated return becomes ready based on actual return time', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $katalog = Katalog::create(['nama' => 'Camping Gear 2']);
    $product = Product::create([
        'nama' => 'Carrier 60L',
        'katalog_id' => $katalog->id,
        'stock' => 1,
        'stock_tersedia' => 0,
        'stock_cuci' => 0,
        'stock_perbaikan' => 0,
        'harga_sewa' => 30000,
        'status' => 'Habis',
    ]);

    $today = Carbon::today()->toDateString();
    $twoDaysAgo = Carbon::today()->subDays(2)->toDateString();
    $yesterday = Carbon::yesterday()->toDateString();

    // Rental was supposed to be returned yesterday, but user is overdue!
    $sewa = Sewa::create([
        'kode_sewa' => 'REN-LATE01',
        'nama_penyewa' => 'Andi Late',
        'alamat' => 'Jl. Mawar No 2',
        'no_wa' => '081234567891',
        'jaminan' => 'KTP',
        'cabang' => 'Situbondo',
        'tgl_sewa' => $twoDaysAgo,
        'tgl_kembali' => $yesterday, // Due yesterday!
        'durasi_sewa' => 1,
        'total_harga' => 30000,
        'status' => 'active', // Still active today!
    ]);
    $sewa->products()->attach($product->id, ['qty' => 1, 'harga_unit' => 30000]);

    // Before returning: Even though tgl_kembali was yesterday, as long as it's active,
    // it MUST NOT appear as ready today!
    Product::syncStockTersediaForToday();
    $product->refresh();
    expect($product->stock_tersedia)->toBe(0);

    // Now admin processes return today, but tgl_dikembalikan was set to yesterday or today:
    $this->post(route('admin.penyewa.return', $sewa->id), [
        'tgl_dikembalikan' => $yesterday, // Backdated / overdue input
        'mode_cuci' => 'auto',
        'payment_option' => 'full', 'payment_method' => 'cash', 'payment_key' => (string) Str::uuid(),
    ])->assertSessionHasNoErrors()->assertRedirect();

    $sewa->refresh();
    $product->refresh();

    // A return recorded yesterday at 14:00 is ready today at 14:00,
    // even when the admin records it after the actual return.
    expect($sewa->tgl_selesai_cuci->format('Y-m-d H:i:s'))->toBe(today()->format('Y-m-d').' 14:00:00');
    expect($sewa->isInWashingBuffer())->toBeFalse();
    expect($product->stock_tersedia)->toBe(1);
    expect($product->status)->toBe('Tersedia');

    $response = $this->get(route('admin.katalog', ['start_date' => today()->toDateString(), 'end_date' => today()->toDateString()]));
    expect($response->viewData('kpiReady'))->toBe(1);
    expect($response->viewData('kpiCuci'))->toBe(0);
});

test('case 3: direct ready option skips washing and makes stock ready immediately', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $katalog = Katalog::create(['nama' => 'Camping Gear 3']);
    $product = Product::create([
        'nama' => 'Matras Foil',
        'katalog_id' => $katalog->id,
        'stock' => 1,
        'stock_tersedia' => 0,
        'stock_cuci' => 0,
        'stock_perbaikan' => 0,
        'harga_sewa' => 10000,
        'status' => 'Habis',
    ]);

    $today = Carbon::today()->toDateString();

    $sewa = Sewa::create([
        'kode_sewa' => 'REN-DIR01',
        'nama_penyewa' => 'Caca Clean',
        'alamat' => 'Jl. Mawar No 3',
        'no_wa' => '081234567892',
        'jaminan' => 'SIM',
        'cabang' => 'Situbondo',
        'tgl_sewa' => $today,
        'tgl_kembali' => $today,
        'durasi_sewa' => 1,
        'total_harga' => 10000,
        'status' => 'active',
    ]);
    $sewa->products()->attach($product->id, ['qty' => 1, 'harga_unit' => 10000]);

    // Admin chooses direct_ready
    $this->post(route('admin.penyewa.return', $sewa->id), [
        'tgl_dikembalikan' => $today,
        'mode_cuci' => 'direct_ready',
        'payment_option' => 'full', 'payment_method' => 'qris', 'payment_key' => (string) Str::uuid(),
    ])->assertSessionHasNoErrors()->assertRedirect();

    $sewa->refresh();
    $product->refresh();

    expect($sewa->status)->toBe('completed');
    expect($sewa->paid_at)->not->toBeNull();
    expect((int) $sewa->paid_amount)->toBe((int) $sewa->total_harga);
    expect($sewa->payments()->count())->toBe(1);
    expect($sewa->status_cuci)->toBe('selesai_cuci');
    expect($sewa->isInWashingBuffer())->toBeFalse();
    expect($product->stock_tersedia)->toBe(1);
    expect($product->status)->toBe('Tersedia');
});

test('case 4: finish washing early manually releases item from washing to ready stock', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $katalog = Katalog::create(['nama' => 'Camping Gear 4']);
    $product = Product::create([
        'nama' => 'Kompor Portable',
        'katalog_id' => $katalog->id,
        'stock' => 1,
        'stock_tersedia' => 0,
        'stock_cuci' => 0,
        'stock_perbaikan' => 0,
        'harga_sewa' => 20000,
        'status' => 'Habis',
    ]);

    $today = Carbon::today()->toDateString();

    $sewa = Sewa::create([
        'kode_sewa' => 'REN-WASH01',
        'nama_penyewa' => 'Doni Fast',
        'alamat' => 'Jl. Mawar No 4',
        'no_wa' => '081234567893',
        'jaminan' => 'KTP',
        'cabang' => 'Situbondo',
        'tgl_sewa' => $today,
        'tgl_kembali' => $today,
        'durasi_sewa' => 1,
        'total_harga' => 20000,
        'status' => 'completed',
        'status_cuci' => 'proses_cuci',
        'tgl_dikembalikan' => $today,
        'tgl_selesai_cuci' => Carbon::today()->addDay()->toDateString(),
    ]);
    $sewa->products()->attach($product->id, ['qty' => 1, 'harga_unit' => 20000]);

    Product::syncStockTersediaForToday();
    $product->refresh();
    expect($product->stock_tersedia)->toBe(0);

    // Admin clicks finish washing early
    $this->post(route('admin.penyewa.finishWashing', $sewa->id));

    $sewa->refresh();
    $product->refresh();

    expect($sewa->status_cuci)->toBe('selesai_cuci');
    expect($product->stock_tersedia)->toBe(1);
    expect($product->status)->toBe('Tersedia');
});

test('cancelling a rental releases stock once and preserves pickup history', function (string $status) {
    $admin = User::factory()->create();
    $this->actingAs($admin);
    $product = Product::create([
        'nama' => 'Tracking Pole Decathlon',
        'katalog_id' => Katalog::create(['nama' => 'Cancellation'])->id,
        'stock' => 1, 'harga_sewa' => 10000, 'status' => 'Tersedia',
    ]);
    $rental = Sewa::create([
        'kode_sewa' => 'REN-CANCEL', 'nama_penyewa' => 'Test', 'alamat' => 'Test',
        'no_wa' => '081234567890', 'jaminan' => 'KTP', 'cabang' => 'Situbondo',
        'tgl_sewa' => today()->toDateString(), 'tgl_kembali' => today()->addDay()->toDateString(),
        'tgl_diambil' => $status === 'active' ? today()->toDateString() : null,
        'durasi_sewa' => 1, 'total_harga' => 10000, 'status' => $status,
    ]);
    $rental->products()->attach($product->id, ['qty' => 1, 'harga_unit' => 10000]);
    Product::syncStockTersediaForToday();
    expect($product->fresh()->stock_tersedia)->toBe(0);

    foreach (range(1, 2) as $attempt) {
        $this->post(route('admin.penyewa.cancel', $rental))->assertSessionHasNoErrors()->assertRedirect();
        expect($product->fresh()->stock_tersedia)->toBe(1)
            ->and($product->fresh()->stock)->toBe(1)
            ->and($rental->fresh()->status)->toBe('cancelled')
            ->and($rental->fresh()->tgl_dikembalikan)->toBeNull();
    }
    if ($status === 'active') {
        expect($rental->fresh()->tgl_diambil->toDateString())->toBe(today()->toDateString());
    }

    $service = app(\App\Services\RentalService::class);
    [$next] = $service->create([
        'nama_penyewa' => 'Next', 'alamat' => 'Test', 'no_wa' => '081234567891',
        'jaminan' => 'KTP', 'cabang' => 'Situbondo',
        'tgl_sewa' => today()->toDateString(), 'tgl_kembali' => today()->addDay()->toDateString(),
    ], [['product_id' => $product->id, 'qty' => 1]], null);
    $service->confirm($next);
    $this->post(route('admin.penyewa.activate', $next), [
        'tgl_diambil' => today()->toDateString(), 'nama_pengambil' => 'Next',
    ])->assertSessionHasNoErrors()->assertRedirect();
    expect($next->fresh()->status)->toBe('active')
        ->and($product->fresh()->stock_tersedia)->toBe(0);
})->with(['pending', 'booking', 'active']);

test('lateness and late fees follow actual pickup plus rental duration', function (string $pickupDate, string $pickupTime, int $duration, string $returnedAt, int $hours, int $amount) {
    $rental = new Sewa([
        'status' => 'active', 'tgl_sewa' => '2026-11-06', 'tgl_kembali' => '2026-11-07',
        'jam_sewa' => '12:00', 'jam_kembali' => '12:00',
        'tgl_diambil' => $pickupDate, 'jam_diambil' => $pickupTime,
        'durasi_sewa' => $duration, 'total_harga' => 120000, 'late_fee' => 0,
    ]);
    $this->travelTo(Carbon::parse($returnedAt, 'Asia/Jakarta'));
    expect($rental->calculateLateFee($returnedAt)['hours'])->toBe($hours)
        ->and($rental->calculateLateFee($returnedAt)['amount'])->toBe($amount)
        ->and($rental->getLateFeeInfo()['amount'])->toBe($amount)
        ->and($rental->getLatenessInfo()['is_late'])->toBe(Carbon::parse($returnedAt)->gt($rental->getEffectiveReturnDatetime()));
})->with([
    'screenshot before actual deadline' => ['2026-11-06', '21:00', 1, '2026-11-07 14:26:00', 0, 0],
    'exact actual deadline' => ['2026-11-06', '21:00', 1, '2026-11-07 21:00:00', 0, 0],
    'less than one complete hour' => ['2026-11-06', '21:00', 1, '2026-11-07 21:59:59', 0, 0],
    'one complete hour' => ['2026-11-06', '21:00', 1, '2026-11-07 22:00:00', 1, 5000],
    'early pickup moves deadline earlier' => ['2026-11-06', '08:00', 1, '2026-11-07 10:00:00', 2, 10000],
    'multiple day rental' => ['2026-11-05', '21:00', 2, '2026-11-07 22:00:00', 1, 5000],
]);

test('automatic washing lasts exactly twenty four hours from actual return', function (string $checkTime, bool $washing) {
    $this->travelTo(Carbon::parse('2026-11-06 16:00:00', 'Asia/Jakarta'));
    $admin = User::factory()->create();
    $product = Product::create([
        'nama' => 'Tenda cuci 24 jam', 'katalog_id' => Katalog::create(['nama' => 'Cuci 24 jam'])->id,
        'stock' => 3, 'harga_sewa' => 50000, 'status' => 'Tersedia',
    ]);
    $rental = Sewa::create([
        'kode_sewa' => 'WASH-24H', 'nama_penyewa' => 'Pendaki', 'alamat' => 'Alamat',
        'no_wa' => '081234567890', 'jaminan' => 'KTP', 'cabang' => 'Situbondo',
        'tgl_sewa' => '2026-11-05', 'jam_sewa' => '15:00',
        'tgl_kembali' => '2026-11-06', 'jam_kembali' => '15:00',
        'durasi_sewa' => 1, 'total_harga' => 150000, 'status' => 'active',
    ]);
    $rental->products()->attach($product->id, ['qty' => 3, 'harga_unit' => 50000]);
    $this->actingAs($admin)->post(route('admin.penyewa.return', $rental), [
        'tgl_dikembalikan' => '2026-11-06', 'jam_dikembalikan' => '15:00', 'mode_cuci' => 'auto',
        'payment_option' => 'full', 'payment_method' => 'cash', 'payment_key' => (string) Str::uuid(),
        'conditions' => [$product->id => ['damaged_qty' => 1, 'inspection_qty' => 1]],
    ])->assertSessionHasNoErrors();
    expect($rental->fresh()->tgl_selesai_cuci->format('Y-m-d H:i:s'))->toBe('2026-11-07 15:00:00');
    $this->travelTo(Carbon::parse($checkTime, 'Asia/Jakarta'));
    Product::syncStockTersediaForToday();
    expect($rental->fresh()->isInWashingBuffer())->toBe($washing)
        ->and($product->fresh()->stock_tersedia)->toBe($washing ? 0 : 1)
        ->and((int) $product->fresh()->stock_perbaikan)->toBe(1)
        ->and((int) $product->fresh()->stock_inspection)->toBe(1);
    $inventory = app(\App\Services\InventoryService::class);
    expect($inventory->available($product->fresh(), today()->toDateString(), today()->toDateString()))->toBe($washing ? 0 : 1);
    $response = $this->get(route('admin.katalog', ['start_date' => today()->toDateString(), 'end_date' => today()->toDateString()]))->assertOk();
    expect($response->viewData('kpiReady'))->toBe($washing ? 0 : 1)
        ->and((int) $response->viewData('kpiCuci'))->toBe($washing ? 1 : 0);
    $this->get(route('admin.penyewa', ['status' => 'completed']))->assertOk()->assertSee('07 Nov 2026 15:00');
})->with([
    'same day' => ['2026-11-06 16:00:00', true],
    'next midnight' => ['2026-11-07 00:00:00', true],
    'one second before ready' => ['2026-11-07 14:59:59', true],
    'exact ready time' => ['2026-11-07 15:00:00', false],
    'after ready time' => ['2026-11-07 15:00:01', false],
]);
