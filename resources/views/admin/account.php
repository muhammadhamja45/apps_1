<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">Pengguna</p>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Akun Saya</h1>
        <p class="mt-2 text-sm text-slate-500">Kelola identitas administrator dan keamanan akun.</p>
    </div>
</div>

<div class="mt-6 grid gap-5 lg:grid-cols-12">
    <div class="space-y-5 lg:col-span-7">
        <div class="card">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Data akun</h2>
                <p class="mt-1 text-xs text-slate-500">Nama dan email digunakan pada log aktivitas dan tampilan panel.</p>
            </div>

            <form method="post" action="<?= url('/admin/akun/profil') ?>" class="space-y-5 p-5" novalidate>
                <?= csrf_field() ?>

                <div>
                    <label for="name" class="label">Nama lengkap</label>
                    <input type="text" id="name" name="name" value="<?= e(old('name', $account['name'] ?? '')) ?>"
                           required maxlength="120" class="input">
                </div>

                <div>
                    <label for="email" class="label">Alamat email</label>
                    <input type="email" id="email" name="email" value="<?= e(old('email', $account['email'] ?? '')) ?>"
                           required maxlength="160" class="input">
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-5">
                    <p class="text-[11px] text-slate-400">Terdaftar <?= e(format_date_id($account['created_at'] ?? null)) ?></p>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Simpan data akun
                    </button>
                </div>
            </form>
        </div>

        <div class="card p-5">
            <h2 class="font-serif text-lg font-medium text-navy-900">Informasi sesi</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="rounded-md border border-slate-200 p-3">
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Peran</dt>
                    <dd class="mt-1 text-sm text-slate-700">Administrator</dd>
                </div>
                <div class="rounded-md border border-slate-200 p-3">
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Terakhir masuk</dt>
                    <dd class="mt-1 text-sm text-slate-700"><?= e(format_date_id($account['last_login_at'] ?? null, true)) ?></dd>
                </div>
            </dl>
            <p class="mt-4 text-[11px] leading-5 text-slate-400">
                Sesi berakhir otomatis setelah tidak ada aktivitas sesuai konfigurasi SESSION_LIFETIME pada file .env.
            </p>
        </div>
    </div>

    <div class="lg:col-span-5">
        <div class="card">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Ubah kata sandi</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">
                    Gunakan kata sandi yang kuat. Kata sandi disimpan menggunakan hash bcrypt.
                </p>
            </div>

            <form method="post" action="<?= url('/admin/akun/password') ?>" class="space-y-5 p-5" novalidate>
                <?= csrf_field() ?>

                <div>
                    <label for="current_password" class="label">Kata sandi saat ini</label>
                    <input type="password" id="current_password" name="current_password" required
                           autocomplete="current-password" class="input">
                </div>

                <div>
                    <label for="password" class="label">Kata sandi baru</label>
                    <input type="password" id="password" name="password" required minlength="8"
                           autocomplete="new-password" class="input" placeholder="Minimal 8 karakter">
                </div>

                <div>
                    <label for="password_confirmation" class="label">Ulangi kata sandi baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                           autocomplete="new-password" class="input">
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    <i data-lucide="key-round" class="h-4 w-4"></i>
                    Ubah kata sandi
                </button>
            </form>
        </div>
    </div>
</div>
