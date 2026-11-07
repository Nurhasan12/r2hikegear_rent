<?php

namespace App\Http\Controllers;

use App\Models\Sewa;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestimonialController extends Controller
{
    public function create(Sewa $sewa)
    {
        abort_unless($sewa->tgl_dikembalikan && in_array($sewa->status, ['completed', 'cancelled']), 403, 'Formulir tersedia setelah pengembalian barang tercatat.');
        $sewa->load('products');
        $submitted = Testimonial::where('sewa_id', $sewa->id)->exists();

        return response()->view('pages.landing.testimonial-form', [
            'sewa' => $sewa, 'submitted' => $submitted,
            'metaTitle' => 'Ceritakan pengalamanmu · R2HikeGear', 'metaRobots' => 'noindex, nofollow',
        ])->header('Referrer-Policy', 'no-referrer')->header('Cache-Control', 'private, no-store');
    }

    public function store(Request $request, Sewa $sewa)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100', 'title' => 'required|string|max:120',
            'description' => 'required|string|max:2000', 'rating' => 'required|integer|between:1,5',
            'publish_consent' => 'accepted',
        ]);
        DB::transaction(function () use ($sewa, $data) {
            $rental = Sewa::whereKey($sewa->id)->lockForUpdate()->firstOrFail();
            abort_unless($rental->tgl_dikembalikan && in_array($rental->status, ['completed', 'cancelled']), 403, 'Barang belum tercatat kembali.');
            if (Testimonial::where('sewa_id', $rental->id)->exists()) {
                return;
            }
            Testimonial::create([
                'sewa_id' => $rental->id, 'name' => trim($data['name']), 'title' => trim($data['title']),
                'description' => trim($data['description']), 'rating' => $data['rating'],
                'items' => $rental->products->map(fn ($product) => ['name' => $product->nama, 'qty' => (int) $product->pivot->qty])->values()->all(),
                'rented_on' => $rental->tgl_sewa, 'returned_on' => $rental->tgl_kembali, 'is_published' => true,
            ]);
        });

        return redirect()->to(\Illuminate\Support\Facades\URL::signedRoute('testimonials.create', $sewa))->with('success', 'Terima kasih sudah berbagi cerita!');
    }

    public function index()
    {
        $testimonials = Testimonial::latest()->orderByDesc('id')->paginate(20);
        $total = Testimonial::count();
        $published = Testimonial::where('is_published', true)->count();
        $average = Testimonial::avg('rating');

        return view('pages.admin.testimonials.index', compact('testimonials', 'total', 'published', 'average'));
    }

    public function publication(Request $request, Testimonial $testimonial)
    {
        $request->validate(['is_published' => 'required|boolean']);
        $testimonial->update(['is_published' => $request->boolean('is_published')]);

        return back()->with('success', 'Tampilan testimoni diperbarui.');
    }
}
