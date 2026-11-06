@if($member)
    @php
        $canRedeemPoints = $member->member_status === 'active' && $member->point_units >= $pointRule->redeem_min_units;
        $availableVouchers = $memberVouchers->filter(fn ($voucher) => $voucher->total_uses_count < $voucher->quota && $voucher->member_uses_count < $voucher->per_member_limit);
        $hasMemberBenefits = $canRedeemPoints || $availableVouchers->isNotEmpty();
        $benefitOptions = ['none' => 'Tanpa potongan'];
        if ($canRedeemPoints) $benefitOptions['points'] = 'Gunakan poin';
        if ($availableVouchers->isNotEmpty()) $benefitOptions['voucher'] = 'Gunakan voucher';
        if ($canRedeemPoints && $availableVouchers->isNotEmpty()) $benefitOptions['both'] = 'Voucher + poin';
    @endphp
    <section class="checkout-card checkout-benefits">
        <div class="checkout-section-head"><span class="material-symbols-outlined">loyalty</span><div><p class="checkout-eyebrow">KHUSUS MEMBER</p><h2>{{ $hasMemberBenefits ? 'Pakai keuntungan membermu.' : 'Kumpulkan poin, nikmati keuntungannya.' }}</h2></div><strong>{{ \App\Support\PointAmount::label($member->point_units) }} <small>poin</small></strong></div>
        @if($member->member_status === 'active')
            @if(!$canRedeemPoints)
                <p class="checkout-caption">Kumpulkan <strong>{{ \App\Support\PointAmount::label(max(0, $pointRule->redeem_min_units - $member->point_units)) }} poin lagi</strong> untuk mulai menukar poin menjadi potongan sewa. Minimum penukaran {{ \App\Support\PointAmount::label($pointRule->redeem_min_units) }} poin.</p>
            @endif
            @if($hasMemberBenefits)
            <p class="checkout-caption">Pilih keuntungan yang tersedia untuk pesananmu. Jika poin dan voucher sama-sama tersedia, keduanya dapat digabung. Total potongan maksimal sebesar nilai sewa dan tetap ditinjau admin.</p>
            <div class="checkout-options">
                @foreach($benefitOptions as $key=>$label)
                    <label :class="{selected: mode === '{{ $key }}'}"><input type="radio" name="loyalty_option" value="{{ $key }}" x-model="mode"><span>{{ $label }}</span></label>
                @endforeach
            </div>
            <div x-show="usesPoints" x-cloak class="checkout-benefit-panel">
                <div class="checkout-field-heading"><label for="redeem-points">Poin yang ingin ditukar</label><button type="button" @click="useMaximumPoints()">Pakai maksimal</button></div>
                <input id="redeem-points" name="redeem_points" x-model="redeemPoints" :disabled="!usesPoints || !enoughPoints" :required="usesPoints" inputmode="decimal" placeholder="Contoh: 20">
                <p class="checkout-caption">Minimum {{ \App\Support\PointAmount::label($pointRule->redeem_min_units) }} poin · kelipatan {{ \App\Support\PointAmount::label($pointRule->redeem_step_units) }} poin = Rp {{ number_format($pointRule->redeem_value, 0, ',', '.') }}. Gunakan titik untuk desimal.</p>
                <p class="checkout-validation" x-show="pointIssue" x-text="pointIssue"></p>
                <p class="checkout-caption">Saldo belum dipotong saat pengajuan. Admin akan meninjau permintaan penukaranmu.</p>
            </div>
            <div x-show="usesVoucher" x-cloak class="checkout-benefit-panel">
                <label for="voucher-code">Kode voucher</label>
                <input id="voucher-code" name="voucher_code" maxlength="50" x-model="voucherCode" :disabled="!usesVoucher" :required="usesVoucher" placeholder="Masukkan atau pilih kode voucher" style="text-transform:uppercase">
                <p class="checkout-validation" x-show="voucherCode.trim() && voucherIssue(selectedVoucher)" x-text="voucherIssue(selectedVoucher)"></p>
                <div class="checkout-vouchers">
                    @forelse($availableVouchers as $voucher)
                        <button type="button" class="checkout-ticket" @click="voucherCode = @js($voucher->code)" :class="{selected: voucherCode.trim().toUpperCase() === @js($voucher->code)}">
                            <span><strong>{{ $voucher->code }}</strong><b>{{ $voucher->type === 'percent' ? $voucher->value.'%' : 'Rp '.number_format($voucher->value, 0, ',', '.') }}</b></span>
                            <small>{{ $voucher->audience_label }}</small>
                            <small>Min. Rp {{ number_format($voucher->min_rental, 0, ',', '.') }} · s/d {{ $voucher->ends_on->format('d M Y') }}</small>
                            <small>Sisa kuota {{ max(0, $voucher->quota - $voucher->total_uses_count) }} · pemakaianmu {{ $voucher->member_uses_count }}/{{ $voucher->per_member_limit }}</small>
                            @if($voucher->max_discount !== null)
                                <small>Potongan maksimal Rp {{ number_format($voucher->max_discount, 0, ',', '.') }}</small>
                            @endif
                        </button>
                    @empty
                        <p class="checkout-caption">Belum ada voucher yang tersedia untuk akunmu.</p>
                    @endforelse
                </div>
            </div>
            @else
                <input type="hidden" name="loyalty_option" value="none">
                <p class="checkout-caption">Setiap sewa selesai dan lunas membantu menambah saldomu: Rp {{ number_format($pointRule->earn_rupiah, 0, ',', '.') }} nilai sewa bersih menghasilkan {{ \App\Support\PointAmount::label($pointRule->earn_units) }} poin. Voucher untukmu juga akan muncul di sini saat tersedia.</p>
            @endif
        @else
            <p class="checkout-caption">Akun membermu sedang nonaktif. Pengajuan sewa tetap dapat dilakukan; pemakaian poin dan voucher tersedia untuk member aktif.</p>
        @endif
    </section>
@endif
