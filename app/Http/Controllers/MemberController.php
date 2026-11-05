<?php

namespace App\Http\Controllers;

use App\Models\PointRule;
use App\Models\Sewa;
use App\Models\Voucher;
use App\Services\LoyaltyService;
use App\Services\RentalReportService;
use App\Support\PointAmount;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request, RentalReportService $reports): View
    {
        $request->validate(['ranking_sort' => 'nullable|in:points,value', 'ranking_period' => 'nullable|in:month,all', 'tab' => 'nullable|in:rentals,points,vouchers,leaderboard,profile']);
        $member = $request->user();
        $rentals = $member->rentals()->with(['items.product', 'redemption'])->latest()->paginate(10, ['*'], 'rentals_page');
        $ledgers = $member->pointLedgers()->with('sewa')->latest('id')->paginate(15, ['*'], 'points_page');
        $vouchers = Voucher::withCount(['uses as total_uses_count' => fn ($q) => $q->whereNull('released_at'), 'uses as member_uses_count' => fn ($q) => $q->whereNull('released_at')->where('member_id', $member->id)])->where('active', true)->whereDate('starts_on', '<=', today())->whereDate('ends_on', '>=', today())
            ->where(fn ($q) => $q->whereNull('member_id')->orWhere('member_id', $member->id))->get();
        $rule = PointRule::current();
        $rentalCounts = $member->rentals()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $rankingPeriod = $request->query('ranking_period') ?: 'month';
        $rankingSort = $request->query('ranking_sort') ?: 'points';
        $rankingTo = CarbonImmutable::now('Asia/Jakarta')->endOfDay();
        $rankingFrom = $rankingTo->startOfMonth();
        if ($rankingPeriod === 'all') {
            $first = Sewa::whereNotNull('recognized_at')->min('recognized_at');
            $rankingFrom = $first ? CarbonImmutable::parse($first, config('app.timezone'))->setTimezone('Asia/Jakarta')->startOfDay() : $rankingTo->startOfDay();
        }
        $rankingRows = $reports->leaderboard($rankingFrom, $rankingTo, $rankingSort);
        $myRanking = $rankingRows->first(fn ($row) => $row['member']->id === $member->id);
        $leaderboard = $rankingRows->take(10);
        $participantCount = $rankingRows->count();

        return view('pages.member.dashboard', compact('member', 'rentals', 'ledgers', 'vouchers', 'rule', 'rentalCounts', 'rankingPeriod', 'rankingSort', 'leaderboard', 'myRanking', 'participantCount'));
    }

    public function profile(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $request->user()->update($data);

        return back()->with('success', 'Profil diperbarui.');
    }

    public function redeem(Request $request, Sewa $sewa, LoyaltyService $loyalty): RedirectResponse
    {
        abort_unless($sewa->member_id === $request->user()->id, 403);
        $request->validate(['points' => 'required|regex:/^\d{1,10}(\.\d{1,4})?$/']);
        $loyalty->requestRedemption($sewa, $request->user(), PointAmount::units($request->input('points')));

        return back()->with('success', 'Permintaan penukaran menunggu persetujuan admin.');
    }
}
