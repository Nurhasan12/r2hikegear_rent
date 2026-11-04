<div class="cat-statuses">
    <span class="cat-badge" :class="prod.available > 0 ? 'cat-badge-ready' : 'cat-badge-empty'"><span class="material-symbols-outlined" x-text="prod.available > 0 ? 'check_circle' : 'block'"></span><span x-text="prod.available > 0 ? 'Siap disewa' : 'Tidak tersedia'"></span></span>
    <template x-if="prod.washing > 0"><span class="cat-badge cat-badge-care" :title="prod.washing_buffer_qty + ' dari pengembalian + ' + prod.stock_cuci + ' manual'"><span class="material-symbols-outlined">water_drop</span><span x-text="prod.washing + ' cuci'"></span></span></template>
    <template x-if="prod.stock_perbaikan > 0"><span class="cat-badge cat-badge-empty"><span class="material-symbols-outlined">build</span><span x-text="prod.stock_perbaikan + ' perbaikan'"></span></span></template>
    <template x-if="prod.stock_inspection > 0"><span class="cat-badge cat-badge-neutral"><span class="material-symbols-outlined">fact_check</span><span x-text="prod.stock_inspection + ' diperiksa'"></span></span></template>
</div>
