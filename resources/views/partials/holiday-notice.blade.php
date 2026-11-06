@php
    $reopensAt = $holiday->tgl_selesai->copy()->addDay()->startOfDay();
    $openBranches = array_diff(\App\Models\StoreHoliday::BRANCHES, $holiday->closedBranches());
    $noticeOptions = [
        'startsAt' => $holiday->tgl_mulai->toIso8601String(),
        'reopensAt' => $reopensAt->toIso8601String(),
        'key' => 'r2-holiday-'.hash('sha256', json_encode([$holiday->id, $holiday->updated_at, $holiday->closedBranches(), $holiday->tgl_mulai, $holiday->tgl_selesai, $holiday->keterangan])),
    ];
@endphp
<style>
    .holiday-dialog{margin:auto;padding:0;width:calc(100% - 32px);max-width:440px;max-height:calc(100dvh - 32px);overflow-y:auto;border:1px solid #ffffffb3;border-radius:28px;background:linear-gradient(145deg,#fffdf6dc,#f5e9d6b8);color:#35291d;-webkit-backdrop-filter:blur(28px) saturate(150%);backdrop-filter:blur(28px) saturate(150%);box-shadow:0 28px 100px #251c1740,inset 0 1px 0 #fff,inset 0 -1px 0 #ffffff70}
    .holiday-dialog::backdrop{background:linear-gradient(135deg,#241c1666,#49372345);-webkit-backdrop-filter:blur(5px);backdrop-filter:blur(5px)}
    .holiday-dialog[open]{animation:holiday-glass-enter .3s ease-out}
    @keyframes holiday-glass-enter{from{opacity:0;transform:translateY(12px) scale(.97)}to{opacity:1;transform:translateY(0) scale(1)}}
    .holiday-cover{position:relative;padding:30px 28px 24px;background:radial-gradient(ellipse at 0 0,#ffffffd9,transparent 70%),linear-gradient(135deg,#ffffff40,#e4cfab30);border-bottom:1px solid #ffffff80;box-shadow:0 1px 0 #9d795b0a}
    .holiday-symbol{display:grid;place-items:center;width:48px;height:48px;border:1px solid #ffffffcc;border-radius:15px;background:linear-gradient(145deg,#ffffffb3,#ffffff30);box-shadow:0 6px 20px #7055320d,inset 0 1px 0 #fff;color:#705532;margin-bottom:20px}
    .holiday-eyebrow{font-size:10px;font-weight:700;letter-spacing:1.8px;text-transform:uppercase;color:#806749}
    .holiday-cover h2{font-family:Sora,sans-serif;font-size:25px;letter-spacing:-1px;line-height:1.3;font-weight:600;margin:8px 0}
    .holiday-cover p{font-size:13px;line-height:1.7;color:#77644f;margin:0}
    .holiday-close{display:grid;place-items:center;border:0;background:transparent;color:inherit;border-radius:50%;width:32px;height:32px;cursor:pointer;flex-shrink:0}
    .holiday-close:hover{background:#70553215}.holiday-close:focus-visible,.holiday-action:focus-visible,.holiday-detail:focus-visible{outline:2px solid #997641;outline-offset:3px}
    .holiday-cover>.holiday-close{position:absolute;right:18px;top:18px}
    .holiday-content{padding:24px 28px 28px}.holiday-period{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px}.holiday-period>div+div{border-left:1px solid #e6d9c9;padding-left:16px}
    .holiday-period dt{font-size:11px;color:#715e47;margin-bottom:6px}.holiday-period dd{font-size:14px;font-weight:600;margin:0}
    .holiday-reopen{display:flex;gap:11px;align-items:center;padding:15px;border:1px solid #ffffffb3;background:linear-gradient(130deg,#f1f8eebf,#dce8d35c);box-shadow:inset 0 1px 0 #ffffffb3,0 4px 16px #405b3508;border-radius:15px;color:#405436}.holiday-reopen small{display:block;font-size:10px;margin-bottom:4px}.holiday-reopen strong{font-size:13px}
    .holiday-copy{font-size:12px;line-height:1.8;color:#66543e;margin:16px 0;overflow-wrap:anywhere}.holiday-note{padding-left:12px;border-left:2px solid #c6aa83}
    .holiday-action{width:100%;padding:13px 18px;border:1px solid #ffffff33;border-radius:14px;background:linear-gradient(135deg,#80613dde,#563e1df2);box-shadow:inset 0 1px 0 #ffffff40,0 6px 18px #563e1d24;color:#fffaf5;font-size:12px;font-weight:600;cursor:pointer}.holiday-action{transition:box-shadow .2s,background .2s}.holiday-action:hover{background:linear-gradient(135deg,#8a6944,#654a28);box-shadow:inset 0 1px 0 #ffffff60,0 8px 22px #563e1d30}
    .holiday-banner{position:fixed;top:80px;left:0;right:0;z-index:40;background:linear-gradient(110deg,#fff9eecc,#f0e1cdbd,#fffaf0cc);-webkit-backdrop-filter:blur(22px) saturate(160%);backdrop-filter:blur(22px) saturate(160%);color:#563e1d;border-top:1px solid #ffffffa6;border-bottom:1px solid #ffffff8c;box-shadow:0 6px 24px #35291d0d,inset 0 1px 0 #ffffff80}
    .holiday-banner-inner{max-width:1280px;margin:auto;padding:11px 24px;display:flex;align-items:center;gap:12px}.holiday-banner-copy{flex:1;min-width:0}.holiday-banner-copy strong{display:block;font-size:12px;line-height:1.5}.holiday-banner-copy p{margin:2px 0 0;font-size:11px;line-height:1.5;color:#6f593e}.holiday-detail{background:transparent;border:0;border-bottom:1px solid #a89070;padding:3px 0;font-size:11px;font-weight:600;cursor:pointer;white-space:nowrap}
    @supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){.holiday-dialog{background:#fff8ee}.holiday-banner{background:#f6ecdd}}
    @media(prefers-reduced-motion:reduce){.holiday-dialog[open]{animation:none}.holiday-action{transition:none}}
    @media(prefers-reduced-transparency:reduce){.holiday-dialog{background:#fff8ee;backdrop-filter:none;-webkit-backdrop-filter:none}.holiday-banner{background:#f6ecdd;backdrop-filter:none;-webkit-backdrop-filter:none}}
    @media(max-width:480px){.holiday-cover{padding:24px 22px 20px}.holiday-content{padding:20px 22px 22px}.holiday-cover h2{font-size:23px}.holiday-banner-inner{padding:10px 14px;gap:8px}.holiday-banner-inner>.material-symbols-outlined{display:none}.holiday-banner-copy strong{font-size:11px}.holiday-banner-copy p{font-size:10px}}
</style>
<div x-data="holidayNotice(@js($noticeOptions))" @focus.window="sync()">
    <dialog x-ref="dialog" class="holiday-dialog" aria-labelledby="holiday-title" aria-describedby="holiday-description"
        @cancel.prevent="dismiss()" @click="if ($event.target === $refs.dialog) dismiss()">
        <div class="holiday-cover">
            <button type="button" class="holiday-close" @click="dismiss()" aria-label="Tutup pemberitahuan libur"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
            <span class="holiday-symbol material-symbols-outlined" aria-hidden="true">forest</span>
            <div class="holiday-eyebrow">Informasi operasional</div>
            <h2 id="holiday-title" x-text="upcoming ? 'Ada jadwal libur, nih.' : 'Kami istirahat sejenak.'">Informasi jadwal libur</h2>
            <p>{{ $holiday->branchLabel() }}</p>
        </div>
        <div class="holiday-content">
            <dl class="holiday-period">
                <div><dt>Mulai libur</dt><dd>{{ $holiday->tgl_mulai->locale('id')->translatedFormat('d M Y') }}</dd></div>
                <div><dt>Hari terakhir libur</dt><dd>{{ $holiday->tgl_selesai->locale('id')->translatedFormat('d M Y') }}</dd></div>
            </dl>
            <div class="holiday-reopen"><span class="material-symbols-outlined" aria-hidden="true">storefront</span><div><small>Kembali melayani mulai</small><strong>{{ $reopensAt->locale('id')->translatedFormat('l, d M Y') }}</strong></div></div>
            @if ($holiday->keterangan)
                <p class="holiday-copy holiday-note">{{ $holiday->keterangan }}</p>
            @endif
            <p id="holiday-description" class="holiday-copy">Pengambilan dan pengembalian di cabang tersebut tidak tersedia selama periode libur.
                @if ($openBranches)
                    Cabang {{ implode(' & ', $openBranches) }} tetap buka, siap menemani petualanganmu.
                @else
                    Kamu bisa memilih tanggal sewa setelah kami kembali buka.
                @endif
            </p>
            <button type="button" class="holiday-action" @click="dismiss()">Oke, saya mengerti</button>
        </div>
    </dialog>
    <aside x-show="visible && !bannerDismissed" x-cloak class="holiday-banner" aria-label="Pemberitahuan jadwal libur">
        <div class="holiday-banner-inner">
            <span class="material-symbols-outlined" aria-hidden="true">event_busy</span>
            <div class="holiday-banner-copy">
                <strong>{{ $holiday->branchLabel() }} · <span x-text="upcoming ? 'Jadwal libur' : 'Sedang libur'"></span></strong>
                <p>{{ $holiday->tgl_mulai->locale('id')->translatedFormat('d M') }} – {{ $holiday->tgl_selesai->locale('id')->translatedFormat('d M Y') }} · Buka kembali {{ $reopensAt->locale('id')->translatedFormat('d M') }}</p>
            </div>
            <button type="button" class="holiday-detail" @click="open()">Lihat detail</button>
            <button type="button" class="holiday-close" @click="bannerDismissed = true" aria-label="Tutup banner libur"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
        </div>
    </aside>
</div>
