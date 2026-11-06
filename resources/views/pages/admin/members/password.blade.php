<section class="ov-card">
    <h2>Reset kata sandi member</h2><p class="ov-caption">Untuk membantu member yang lupa sandi. Sesi login member akan diakhiri setelah sandi diganti.</p>
    <form action="{{ route('admin.members.password', $member) }}" method="POST" x-data="{ visible: false, saving: false }" @submit="saving = true">
        @csrf
        <label class="cat-field">Kata sandi admin saat ini<input class="cat-input" type="password" name="current_password" autocomplete="current-password" required></label>
        <label class="cat-field">Sandi baru untuk member<input class="cat-input" :type="visible ? 'text' : 'password'" type="password" name="password" minlength="8" autocomplete="new-password" required></label>
        <label class="cat-field">Ulangi sandi baru<input class="cat-input" :type="visible ? 'text' : 'password'" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></label>
        <button type="button" class="ov-link" @click="visible = !visible" :aria-pressed="visible" x-text="visible ? 'Sembunyikan sandi baru' : 'Tampilkan sandi baru'"></button>
        <button class="ov-button ov-button-primary" :disabled="saving"><span class="material-symbols-outlined">lock_reset</span>Ganti sandi member</button>
    </form>
</section>
