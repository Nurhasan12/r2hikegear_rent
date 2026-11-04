<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Voucher;
use App\Services\BusinessTransaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function index(): View
    {
        $vouchers = Voucher::withCount(['uses' => fn ($q) => $q->whereNull('released_at')])->latest()->paginate(20);
        $members = User::where('role', 'member')->orderBy('name')->get();

        return view('pages.admin.vouchers.index', compact('vouchers', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim($request->input('code', '')))]);
        $data = $request->validate([
            'code' => 'required|alpha_dash|max:50|unique:vouchers,code',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|integer|min:1|max:'.($request->input('type') === 'percent' ? '100' : '100000000'),
            'min_rental' => 'required|integer|min:0|max:100000000',
            'max_discount' => 'nullable|integer|min:1|max:100000000',
            'starts_on' => 'required|date', 'ends_on' => 'required|date|after_or_equal:starts_on',
            'quota' => 'required|integer|min:1|max:1000000', 'per_member_limit' => 'required|integer|min:1|max:1000000',
            'member_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'member')],
        ]);
        BusinessTransaction::run(fn () => Voucher::create([...$data, 'active' => true]));

        return back()->with('success', 'Voucher dibuat.');
    }

    public function toggle(Request $request, Voucher $voucher): RedirectResponse
    {
        $request->validate(['active' => 'required|boolean']);
        BusinessTransaction::run(fn () => $voucher->update(['active' => $request->boolean('active')]));

        return back()->with('success', 'Status voucher diperbarui.');
    }
}
