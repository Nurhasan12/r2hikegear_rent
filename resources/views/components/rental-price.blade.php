@props(['product'])
<span class="inline-flex flex-wrap items-baseline gap-x-2 gap-y-1">
    @if($product->effective_discount_bps > 0)
        <del class="text-xs text-neutral-500">Rp {{ number_format($product->harga_sewa, 0, ',', '.') }}</del>
        <span class="text-xs font-bold text-emerald-700">Diskon {{ $product->discount_percent }}%</span>
    @endif
    <span class="font-bold text-primary">Rp {{ number_format($product->rental_price, 0, ',', '.') }}<span class="text-xs font-normal"> / hari</span></span>
</span>
