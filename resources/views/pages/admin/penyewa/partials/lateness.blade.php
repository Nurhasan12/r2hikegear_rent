<div class="rn-late-summary" x-show="item.lateness_info.is_late || item.late_fee_info.hours > 0">
    <span class="rn-late" x-show="item.lateness_info.is_late" x-text="item.lateness_short" :title="item.lateness_info.text"></span>
    <span class="rn-late-estimate" x-show="item.late_fee_info.hours > 0"
        x-text="(item.can_return ? 'Est. denda ' : 'Denda ') + money(item.late_fee_info.amount)"></span>
</div>
