<form action="{{ route('admin.dashboard.holiday') }}" method="POST" class="ov-holiday-form"
    x-data="{ holidayActive: @js((bool) (old('_holiday_form') ? old('is_active', false) : $storeHoliday->is_active)) }">
    @csrf
    <input type="hidden" name="_holiday_form" value="1">
    <div class="ov-holiday-body">
        @if (old('_holiday_form') && $errors->any())
            <div class="ov-flash ov-flash-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <label class="ov-holiday-status" :class="{ 'is-active': holidayActive }">
            <span class="ov-holiday-status-copy">
                <strong>Aktifkan jadwal libur</strong>
                <span x-text="holidayActive ? 'Cabang terpilih akan tutup sesuai jadwal.' : 'Nonaktif · cabang beroperasi seperti biasa.'"></span>
            </span>
            <span class="ov-holiday-switch">
                <input type="checkbox" name="is_active" value="1" x-model="holidayActive"
                    @checked(old('_holiday_form') ? old('is_active', false) : $storeHoliday->is_active)>
                <span class="ov-holiday-switch-track" aria-hidden="true"></span>
            </span>
        </label>

        <fieldset class="ov-holiday-section">
            <legend>Cabang yang libur</legend>
            <p class="ov-holiday-help">Pilih satu cabang, atau keduanya untuk libur bersama.</p>
            <div class="ov-holiday-branches">
                @foreach (\App\Models\StoreHoliday::BRANCHES as $branch)
                    <label class="ov-holiday-branch">
                        <input type="checkbox" name="branches[]" value="{{ $branch }}"
                            @checked(in_array($branch, (array) (old('_holiday_form') ? old('branches', []) : $storeHoliday->closedBranches())))>
                        <span class="ov-holiday-branch-icon material-symbols-outlined">storefront</span>
                        <span class="ov-holiday-branch-copy"><small>CABANG</small><strong>{{ $branch }}</strong></span>
                        <span class="ov-holiday-check material-symbols-outlined" aria-hidden="true">check</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="ov-holiday-section">
            <div class="ov-holiday-dates">
                <div class="ov-holiday-field">
                    <label for="holiday-start">Mulai libur</label>
                    <input id="holiday-start" type="date" name="tgl_mulai" value="{{ old('tgl_mulai', optional($storeHoliday->tgl_mulai)->format('Y-m-d')) }}">
                </div>
                <div class="ov-holiday-field">
                    <label for="holiday-end">Sampai tanggal</label>
                    <input id="holiday-end" type="date" name="tgl_selesai" value="{{ old('tgl_selesai', optional($storeHoliday->tgl_selesai)->format('Y-m-d')) }}">
                </div>
            </div>
            <p class="ov-holiday-help">Tanggal terakhir termasuk hari libur. Jadwal nonaktif otomatis dan cabang kembali buka pukul 00.00 keesokan harinya.</p>
        </div>

        <div class="ov-holiday-field ov-holiday-section">
            <label for="holiday-note">Keterangan <span>Opsional</span></label>
            <textarea id="holiday-note" name="keterangan" rows="2" maxlength="255"
                placeholder="Contoh: Libur Lebaran, kembali dengan semangat baru.">{{ old('keterangan', $storeHoliday->keterangan) }}</textarea>
        </div>

        <div class="ov-holiday-notice">
            <span class="material-symbols-outlined">info</span>
            <p>Cabang yang libur otomatis tidak bisa dipilih pelanggan pada periode tersebut. Cabang lainnya tetap menerima pesanan.</p>
        </div>
    </div>
    <div class="ov-holiday-footer">
        <button type="button" @click="showHolidayModal = false" class="ov-button">Batal</button>
        <button type="submit" class="ov-button ov-button-primary"><span class="material-symbols-outlined">check</span>Simpan pengaturan</button>
    </div>
</form>
